<?php

namespace App\Services;

use App\Repositories\ProductRepository;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class ProductService
{
    protected $productRepository;

    public function __construct(ProductRepository $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * Get filtered products with pagination
     */
    public function getFilteredProducts(array $filters = [], int $perPage = 12): array
    {
        $products = $this->productRepository->getFilteredProducts($filters, $perPage);
        
        $categories = $this->productRepository->getActiveProducts()
            ->pluck('category')
            ->unique()
            ->filter()
            ->values();

        return [
            'products' => $products,
            'categories' => $categories
        ];
    }

    /**
     * Find product by ID
     */
    public function findProductById(int $id): ?Product
    {
        return $this->productRepository->findById($id);
    }

    /**
     * Create a new product
     */
    public function createProduct(array $data, Request $request): array
    {
        try {
            Log::info('Product creation request received:', [
                'all_data' => $data,
                'has_image' => $request->hasFile('image'),
                'user' => auth()->user()->email ?? 'unknown'
            ]);

            // Enhanced validation with content-based checks
            $validator = Validator::make($data, [
                'name' => 'required|string|max:255',
                'category' => 'required|string|max:100',
                'price' => 'required|numeric|min:0|max:999999.99',
                'stock' => 'required|integer|min:0|max:999999',
                'description' => 'required|string|max:2000',
                'image' => [
                    'nullable',
                    'file',
                    'image',
                    'mimes:jpeg,png,jpg,webp',
                    'mimetypes:image/jpeg,image/png,image/jpg,image/webp',
                    'max:2048',
                    'dimensions:min_width=100,min_height=100,max_width=2048,max_height=2048'
                ]
            ]);
            
            if ($validator->fails()) {
                Log::error('Validation failed:', $validator->errors()->toArray());
                return [
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                    'status' => 422
                ];
            }
            
            $validated = $validator->validated();
            Log::info('Validated data:', $validated);
            
            $product = new Product();
            $product->name = $validated['name'];
            $product->category = $validated['category'];
            $product->price = $validated['price'];
            $product->stock = $validated['stock'];
            $product->description = $validated['description'];
            $product->status = 'active';
            
            // Handle secure image upload
            if ($request->hasFile('image')) {
                $imagePath = $this->handleImageUpload($request->file('image'));
                $product->image_path = $imagePath;
            } else {
                $product->image_path = 'assets/images/placeholder.jpg';
                Log::info('No image uploaded, using placeholder');
            }
            
            $product->save();
            
            Log::info('Product created successfully:', ['product_id' => $product->id]);
            
            return [
                'success' => true,
                'message' => 'Product added successfully',
                'product' => $product
            ];
            
        } catch (\Exception $e) {
            Log::error('Product creation failed:', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'message' => 'Failed to add product: ' . $e->getMessage(),
                'status' => 500
            ];
        }
    }

    /**
     * Update an existing product
     */
    public function updateProduct(Product $product, array $data, Request $request): array
    {
        try {
            $validator = Validator::make($data, [
                'name' => 'required|string|max:255',
                'category' => 'required|string|max:100',
                'price' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'description' => 'required|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);
            
            if ($validator->fails()) {
                return [
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors(),
                    'status' => 422
                ];
            }
            
            $product->name = $data['name'];
            $product->category = $data['category'];
            $product->price = $data['price'];
            $product->stock = $data['stock'];
            $product->description = $data['description'];
            
            // Handle image upload
            if ($request->hasFile('image')) {
                $this->deleteOldImage($product);
                $imagePath = $this->handleImageUpload($request->file('image'));
                $product->image_path = $imagePath;
            }
            
            $product->save();
            
            return [
                'success' => true,
                'message' => 'Product updated successfully',
                'product' => $product
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to update product: ' . $e->getMessage(),
                'status' => 500
            ];
        }
    }

    /**
     * Toggle product status
     */
    public function toggleProductStatus(Product $product): array
    {
        try {
            $product->status = $product->status === 'active' ? 'inactive' : 'active';
            $product->save();
            
            return [
                'success' => true,
                'message' => 'Product status updated successfully',
                'new_status' => $product->status
            ];
            
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Failed to update product status: ' . $e->getMessage(),
                'status' => 500
            ];
        }
    }

    /**
     * Get product statistics
     */
    public function getProductStats(): array
    {
        return [
            'total_products' => $this->productRepository->getActiveProducts()->count(),
            'low_stock' => $this->productRepository->getActiveProducts()
                ->where('stock', '<=', 10)
                ->count(),
            'categories' => $this->productRepository->getActiveProducts()
                ->pluck('category')
                ->unique()
                ->count(),
            'new_products' => $this->productRepository->getActiveProducts()
                ->where('created_at', '>=', now()->subDays(7))
                ->count()
        ];
    }

    /**
     * Handle image upload
     */
    private function handleImageUpload($image): string
    {
        Log::info('Image upload details:', [
            'original_name' => $image->getClientOriginalName(),
            'size' => $image->getSize(),
            'mime_type' => $image->getMimeType()
        ]);
        
        // Security: Use hash name to prevent path traversal
        $hashedName = $image->hashName();
        
        // Use Storage facade to store the file in public disk
        $imagePath = Storage::disk('public')->putFileAs('products', $image, $hashedName);
        $fullPath = 'storage/products/' . $hashedName;
        
        Log::info('Image stored at:', ['path' => $imagePath, 'product_path' => $fullPath]);
        
        return $fullPath;
    }

    /**
     * Delete old image if exists
     */
    private function deleteOldImage(Product $product): void
    {
        if ($product->image_path && $product->image_path !== 'assets/images/placeholder.jpg') {
            @Storage::delete(str_replace('storage/', 'public/', $product->image_path));
        }
    }

    /**
     * Get featured products for homepage
     */
    public function getFeaturedProducts(int $limit = 8): array
    {
        $featuredProducts = $this->productRepository->getActiveProducts()
            ->sortByDesc('created_at')
            ->take($limit);

        $categories = [
            'Earrings' => $this->productRepository->getActiveProducts()->where('category', 'Earrings')->count(),
            'Bracelets' => $this->productRepository->getActiveProducts()->where('category', 'Bracelets')->count(),
            'Necklaces' => $this->productRepository->getActiveProducts()->where('category', 'Necklaces')->count(),
            'Rings' => $this->productRepository->getActiveProducts()->where('category', 'Rings')->count(),
            'Others' => $this->productRepository->getActiveProducts()->where('category', 'Others')->count(),
        ];

        return [
            'featuredProducts' => $featuredProducts,
            'categories' => $categories
        ];
    }
}

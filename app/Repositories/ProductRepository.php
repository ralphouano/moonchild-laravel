<?php

namespace App\Repositories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class ProductRepository
{
    protected $model;

    public function __construct(Product $model)
    {
        $this->model = $model;
    }

    /**
     * Get all active products
     */
    public function getActiveProducts(): Collection
    {
        return $this->model->active()->get();
    }

    /**
     * Get active products query builder
     */
    public function getActiveProductsQuery()
    {
        return $this->model->active();
    }

    /**
     * Get products with pagination and filters
     */
    public function getFilteredProducts(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (!empty($filters['search'])) {
            $searchTerm = e(trim($filters['search']));
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'like', '%' . $searchTerm . '%')
                  ->orWhere('description', 'like', '%' . $searchTerm . '%');
            });
        }

        if (!empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['min_price'])) {
            $query->where('price', '>=', $filters['min_price']);
        }

        if (!empty($filters['max_price'])) {
            $query->where('price', '<=', $filters['max_price']);
        }

        return $query->orderBy('created_at', 'desc')->paginate($perPage);
    }

    /**
     * Create a new product
     */
    public function create(array $data): Product
    {
        return $this->model->create($data);
    }

    /**
     * Update a product
     */
    public function update(Product $product, array $data): bool
    {
        return $product->update($data);
    }

    /**
     * Delete a product
     */
    public function delete(Product $product): bool
    {
        return $product->delete();
    }

    /**
     * Find product by ID
     */
    public function findById(int $id): ?Product
    {
        return $this->model->find($id);
    }

    /**
     * Get product categories
     */
    public function getCategories(): Collection
    {
        return $this->model->select('category')
                          ->distinct()
                          ->orderBy('category')
                          ->pluck('category');
    }

    /**
     * Get products by category
     */
    public function getByCategory(string $category): Collection
    {
        return $this->model->where('category', $category)
                          ->active()
                          ->get();
    }

    /**
     * Search products
     */
    public function search(string $term): Collection
    {
        return $this->model->where('name', 'like', '%' . $term . '%')
                          ->orWhere('description', 'like', '%' . $term . '%')
                          ->active()
                          ->get();
    }

    /**
     * Get low stock products
     */
    public function getLowStockProducts(int $threshold = 10): Collection
    {
        return $this->model->where('stock', '<=', $threshold)
                          ->where('status', 'active')
                          ->get();
    }

    /**
     * Update product stock
     */
    public function updateStock(Product $product, int $quantity): bool
    {
        return $this->update($product, ['stock' => $quantity]);
    }

    /**
     * Toggle product status
     */
    public function toggleStatus(Product $product): bool
    {
        $newStatus = $product->status === 'active' ? 'inactive' : 'active';
        return $this->update($product, ['status' => $newStatus]);
    }
}





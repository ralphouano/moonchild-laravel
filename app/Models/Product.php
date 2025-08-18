<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'category',
        'price',
        'stock',
        'description',
        'image_path',
        'status',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
    ];

    /**
     * Get the cart items for this product.
     */
    public function cartItems()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Get the order items for this product.
     */
    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    /**
     * Scope a query to only include active products.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to filter by category.
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * Get the formatted price.
     */
    public function getFormattedPriceAttribute()
    {
        return '₱' . number_format($this->price, 2);
    }

    /**
     * Check if product is in stock.
     */
    public function isInStock()
    {
        return $this->stock > 0;
    }

    /**
     * Get available stock (excluding pending orders).
     */
    public function getAvailableStockAttribute()
    {
        $pendingOrderQuantity = $this->orderItems()
            ->whereHas('order', function($query) {
                $query->where('status', 'pending');
            })
            ->sum('quantity');
        
        return max(0, $this->stock - $pendingOrderQuantity);
    }

    /**
     * Check if product has sufficient available stock.
     */
    public function hasAvailableStock($quantity = 1)
    {
        return $this->available_stock >= $quantity;
    }

    /**
     * Get the image URL.
     */
    public function getImageUrlAttribute()
    {
        if ($this->image_path) {
            // If the path already starts with http or https, return as is
            if (str_starts_with($this->image_path, 'http://') || str_starts_with($this->image_path, 'https://')) {
                return $this->image_path;
            }
            
            // If the path starts with storage/, use asset directly
            if (str_starts_with($this->image_path, 'storage/')) {
                return asset($this->image_path);
            }
            
            // If the path starts with public/, remove it and use asset
            if (str_starts_with($this->image_path, 'public/')) {
                return asset(str_replace('public/', '', $this->image_path));
            }
            
            // If it's a relative path, try to use it directly
            if (str_starts_with($this->image_path, '/')) {
                return asset(ltrim($this->image_path, '/'));
            }
            
            // Default: assume it's in storage/app/public/
            return asset('storage/' . $this->image_path);
        }
        
        // Return a placeholder image
        return asset('assets/images/placeholder.jpg');
    }
}

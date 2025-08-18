<?php

namespace App\Repositories;

use App\Models\Order;
use App\Models\Product;
use App\Models\Message;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardRepository
{
    /**
     * Get current month sales
     */
    public function getCurrentMonthSales(): float
    {
        $thisMonth = Carbon::now()->startOfMonth();
        $thisMonthEnd = Carbon::now()->endOfMonth();
        
        return Order::where('status', 'completed')
            ->whereBetween('created_at', [$thisMonth, $thisMonthEnd])
            ->sum('total_amount');
    }

    /**
     * Get current month orders count
     */
    public function getCurrentMonthOrders(): int
    {
        $thisMonth = Carbon::now()->startOfMonth();
        $thisMonthEnd = Carbon::now()->endOfMonth();
        
        return Order::whereBetween('created_at', [$thisMonth, $thisMonthEnd])
            ->count();
    }

    /**
     * Get last month sales
     */
    public function getLastMonthSales(): float
    {
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();
        
        return Order::where('status', 'completed')
            ->whereBetween('created_at', [$lastMonth, $lastMonthEnd])
            ->sum('total_amount');
    }

    /**
     * Get last month orders count
     */
    public function getLastMonthOrders(): int
    {
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();
        
        return Order::whereBetween('created_at', [$lastMonth, $lastMonthEnd])
            ->count();
    }

    /**
     * Get active products count
     */
    public function getActiveProductsCount(): int
    {
        return Product::where('status', 'active')->count();
    }

    /**
     * Get total categories count
     */
    public function getTotalCategoriesCount(): int
    {
        return Product::distinct('category')->count('category');
    }

    /**
     * Get low stock count
     */
    public function getLowStockCount(int $threshold = 5): int
    {
        return Product::where('stock', '<=', $threshold)
            ->where('status', 'active')
            ->count();
    }

    /**
     * Get recent orders
     */
    public function getRecentOrders(int $limit = 5)
    {
        return Order::with(['customer', 'orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get top performing products using Eloquent for better security and performance
     */
    public function getTopProducts(int $limit = 3)
    {
        $topProducts = OrderItem::with('product')
            ->whereHas('order', function($query) {
                $query->where('status', 'completed');
            })
            ->select('product_id')
            ->selectRaw('SUM(quantity) as total_sold')
            ->selectRaw('SUM(quantity * price) as revenue')
            ->groupBy('product_id')
            ->orderBy('total_sold', 'desc')
            ->limit($limit)
            ->get();

        // Get the actual Product models with the aggregated data
        $productIds = $topProducts->pluck('product_id')->toArray();
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');
        
        return $topProducts->map(function($item) use ($products) {
            $product = $products->get($item->product_id);
            if ($product) {
                $product->total_sold = $item->total_sold;
                $product->revenue = $item->revenue;
                return $product;
            }
            return null;
        })->filter();
    }

    /**
     * Get daily sales for last 7 days
     */
    public function getDailySales(int $days = 7): array
    {
        $dailySales = [];
        $startDate = Carbon::now()->subDays($days - 1)->startOfDay();
        
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $daySales = Order::where('status', 'completed')
                ->whereDate('created_at', $date)
                ->sum('total_amount');
            
            $dailySales[] = [
                'date' => $date->format('M d'),
                'sales' => (float)$daySales
            ];
        }
        
        return $dailySales;
    }

    /**
     * Get low stock products
     */
    public function getLowStockProducts(int $threshold = 5, int $limit = 5)
    {
        return Product::where('stock', '<=', $threshold)
            ->where('status', 'active')
            ->select('id', 'name', 'stock', 'category', 'image')
            ->orderBy('stock', 'asc')
            ->limit($limit)
            ->get();
    }

    /**
     * Calculate sales trend percentage
     */
    public function calculateSalesTrend(): float
    {
        $thisMonthSales = $this->getCurrentMonthSales();
        $lastMonthSales = $this->getLastMonthSales();
        
        return $lastMonthSales > 0 ? (($thisMonthSales - $lastMonthSales) / $lastMonthSales) * 100 : 0;
    }

    /**
     * Calculate orders trend percentage
     */
    public function calculateOrdersTrend(): float
    {
        $thisMonthOrders = $this->getCurrentMonthOrders();
        $lastMonthOrders = $this->getLastMonthOrders();
        
        return $lastMonthOrders > 0 ? (($thisMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100 : 0;
    }
}

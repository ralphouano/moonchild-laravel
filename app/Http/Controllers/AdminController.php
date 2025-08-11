<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Total Sales (completed orders)
        $totalSales = Order::where('status', 'completed')->sum('total_amount');
        
        // Total Orders
        $totalOrders = Order::count();
        
        // Active Products
        $activeProducts = Product::where('status', 'active')->count();
        
        // Top Selling Products
        $topProducts = DB::table('order_items')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.status', 'completed')
            ->select('products.id', 'products.name', 'products.image_path', 
                    DB::raw('SUM(order_items.quantity) as sold'), 
                    DB::raw('SUM(order_items.price * order_items.quantity) as revenue'))
            ->groupBy('products.id', 'products.name', 'products.image_path')
            ->orderBy('sold', 'desc')
            ->limit(3)
            ->get();
        
        // Recent Orders
        $recentOrders = Order::with(['customer', 'orderItems.product'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // This Month
        $thisMonth = Carbon::now()->format('Y-m');
        $thisMonthSales = Order::where('status', 'completed')
            ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$thisMonth])
            ->sum('total_amount');
        
        $thisMonthOrders = Order::whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$thisMonth])
            ->count();
        
        // Last Month
        $lastMonth = Carbon::now()->subMonth()->format('Y-m');
        $lastMonthSales = Order::where('status', 'completed')
            ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$lastMonth])
            ->sum('total_amount');
        
        $lastMonthOrders = Order::whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$lastMonth])
            ->count();
        
        // Calculate trends
        $salesTrend = $lastMonthSales > 0 ? (($thisMonthSales - $lastMonthSales) / $lastMonthSales) * 100 : 0;
        $ordersTrend = $lastMonthOrders > 0 ? (($thisMonthOrders - $lastMonthOrders) / $lastMonthOrders) * 100 : 0;
        
        // Daily sales for current month
        $daysInMonth = Carbon::now()->daysInMonth;
        $dailySales = array_fill(1, $daysInMonth, 0);
        
        $dailySalesData = Order::where('status', 'completed')
            ->whereRaw("DATE_FORMAT(created_at, '%Y-%m') = ?", [$thisMonth])
            ->selectRaw('DAY(created_at) as day, SUM(total_amount) as total')
            ->groupBy('day')
            ->get();
        
        foreach ($dailySalesData as $data) {
            $dailySales[(int)$data->day] = (float)$data->total;
        }
        
        return view('admin.dashboard', compact(
            'totalSales',
            'totalOrders', 
            'activeProducts',
            'topProducts',
            'recentOrders',
            'thisMonthSales',
            'thisMonthOrders',
            'lastMonthSales',
            'lastMonthOrders',
            'salesTrend',
            'ordersTrend',
            'dailySales'
        ));
    }
}

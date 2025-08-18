<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminSoldController extends Controller
{
    public function index()
    {
        // Get sold items (completed orders)
        $soldItems = OrderItem::with(['order.customer', 'product'])
            ->whereHas('order', function($query) {
                $query->where('status', 'completed');
            })
            ->orderBy('created_at', 'desc')
            ->get();

        // Group sold items by order
        $orders = [];
        foreach ($soldItems as $item) {
            $orderId = $item->order->id;
            if (!isset($orders[$orderId])) {
                $orders[$orderId] = [
                    'order_id' => $orderId,
                    'date_sold' => $item->order->created_at,
                    'order_status' => $item->order->status,
                    'customer' => $item->order->customer ? 
                        $item->order->customer->first_name . ' ' . $item->order->customer->last_name : 'Guest',
                    'items' => []
                ];
            }
            $orders[$orderId]['items'][] = $item;
        }

        // Calculate statistics
        $totalItemsSold = $soldItems->sum('quantity');
        $totalRevenue = $soldItems->sum(function($item) {
            return $item->price * $item->quantity;
        });
        
        // This month stats
        $thisMonth = Carbon::now()->startOfMonth();
        $thisMonthEnd = Carbon::now()->endOfMonth();
        
        $thisMonthSold = OrderItem::whereHas('order', function($query) use ($thisMonth, $thisMonthEnd) {
            $query->where('status', 'completed')
                  ->whereBetween('created_at', [$thisMonth, $thisMonthEnd]);
        })->sum('quantity');
        
        $thisMonthRevenue = OrderItem::whereHas('order', function($query) use ($thisMonth, $thisMonthEnd) {
            $query->where('status', 'completed')
                  ->whereBetween('created_at', [$thisMonth, $thisMonthEnd]);
        })->get()->sum(function($item) {
            return $item->price * $item->quantity;
        });
        
        // Last month stats for comparison
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();
        
        $lastMonthSold = OrderItem::whereHas('order', function($query) use ($lastMonth, $lastMonthEnd) {
            $query->where('status', 'completed')
                  ->whereBetween('created_at', [$lastMonth, $lastMonthEnd]);
        })->sum('quantity');
        
        $lastMonthRevenue = OrderItem::whereHas('order', function($query) use ($lastMonth, $lastMonthEnd) {
            $query->where('status', 'completed')
                  ->whereBetween('created_at', [$lastMonth, $lastMonthEnd]);
        })->get()->sum(function($item) {
            return $item->price * $item->quantity;
        });
        
        // Calculate trends
        $salesTrend = $lastMonthSold > 0 ? (($thisMonthSold - $lastMonthSold) / $lastMonthSold) * 100 : 0;
        $revenueTrend = $lastMonthRevenue > 0 ? (($thisMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100 : 0;
        
        // Average order value
        $completedOrders = Order::where('status', 'completed')->count();
        $averageOrderValue = $completedOrders > 0 ? $totalRevenue / $completedOrders : 0;
        
        // Last 7 days revenue for chart
        $last7Days = Carbon::now()->subDays(6)->startOfDay();
        $dailyRevenue = [];
        
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dayRevenue = OrderItem::whereHas('order', function($query) use ($date) {
                $query->where('status', 'completed')
                      ->whereDate('created_at', $date);
            })->get()->sum(function($item) {
                return $item->price * $item->quantity;
            });
            
            $dailyRevenue[] = [
                'date' => $date->format('M d'),
                'revenue' => $dayRevenue
            ];
        }
        
        return view('admin.sold.index', compact(
            'orders',
            'totalItemsSold',
            'totalRevenue',
            'thisMonthSold',
            'thisMonthRevenue',
            'lastMonthSold',
            'lastMonthRevenue',
            'salesTrend',
            'revenueTrend',
            'averageOrderValue',
            'dailyRevenue'
        ));
    }
    
    public function export()
    {
        // Get sold items for export
        $soldItems = OrderItem::with(['order.customer', 'product'])
            ->whereHas('order', function($query) {
                $query->where('status', 'completed');
            })
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Prepare CSV data
        $csvData = [];
        $csvData[] = ['Order ID', 'Date Sold', 'Customer', 'Product', 'Quantity', 'Price', 'Total'];
        
        foreach ($soldItems as $item) {
            $csvData[] = [
                $item->order->id,
                $item->order->created_at->format('Y-m-d H:i:s'),
                $item->order->customer ? 
                    $item->order->customer->first_name . ' ' . $item->order->customer->last_name : 'Guest',
                $item->product->name,
                $item->quantity,
                '₱' . number_format($item->price, 2),
                '₱' . number_format($item->price * $item->quantity, 2)
            ];
        }
        
        // Generate CSV
        $filename = 'sold_items_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($csvData) {
            $file = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}

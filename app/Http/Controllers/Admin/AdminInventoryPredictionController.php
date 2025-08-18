<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminInventoryPredictionController extends Controller
{
    public function index()
    {
        return view('admin.inventory-prediction.index');
    }

    // Backward compatible alias used by routes
    public function getPredictionData()
    {
        return $this->getInventoryPredictions();
    }

    public function getInventoryPredictions()
    {
        try {
            // Configurable knobs
            $leadTimeDays = (int) (config('inventory.lead_time_days') ?? 7);
            $serviceLevelZ = (float) (config('inventory.service_level_z') ?? 1.65); // ~95% service level
            $targetCoverageDays = (int) (config('inventory.target_coverage_days') ?? 14);

            // Get all active products with their current stock
            $products = Product::where('status', 'active')->get();

            $predictions = [];

            foreach ($products as $product) {
                // Build daily sales for last 60 days
                $windowEnd = Carbon::now();
                $windowStart = Carbon::now()->subDays(60);

                $salesRows = OrderItem::where('product_id', $product->id)
                    ->whereHas('order', function ($query) use ($windowStart) {
                        $query->where('status', 'completed')
                            ->where('created_at', '>=', $windowStart);
                    })
                    ->selectRaw('DATE(created_at) as d, SUM(quantity) as qty')
                    ->groupBy('d')
                    ->get()
                    ->keyBy('d');

                // Assemble contiguous daily series (zeros for days without sales)
                $dailySeries = [];
                $cursor = $windowStart->copy()->startOfDay();
                while ($cursor->lte($windowEnd)) {
                    $key = $cursor->toDateString();
                    $dailySeries[$key] = isset($salesRows[$key]) ? (int) $salesRows[$key]->qty : 0;
                    $cursor->addDay();
                }

                // Choose best window based on recent activity
                $sum7 = array_sum(array_slice(array_values($dailySeries), -7));
                $sum14 = array_sum(array_slice(array_values($dailySeries), -14));
                $sum30 = array_sum(array_slice(array_values($dailySeries), -30));
                $window = $sum7 > 0 ? 7 : ($sum14 > 0 ? 14 : 30);

                $recent = array_slice(array_values($dailySeries), -$window);
                $dailyAverage = $window > 0 ? array_sum($recent) / $window : 0.0;

                // Standard deviation for safety stock
                $mean = $dailyAverage;
                $variance = 0.0;
                if ($window > 1) {
                    foreach ($recent as $v) {
                        $variance += pow($v - $mean, 2);
                    }
                    $variance = $variance / ($window - 1);
                }
                $stdDev = sqrt(max(0.0, $variance));

                // Demand and reliability metrics
                $predictedDemand7 = $dailyAverage * 7;
                $leadTimeDemand = $dailyAverage * $leadTimeDays;
                $safetyStock = $serviceLevelZ * $stdDev * sqrt(max(1, $leadTimeDays));
                $reorderPoint = $leadTimeDemand + $safetyStock;

                // Restock logic and recommendation
                $daysUntilStockout = $dailyAverage > 0 ? ($product->stock / $dailyAverage) : null;
                $restockNeeded = $product->stock <= $reorderPoint && $dailyAverage > 0;
                $targetStock = ($dailyAverage * $targetCoverageDays) + $safetyStock;
                $restockQuantity = $restockNeeded ? max(1, (int) round($targetStock - $product->stock)) : 0;

                // Trend (last 7 vs previous 7)
                $last7Days = Carbon::now()->subDays(7);
                $previous7Days = Carbon::now()->subDays(14);
                $lastWeekSales = OrderItem::where('product_id', $product->id)
                    ->whereHas('order', function ($query) use ($last7Days) {
                        $query->where('status', 'completed')
                            ->where('created_at', '>=', $last7Days);
                    })
                    ->sum('quantity');
                $previousWeekSales = OrderItem::where('product_id', $product->id)
                    ->whereHas('order', function ($query) use ($previous7Days, $last7Days) {
                        $query->where('status', 'completed')
                            ->where('created_at', '>=', $previous7Days)
                            ->where('created_at', '<', $last7Days);
                    })
                    ->sum('quantity');
                $trend = 'stable';
                if ($previousWeekSales == 0 && $lastWeekSales > 0) {
                    $trend = 'increasing';
                } elseif ($previousWeekSales > 0) {
                    $change = (($lastWeekSales - $previousWeekSales) / $previousWeekSales) * 100;
                    if ($change > 10) $trend = 'increasing';
                    elseif ($change < -10) $trend = 'decreasing';
                }

                $predictions[] = [
                    'id' => $product->id,
                    'name' => $product->name,
                    'category' => $product->category,
                    'current_stock' => $product->stock,
                    'price' => $product->price,
                    'daily_sales_average' => round($dailyAverage, 2),
                    'weekly_sales_average' => round($dailyAverage * 7, 2),
                    'predicted_demand_7_days' => round($predictedDemand7, 2),
                    'days_until_stockout' => $daysUntilStockout ? round($daysUntilStockout, 1) : null,
                    'restock_needed' => $restockNeeded,
                    'restock_quantity' => $restockQuantity,
                    'trend' => $trend,
                    'last_week_sales' => $lastWeekSales,
                    'previous_week_sales' => $previousWeekSales,
                    'status' => $this->getStockStatus($product->stock, $dailyAverage),
                    // Diagnostics (useful for auditing)
                    'window_used_days' => $window,
                    'std_dev' => round($stdDev, 2),
                    'lead_time_days' => $leadTimeDays,
                    'safety_stock' => (int) round($safetyStock),
                    'reorder_point' => (int) round($reorderPoint),
                    'target_coverage_days' => $targetCoverageDays,
                ];
            }

            // Sort by restock priority (restock needed first, then by days until stockout)
            usort($predictions, function ($a, $b) {
                if ($a['restock_needed'] && !$b['restock_needed']) return -1;
                if (!$a['restock_needed'] && $b['restock_needed']) return 1;
                $aDays = $a['days_until_stockout'] ?? PHP_FLOAT_MAX;
                $bDays = $b['days_until_stockout'] ?? PHP_FLOAT_MAX;
                return $aDays <=> $bDays;
            });

            return response()->json([
                'status' => 'success',
                'predictions' => $predictions,
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get inventory predictions: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getSalesTrends()
    {
        try {
            // Get sales data for the last 12 weeks
            $weeks = [];
            $salesData = [];
            
            for ($i = 11; $i >= 0; $i--) {
                $weekStart = Carbon::now()->subWeeks($i)->startOfWeek();
                $weekEnd = Carbon::now()->subWeeks($i)->endOfWeek();
                
                $weekSales = OrderItem::whereHas('order', function($query) use ($weekStart, $weekEnd) {
                    $query->where('status', 'completed')
                          ->where('created_at', '>=', $weekStart)
                          ->where('created_at', '<=', $weekEnd);
                })->sum('quantity');
                
                $weeks[] = $weekStart->format('M d');
                $salesData[] = $weekSales;
            }
            
            // Get top selling categories
            $topCategories = OrderItem::whereHas('order', function($query) {
                $query->where('status', 'completed')
                      ->where('created_at', '>=', Carbon::now()->subDays(30));
            })
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->select('products.category')
            ->selectRaw('SUM(order_items.quantity) as total_sold')
            ->groupBy('products.category')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();
            
            return response()->json([
                'status' => 'success',
                'weekly_trends' => [
                    'labels' => $weeks,
                    'data' => $salesData
                ],
                'top_categories' => $topCategories
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get sales trends: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getLowStockAlerts()
    {
        try {
            $alerts = [];
            
            $products = Product::where('status', 'active')->get();
            
            foreach ($products as $product) {
                // Get recent sales (last 7 days)
                $recentSales = OrderItem::where('product_id', $product->id)
                    ->whereHas('order', function($query) {
                        $query->where('status', 'completed')
                              ->where('created_at', '>=', Carbon::now()->subDays(7));
                    })
                    ->sum('quantity');
                
                $dailyAverage = $recentSales / 7;
                
                if ($dailyAverage > 0 && $product->stock <= $dailyAverage * 3) {
                    $alerts[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'category' => $product->category,
                        'current_stock' => $product->stock,
                        'daily_average' => round($dailyAverage, 2),
                        'days_until_stockout' => round($product->stock / $dailyAverage, 1),
                        'urgency' => $product->stock <= $dailyAverage ? 'critical' : 'warning'
                    ];
                }
            }
            
            // Sort by urgency
            usort($alerts, function($a, $b) {
                if ($a['urgency'] === 'critical' && $b['urgency'] !== 'critical') return -1;
                if ($a['urgency'] !== 'critical' && $b['urgency'] === 'critical') return 1;
                return $a['days_until_stockout'] <=> $b['days_until_stockout'];
            });
            
            return response()->json([
                'status' => 'success',
                'alerts' => $alerts
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get low stock alerts: ' . $e->getMessage()
            ], 500);
        }
    }

    private function getStockStatus($stock, $dailyAverage)
    {
        if ($dailyAverage <= 0) return 'stable';
        
        $daysUntilStockout = $stock / $dailyAverage;
        
        if ($daysUntilStockout <= 3) return 'critical';
        if ($daysUntilStockout <= 7) return 'warning';
        if ($daysUntilStockout <= 14) return 'low';
        
        return 'healthy';
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AdminPerformanceController extends Controller
{
    /**
     * Display performance dashboard
     */
    public function index()
    {
        $performanceData = $this->getPerformanceMetrics();

        return view('admin.performance.index', compact('performanceData'));
    }

    /**
     * Get performance metrics
     */
    public function getMetrics()
    {
        try {
            $metrics = $this->getPerformanceMetrics();

            return response()->json([
                'status' => 'success',
                'metrics' => $metrics,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get performance metrics: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Run performance optimization
     */
    public function optimize(Request $request)
    {
        try {
            $this->info('Performance optimization started by admin');

            // Run optimization command
            Artisan::call('boost:optimize', ['--force' => true]);

            $this->info('Performance optimization completed successfully');

            return response()->json([
                'status' => 'success',
                'message' => 'Performance optimization completed successfully',
            ]);
        } catch (\Exception $e) {
            Log::error('Performance optimization failed: '.$e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Performance optimization failed: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Clear specific caches
     */
    public function clearCache(Request $request)
    {
        try {
            $type = $request->get('type', 'all');

            switch ($type) {
                case 'config':
                    Artisan::call('config:clear');
                    break;
                case 'route':
                    Artisan::call('route:clear');
                    break;
                case 'view':
                    Artisan::call('view:clear');
                    break;
                case 'cache':
                    Artisan::call('cache:clear');
                    break;
                case 'all':
                default:
                    Artisan::call('config:clear');
                    Artisan::call('route:clear');
                    Artisan::call('view:clear');
                    Artisan::call('cache:clear');
                    break;
            }

            Log::info("Cache cleared by admin: {$type}");

            return response()->json([
                'status' => 'success',
                'message' => ucfirst($type).' cache cleared successfully',
            ]);
        } catch (\Exception $e) {
            Log::error('Cache clearing failed: '.$e->getMessage());

            return response()->json([
                'status' => 'error',
                'message' => 'Cache clearing failed: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get database performance metrics via API
     */
    public function getDatabaseMetricsApi()
    {
        try {
            $metrics = [
                'connection' => config('database.default'),
                'tables' => $this->getTableMetrics(),
                'slow_queries' => $this->getSlowQueries(),
                'connections' => $this->getConnectionMetrics(),
            ];

            return response()->json([
                'status' => 'success',
                'metrics' => $metrics,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to get database metrics: '.$e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get comprehensive performance metrics
     */
    private function getPerformanceMetrics(): array
    {
        return [
            'cache' => $this->getCacheMetrics(),
            'database' => $this->getDatabaseMetrics(),
            'system' => $this->getSystemMetrics(),
            'routes' => $this->getRouteMetrics(),
        ];
    }

    /**
     * Get cache performance metrics
     */
    private function getCacheMetrics(): array
    {
        $cacheKeys = [
            'product_categories',
            'active_products_count',
            'user_roles',
            'performance_metrics',
        ];

        $activeKeys = 0;
        $totalSize = 0;

        foreach ($cacheKeys as $key) {
            if (Cache::has($key)) {
                $activeKeys++;
                $totalSize += strlen(serialize(Cache::get($key)));
            }
        }

        return [
            'active_keys' => $activeKeys,
            'total_keys' => count($cacheKeys),
            'hit_rate' => round(($activeKeys / count($cacheKeys)) * 100, 2),
            'total_size' => $this->formatBytes($totalSize),
            'driver' => config('cache.default'),
        ];
    }

    /**
     * Get database metrics
     */
    private function getDatabaseMetrics(): array
    {
        return [
            'connection' => config('database.default'),
            'tables' => $this->getTableMetrics(),
        ];
    }

    /**
     * Get system metrics
     */
    private function getSystemMetrics(): array
    {
        return [
            'memory_usage' => $this->formatBytes(memory_get_usage(true)),
            'peak_memory' => $this->formatBytes(memory_get_peak_usage(true)),
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'environment' => config('app.env'),
            'debug_mode' => config('app.debug'),
        ];
    }

    /**
     * Get route performance metrics
     */
    private function getRouteMetrics(): array
    {
        $routes = app('router')->getRoutes();
        $totalRoutes = count($routes);
        $cachedRoutes = 0;

        try {
            if (file_exists(storage_path('framework/cache/routes.php'))) {
                $cachedRoutes = 1;
            }
        } catch (\Exception $e) {
            // Ignore errors
        }

        return [
            'total_routes' => $totalRoutes,
            'cached_routes' => $cachedRoutes,
            'cache_status' => $cachedRoutes ? 'Cached' : 'Not Cached',
        ];
    }

    /**
     * Get table metrics
     */
    private function getTableMetrics(): array
    {
        $tables = ['users', 'products', 'orders', 'order_items', 'cart_items', 'messages', 'stock_movements'];
        $metrics = [];

        foreach ($tables as $table) {
            try {
                if (Schema::hasTable($table)) {
                    $count = DB::table($table)->count();
                    $metrics[$table] = [
                        'exists' => true,
                        'count' => $count,
                        'size' => $this->getTableSize($table),
                    ];
                } else {
                    $metrics[$table] = [
                        'exists' => false,
                        'count' => 0,
                        'size' => '0 B',
                    ];
                }
            } catch (\Exception $e) {
                $metrics[$table] = [
                    'exists' => false,
                    'count' => 0,
                    'size' => 'Error',
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $metrics;
    }

    /**
     * Get table size (MySQL specific)
     */
    private function getTableSize(string $table): string
    {
        try {
            if (config('database.default') === 'mysql') {
                $result = DB::select("
                    SELECT 
                        ROUND(((data_length + index_length) / 1024 / 1024), 2) AS 'size_mb'
                    FROM information_schema.tables 
                    WHERE table_schema = DATABASE() 
                    AND table_name = ?
                ", [$table]);

                if (! empty($result)) {
                    return $result[0]->size_mb.' MB';
                }
            }
        } catch (\Exception $e) {
            // Ignore errors
        }

        return 'N/A';
    }

    /**
     * Get slow queries (if available)
     */
    private function getSlowQueries(): array
    {
        // This would typically query a slow query log
        // For now, return empty array
        return [];
    }

    /**
     * Get connection metrics
     */
    private function getConnectionMetrics(): array
    {
        try {
            $connection = DB::connection();
            $pdo = $connection->getPdo();

            return [
                'driver' => $connection->getDriverName(),
                'database' => $connection->getDatabaseName(),
                'server_version' => $pdo->getAttribute(\PDO::ATTR_SERVER_VERSION),
                'client_version' => $pdo->getAttribute(\PDO::ATTR_CLIENT_VERSION),
            ];
        } catch (\Exception $e) {
            return [
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Format bytes to human readable format
     */
    private function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, $precision).' '.$units[$i];
    }
}

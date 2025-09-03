<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class PerformanceMonitoringMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Only run performance monitoring in production or when explicitly enabled
        if (!app()->environment('production') && !config('app.debug')) {
            return $next($request);
        }

        $startTime = microtime(true);
        $startMemory = memory_get_usage();

        $response = $next($request);

        $endTime = microtime(true);
        $endMemory = memory_get_usage();

        $executionTime = ($endTime - $startTime) * 1000; // Convert to milliseconds
        $memoryUsage = $endMemory - $startMemory;

        // Log performance metrics for slow requests
        if ($executionTime > 500) { // Log requests taking more than 500ms
            Log::warning('Slow request detected', [
                'url' => $request->fullUrl(),
                'method' => $request->method(),
                'execution_time' => round($executionTime, 2).'ms',
                'memory_usage' => $this->formatBytes($memoryUsage),
                'user_agent' => $request->userAgent(),
                'ip' => $request->ip(),
            ]);
        }

        // Add performance headers for monitoring
        $response->headers->set('X-Execution-Time', round($executionTime, 2).'ms');
        $response->headers->set('X-Memory-Usage', $this->formatBytes($memoryUsage));

        // Cache performance metrics for analytics
        $this->cachePerformanceMetrics($request, $executionTime, $memoryUsage);

        return $response;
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

    /**
     * Cache performance metrics for analytics
     */
    private function cachePerformanceMetrics(Request $request, float $executionTime, int $memoryUsage): void
    {
        try {
            $route = $request->route();
            $routeName = $route ? $route->getName() : 'unnamed';

            $metrics = [
                'count' => 1,
                'total_time' => $executionTime,
                'avg_time' => $executionTime,
                'total_memory' => $memoryUsage,
                'avg_memory' => $memoryUsage,
                'last_accessed' => now()->toISOString(),
            ];

            $cacheKey = "performance_metrics:{$routeName}";

            if (Cache::has($cacheKey)) {
                $existing = Cache::get($cacheKey);
                $metrics['count'] = $existing['count'] + 1;
                $metrics['total_time'] = $existing['total_time'] + $executionTime;
                $metrics['avg_time'] = $metrics['total_time'] / $metrics['count'];
                $metrics['total_memory'] = $existing['total_memory'] + $memoryUsage;
                $metrics['avg_memory'] = $metrics['total_memory'] / $metrics['count'];
            }

            Cache::put($cacheKey, $metrics, 3600); // Cache for 1 hour
        } catch (\Exception $e) {
            // Silently fail to not impact performance
        }
    }
}

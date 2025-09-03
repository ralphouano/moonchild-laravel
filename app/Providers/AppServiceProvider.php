<?php

namespace App\Providers;

use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Performance optimizations for Laravel Boost
        if ($this->app->environment('production')) {
            $this->app->singleton('cache.store', function ($app) {
                return $app['cache']->driver('redis');
            });
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Database query monitoring in development
        if ($this->app->environment('local')) {
            DB::listen(function (QueryExecuted $event) {
                if ($event->time > 100) { // Log slow queries (>100ms)
                    Log::warning('Slow query detected', [
                        'sql' => $event->sql,
                        'bindings' => $event->bindings,
                        'time' => $event->time,
                        'connection' => $event->connectionName,
                    ]);
                }
            });
        }

        // Performance optimizations
        $this->optimizePerformance();

        // Cache warmup for frequently accessed data
        $this->warmupCache();
    }

    /**
     * Apply performance optimizations
     */
    private function optimizePerformance(): void
    {
        try {
            // Optimize database connections
            if (config('database.default') === 'mysql') {
                DB::statement('SET SESSION sql_mode = "STRICT_TRANS_TABLES,NO_ZERO_DATE,NO_ZERO_IN_DATE,ERROR_FOR_DIVISION_BY_ZERO"');
            }

            // Enable query result caching for read-heavy operations
            if ($this->app->environment('production')) {
                Schema::defaultStringLength(191);
            }
        } catch (\Exception $e) {
            // Silently fail if database is not available (e.g., during config caching)
            Log::debug('Database optimization skipped: ' . $e->getMessage());
        }
    }

    /**
     * Warm up cache with frequently accessed data
     */
    private function warmupCache(): void
    {
        // Only warm up cache in production
        if (! $this->app->environment('production')) {
            return;
        }

        try {
            // Cache product categories
            if (! Cache::has('product_categories')) {
                Cache::remember('product_categories', 3600, function () {
                    return \App\Models\Product::distinct()->pluck('category')->filter()->values();
                });
            }

            // Cache active products count
            if (! Cache::has('active_products_count')) {
                Cache::remember('active_products_count', 1800, function () {
                    return \App\Models\Product::where('status', 'active')->count();
                });
            }

            // Cache user roles for authorization
            if (! Cache::has('user_roles')) {
                Cache::remember('user_roles', 7200, function () {
                    return \App\Models\User::distinct()->pluck('role')->filter()->values();
                });
            }

        } catch (\Exception $e) {
            Log::warning('Cache warmup failed', ['error' => $e->getMessage()]);
        }
    }
}

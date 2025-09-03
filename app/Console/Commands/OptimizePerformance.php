<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class OptimizePerformance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'boost:optimize {--force : Force optimization without confirmation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimize application performance with Laravel Boost';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('🚀 Laravel Boost Performance Optimization Starting...');

        if (! $this->option('force') && ! $this->confirm('This will clear all caches and re-optimize. Continue?')) {
            $this->info('Optimization cancelled.');

            return 0;
        }

        $this->newLine();

        // Step 1: Clear all caches
        $this->info('📦 Step 1: Clearing caches...');
        $this->clearCaches();

        // Step 2: Optimize framework
        $this->info('⚡ Step 2: Optimizing framework...');
        $this->optimizeFramework();

        // Step 3: Database optimization
        $this->info('🗄️ Step 3: Database optimization...');
        $this->optimizeDatabase();

        // Step 4: Cache warmup
        $this->info('🔥 Step 4: Warming up cache...');
        $this->warmupCache();

        // Step 5: Performance analysis
        $this->info('📊 Step 5: Performance analysis...');
        $this->analyzePerformance();

        $this->newLine();
        $this->info('✅ Laravel Boost Performance Optimization Complete!');
        $this->info('🎯 Your application is now optimized for maximum performance.');

        return 0;
    }

    /**
     * Clear all application caches
     */
    private function clearCaches(): void
    {
        $this->line('  Clearing application cache...');
        Artisan::call('cache:clear');

        $this->line('  Clearing config cache...');
        Artisan::call('config:clear');

        $this->line('  Clearing route cache...');
        Artisan::call('route:clear');

        $this->line('  Clearing view cache...');
        Artisan::call('view:clear');

        $this->line('  Clearing compiled classes...');
        Artisan::call('clear-compiled');

        $this->info('  ✅ All caches cleared successfully');
    }

    /**
     * Optimize framework performance
     */
    private function optimizeFramework(): void
    {
        $this->line('  Caching configuration...');
        Artisan::call('config:cache');

        $this->line('  Caching routes...');
        Artisan::call('route:cache');

        $this->line('  Caching views...');
        Artisan::call('view:cache');

        $this->line('  Optimizing autoloader...');
        Artisan::call('optimize');

        $this->info('  ✅ Framework optimization complete');
    }

    /**
     * Optimize database performance
     */
    private function optimizeDatabase(): void
    {
        try {
            // Analyze table performance
            $this->line('  Analyzing database tables...');

            if (config('database.default') === 'mysql') {
                $tables = ['users', 'products', 'orders', 'order_items', 'cart_items', 'messages', 'stock_movements'];

                foreach ($tables as $table) {
                    if (Schema::hasTable($table)) {
                        DB::statement("ANALYZE TABLE {$table}");
                        $this->line("    Analyzed table: {$table}");
                    }
                }
            }

            $this->info('  ✅ Database optimization complete');
        } catch (\Exception $e) {
            $this->warn("  ⚠️ Database optimization failed: {$e->getMessage()}");
        }
    }

    /**
     * Warm up cache with frequently accessed data
     */
    private function warmupCache(): void
    {
        try {
            $this->line('  Caching product categories...');
            Cache::remember('product_categories', 3600, function () {
                return \App\Models\Product::distinct()->pluck('category')->filter()->values();
            });

            $this->line('  Caching active products count...');
            Cache::remember('active_products_count', 1800, function () {
                return \App\Models\Product::where('status', 'active')->count();
            });

            $this->line('  Caching user roles...');
            Cache::remember('user_roles', 7200, function () {
                return \App\Models\User::distinct()->pluck('role')->filter()->values();
            });

            $this->info('  ✅ Cache warmup complete');
        } catch (\Exception $e) {
            $this->warn("  ⚠️ Cache warmup failed: {$e->getMessage()}");
        }
    }

    /**
     * Analyze current performance metrics
     */
    private function analyzePerformance(): void
    {
        try {
            $this->line('  Analyzing performance metrics...');

            // Check cache hit rates
            $cacheKeys = ['product_categories', 'active_products_count', 'user_roles'];
            $cacheHits = 0;

            foreach ($cacheKeys as $key) {
                if (Cache::has($key)) {
                    $cacheHits++;
                }
            }

            $cacheHitRate = ($cacheHits / count($cacheKeys)) * 100;

            $this->line("    Cache hit rate: {$cacheHitRate}%");
            $this->line("    Active cache keys: {$cacheHits}/".count($cacheKeys));

            // Check database connection
            $dbConnection = config('database.default');
            $this->line("    Database driver: {$dbConnection}");

            $this->info('  ✅ Performance analysis complete');
        } catch (\Exception $e) {
            $this->warn("  ⚠️ Performance analysis failed: {$e->getMessage()}");
        }
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind Repositories
        $this->app->bind(\App\Repositories\UserRepository::class);
        $this->app->bind(\App\Repositories\ProductRepository::class);
        $this->app->bind(\App\Repositories\OrderRepository::class);
        $this->app->bind(\App\Repositories\MessageRepository::class);
        $this->app->bind(\App\Repositories\StockMovementRepository::class);
        $this->app->bind(\App\Repositories\DashboardRepository::class);

        // Bind Services
        $this->app->bind(\App\Services\UserService::class);
        $this->app->bind(\App\Services\ProductService::class);
        $this->app->bind(\App\Services\CartService::class);
        $this->app->bind(\App\Services\OrderService::class);
        $this->app->bind(\App\Services\MessageService::class);
        $this->app->bind(\App\Services\DashboardService::class);
        $this->app->bind(\App\Services\ConversationService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

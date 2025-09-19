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
        // Repository bindings
        $this->app->bind(
            \App\Repositories\RestaurantRepositoryInterface::class,
            \App\Repositories\RestaurantRepository::class
        );

        $this->app->bind(
            \App\Repositories\OrderRepositoryInterface::class,
            \App\Repositories\OrderRepository::class
        );

        // Service bindings
        $this->app->singleton(\App\Services\CacheManager::class);
        $this->app->singleton(\App\Transformers\AnalyticsTransformer::class);
        $this->app->singleton(\App\Services\AnalyticsCalculator::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

<?php

namespace App\Providers;

use App\Models\User;
use App\Models\Product;
use App\Repositories\AuthRepository;
use App\Repositories\ProductRepository;
use App\Services\AuthService;
use App\Services\ProductService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register repositories
        $this->app->bind(AuthRepository::class, function ($app) {
            return new AuthRepository(new User());
        });

        $this->app->bind(ProductRepository::class, function ($app) {
            return new ProductRepository(new Product());
        });

        // Register services
        $this->app->bind(AuthService::class, function ($app) {
            return new AuthService($app->make(AuthRepository::class));
        });

        $this->app->bind(ProductService::class, function ($app) {
            return new ProductService($app->make(ProductRepository::class));
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

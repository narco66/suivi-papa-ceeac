<?php

namespace App\Providers;

use App\Services\AvancementService;
use App\Services\ConsolidationService;
use App\Services\FinanceService;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Enregistrer les services de consolidation
        $this->app->singleton(AvancementService::class, function ($app) {
            return new AvancementService();
        });

        $this->app->singleton(FinanceService::class, function ($app) {
            return new FinanceService();
        });

        $this->app->singleton(ConsolidationService::class, function ($app) {
            return new ConsolidationService(
                $app->make(AvancementService::class),
                $app->make(FinanceService::class)
            );
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Route::aliasMiddleware('permission', PermissionMiddleware::class);
        Route::aliasMiddleware('role', RoleMiddleware::class);
        Route::aliasMiddleware('role_or_permission', RoleOrPermissionMiddleware::class);
    }
}

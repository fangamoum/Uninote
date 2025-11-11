<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Utiliser Bootstrap 5 pour les paginations
        Paginator::useBootstrapFive();

        // Directive Blade personnalisée : @role('admin') ou @role(['admin', 'assistant'])
        Blade::if('role', function ($role) {
            if (!auth()->check()) {
                return false;
            }

            $userRole = auth()->user()->role;

            return is_array($role)
                ? in_array($userRole, $role)
                : $userRole === $role;
        });
    }
}

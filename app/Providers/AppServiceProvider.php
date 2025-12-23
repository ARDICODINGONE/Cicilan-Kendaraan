<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;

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
        // Simple Blade conditionals for role checks used in views:
        Blade::if('admin', function () {
            return Auth::check() && (Auth::user()->hak_akses ?? '') === 'admin';
        });

        Blade::if('petugas', function () {
            return Auth::check() && (Auth::user()->hak_akses ?? '') === 'petugas';
        });

        Blade::if('role', function ($roles) {
            if (!Auth::check()) return false;
            $hak = strtolower(trim((string) (Auth::user()->hak_akses ?? '')));
            $allowed = is_array($roles) ? $roles : array_map('trim', explode(',', $roles));
            return in_array($hak, $allowed, true);
        });
    }
}

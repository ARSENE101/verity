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
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Redirect home to cases index
        \Illuminate\Support\Facades\Route::redirect('/', '/cases');
        \Illuminate\Support\Facades\Route::redirect('/dashboard', '/cases');
    }
}

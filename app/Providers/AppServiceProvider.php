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
        // Register services
        $this->app->singleton(\App\Services\ApplicationService::class);
        $this->app->singleton(\App\Services\ConsultancyService::class);
        $this->app->singleton(\App\Services\StudentService::class);
        $this->app->singleton(\App\Services\AdminService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

<?php

namespace App\Providers;

use App\Services\ServicioService;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ServicioService::class, function ($app) {
            return new ServicioService();
        });
    }

    public function boot(): void
    {
        //
    }
}

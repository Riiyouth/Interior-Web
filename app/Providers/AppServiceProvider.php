<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\View\Composers\NavComposer;
use Illuminate\Routing\Router;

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
        // Register view composer for the navbar to keep view logic out of Blade
        View::composer('components.navbar', NavComposer::class);

        // Register route middleware alias for admin protection
        $this->app->make(Router::class)->aliasMiddleware('is_admin', \App\Http\Middleware\IsAdmin::class);
    }
}

<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::addNamespace('emails', resource_path('views/emails'));
        Paginator::useBootstrapFour();

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}

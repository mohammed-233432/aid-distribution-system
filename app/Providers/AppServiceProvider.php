<?php

namespace App\Providers;

use App\Services\AlertCenterService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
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
        Paginator::useTailwind();

        View::composer('layouts.app', function ($view): void {
            $count = 0;
            if (Auth::check() && Auth::user()->hasPermission('alerts.view')) {
                $count = app(AlertCenterService::class)->summaryCached()['total'];
            }

            $view->with('navigationAlertCount', $count);
        });
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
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
        View::composer('back.partials.header', function ($view) {
            $user = Auth::guard('web')->check()
                ? Auth::user()
                : (Auth::guard('guardian')->check()
                    ? Auth::guard('guardian')->user()
                    : null);

            $count_notifications = $user ? $user->notifications->whereNull('read_at')->count() : 0;

            $view->with('count_notifications', $count_notifications);
        });
    }
}

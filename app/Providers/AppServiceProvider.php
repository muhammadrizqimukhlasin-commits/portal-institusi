<?php

namespace App\Providers;

use App\Models\SiteLink;
use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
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
        Gate::policy(User::class, UserPolicy::class);

        View::composer('components.footer', function ($view): void {
            $view->with('siteLinks', SiteLink::query()->active()->orderBy('sort_order')->get());
        });
    }
}

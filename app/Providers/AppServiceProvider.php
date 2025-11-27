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
        // Bind custom Ticket model so vendor package uses it
        $this->app->bind(
            \daacreators\CreatorsTicketing\Models\Ticket::class,
            \App\Models\Ticket::class
        );

        // Register Laravel Dusk for browser testing in local and testing environments
        if ($this->app->environment('local', 'testing')) {
            $this->app->register(\Laravel\Dusk\DuskServiceProvider::class);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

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
        try {
            $stripePublic = setting('stripe_public_key');
            $stripeSecret = setting('stripe_secret_key');
        } catch (\Throwable $e) {
            $stripePublic = null;
            $stripeSecret = null;
        }

        config([
            'cashier.key' => $stripePublic ?: env('STRIPE_KEY'),
            'cashier.secret' => $stripeSecret ?: env('STRIPE_SECRET'),
        ]);
    }
}

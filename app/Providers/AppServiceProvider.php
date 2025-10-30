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
        // Bind VehicleRepository Interface to Implementation
        $this->app->bind(
            \App\Repositories\Interfaces\VehicleRepositoryInterface::class,
            \App\Repositories\VehicleRepository::class
        );

        // Bind LeaseOfferRepository Interface to Implementation
        $this->app->bind(
            \App\Repositories\Interfaces\LeaseOfferRepositoryInterface::class,
            \App\Repositories\LeaseOfferRepository::class
        );

        // Bind LeaseQuoteRepository Interface to Implementation
        $this->app->bind(
            \App\Repositories\Interfaces\LeaseQuoteRepositoryInterface::class,
            \App\Repositories\LeaseQuoteRepository::class
        );

        // Bind LeaseContractRepository Interface to Implementation
        $this->app->bind(
            \App\Repositories\Interfaces\LeaseContractRepositoryInterface::class,
            \App\Repositories\LeaseContractRepository::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

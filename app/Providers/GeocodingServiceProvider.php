<?php

namespace App\Providers;

use App\Services\Geocoding\GeocodingCachedService;
use App\Services\Geocoding\GeocodingFactory;
use App\Services\Geocoding\GeocodingService;
use Illuminate\Support\ServiceProvider;

class GeocodingServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(GeocodingService::class, function () {
            // First, create the core geocoding service (with fallback logic)
            $geocodingService = GeocodingFactory::create();

            // Then, wrap it with the caching decorator
            return new GeocodingCachedService($geocodingService);
        });
    }
}

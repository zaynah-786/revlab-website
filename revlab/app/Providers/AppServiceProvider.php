<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\SpotifyAPI;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
        public function register(): void
        {
            $this->app->singleton(SpotifyAPI::class, function ($app) {
                return new SpotifyAPI(
                    config('services.spotify.client_id'),
                    config('services.spotify.client_secret')
                );
            });
        }
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}

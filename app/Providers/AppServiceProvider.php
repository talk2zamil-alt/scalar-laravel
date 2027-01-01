<?php

namespace App\Providers;

use App\Models\Post;
use App\Models\Price;
use App\Models\Service;
use Illuminate\Support\Facades\Cache;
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
        // Remember when something on the website changed, so the dashboard can say
        // that it still has to go online. "php artisan site:save" clears it.
        foreach ([Service::class, Price::class, Post::class] as $model) {
            foreach (['created', 'updated', 'deleted'] as $event) {
                $model::$event(fn () => Cache::forever('website-changed', now()->toIso8601String()));
            }
        }
    }
}

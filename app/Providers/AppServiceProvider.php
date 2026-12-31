<?php

namespace App\Providers;

use App\Models\WebsiteSetting;
use App\Services\SeoService;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SeoService::class, fn () => new SeoService());
    }

    public function boot(): void
    {
        // Settings are cached in Redis behind the kikonews: prefix; a missing DB
        // must never break the front-end during the first migration.
        $settings = [];
        try {
            if (Schema::hasTable('website_settings')) {
                $settings = WebsiteSetting::pluck('value', 'key')->all();
            }
        } catch (\Throwable $e) {
            report($e);
        }
        View::share('siteSettings', $settings);
    }
}

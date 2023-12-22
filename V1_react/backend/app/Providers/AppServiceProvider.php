<?php

namespace App\Providers;

use App\Docs\ApiDocumentation;
use Dedoc\Scramble\Scramble;
use Illuminate\Support\Facades\URL;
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
        // Behind Render's proxy every request reaches PHP over http: force https links in production.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // OpenAPI docs served at /docs/api: Scramble reads the routes and form requests, ApiDocumentation adds the rest.
        Scramble::afterOpenApiGenerated(fn ($openApi) => (new ApiDocumentation())($openApi));
    }
}

<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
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

        Blade::directive('money', function ($expression) {
            return "<?php echo e(\App\Support\Money::format($expression)); ?>";
        });
    }
}

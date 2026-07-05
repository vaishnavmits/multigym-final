<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\SaaS\Tenant\Services\GymResolver;

class TenantServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(config_path('tenant.php'), 'tenant');

        $this->app->singleton(GymResolver::class, function ($app) {
            return new GymResolver($app->make('config')->get('tenant.model'));
        });

        $this->registerTenantHelpers();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->bootTenantConfiguration();
        $this->shareTenantInformation();
    }

    /**
     * Register tenant helper functions.
     *
     * Helpers are loaded here so they are available across the application
     * without requiring a separate composer autoload file.
     */
    protected function registerTenantHelpers(): void
    {
        if (file_exists(app_path('SaaS/Tenant/Helpers/helpers.php'))) {
            require_once app_path('SaaS/Tenant/Helpers/helpers.php');
        }
    }

    /**
     * Ensure tenant config is merged and available.
     */
    protected function bootTenantConfiguration(): void
    {
        $this->app->make('config')->get('tenant');
    }

    /**
     * Share tenant information into views and the application container.
     */
    protected function shareTenantInformation(): void
    {
        $resolver = $this->app->make(GymResolver::class);

        if ($gym = $resolver->current()) {
            view()->share('currentGym', $gym);
        }
    }
}

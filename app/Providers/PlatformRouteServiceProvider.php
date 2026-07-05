<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Routing\Router;

class PlatformRouteServiceProvider extends ServiceProvider
{
    public function boot(Router $router): void
    {
        $router->group([
            'namespace' => 'App\Http\Controllers\Platform',
            'middleware' => ['web'],
        ], function () {
            require base_path('routes/platform.php');
        });
    }
}

<?php

use App\Providers\AppServiceProvider;
use App\Providers\TenantServiceProvider;
use App\Providers\AuthServiceProvider;
use App\Providers\PlatformRouteServiceProvider;

return [
    AppServiceProvider::class,
    TenantServiceProvider::class,
    AuthServiceProvider::class,
    PlatformRouteServiceProvider::class,
];

<?php

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Jika aplikasi sedang maintenance
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Autoload Composer
require __DIR__.'/../vendor/autoload.php';

// Bootstrap Laravel
$app = require_once __DIR__.'/../bootstrap/app.php';

/** @var Kernel $kernel */
$kernel = $app->make(Kernel::class);

// Tangkap request HTTP
$request = Request::capture();

// Tangani request dan dapatkan response
$response = $kernel->handle($request);

// Kirim response ke browser
$response->send();

// Selesaikan lifecycle aplikasi
$kernel->terminate($request, $response);

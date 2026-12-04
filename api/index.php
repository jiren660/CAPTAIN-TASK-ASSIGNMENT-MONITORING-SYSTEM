<?php

// Provide safe defaults on Vercel serverless unless overridden in Vercel Project Settings.
$tmpDir = sys_get_temp_dir();
$vercelDefaults = [
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'APP_CONFIG_CACHE' => $tmpDir.'/config.php',
    'APP_EVENTS_CACHE' => $tmpDir.'/events.php',
    'APP_PACKAGES_CACHE' => $tmpDir.'/packages.php',
    'APP_ROUTES_CACHE' => $tmpDir.'/routes.php',
    'APP_SERVICES_CACHE' => $tmpDir.'/services.php',
    'VIEW_COMPILED_PATH' => $tmpDir.'/storage/framework/views',
    'LOG_CHANNEL' => 'stderr',
    'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'cookie',
];

foreach ($vercelDefaults as $key => $value) {
    if (getenv($key) === false && !isset($_ENV[$key]) && !isset($_SERVER[$key])) {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

require __DIR__.'/../public/index.php';

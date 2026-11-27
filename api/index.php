<?php

use Illuminate\Http\Request;

$root = dirname(__DIR__);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if (in_array($method, ['GET', 'HEAD'], true) && is_string($path)) {
    $asset = preg_match('#^/build/assets/[\w.-]+\.(?:js|css)$#D', $path) === 1;
    $type = match (true) {
        $asset => str_ends_with($path, '.css') ? 'text/css' : 'application/javascript',
        $path === '/favicon.ico' => 'image/x-icon',
        $path === '/robots.txt' => 'text/plain',
        default => null,
    };

    if ($type !== null && is_file($file = $root.'/public'.$path)) {
        header('Content-Type: '.$type);
        header('X-Content-Type-Options: nosniff');
        header('Cache-Control: '.($asset ? 'public, max-age=31536000, immutable' : 'public, max-age=3600'));
        if ($method === 'GET') {
            readfile($file);
        }

        return;
    }
}

define('LARAVEL_START', microtime(true));
require $root.'/vendor/autoload.php';

$vercelHost = getenv('VERCEL_URL') ?: null;
$storage = sys_get_temp_dir().'/unisys-demo-'.substr(hash('sha256', $root.'|'.$vercelHost), 0, 12);
foreach (['framework/views', 'app/private', 'app/public', 'fonts'] as $directory) {
    $directory = $storage.'/'.$directory;
    if (! is_dir($directory) && ! @mkdir($directory, 0700, true) && ! is_dir($directory)) {
        throw new RuntimeException('Could not create demo storage.');
    }
}

$database = $storage.'/database.sqlite';
if (! is_file($database)) {
    $lock = fopen($storage.'/database.lock', 'c');
    if ($lock === false || ! flock($lock, LOCK_EX)) {
        throw new RuntimeException('Could not lock demo database.');
    }

    try {
        if (! is_file($database)) {
            $seed = $database.'.seed';
            if (! copy($root.'/database/vercel-demo.sqlite', $seed) || ! rename($seed, $database)) {
                throw new RuntimeException('Could not initialize demo database.');
            }
        }
    } finally {
        fclose($lock);
    }
}

$_SERVER = [
    'UNISYS_VERCEL_DEMO' => 'true',
    'APP_NAME' => getenv('APP_NAME') ?: 'UniSys',
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'DB_CONNECTION' => 'sqlite',
    'DB_URL' => '(null)',
    'DB_DATABASE' => $database,
    'SESSION_DRIVER' => 'cookie',
    'SESSION_SECURE_COOKIE' => 'true',
    'CACHE_STORE' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'LOG_CHANNEL' => 'stderr',
] + $_SERVER;

if ($vercelHost && ! getenv('APP_URL')) {
    $_SERVER['APP_URL'] = 'https://'.$vercelHost;
}

$app = require $root.'/bootstrap/app.php';
$app->loadEnvironmentFrom('.env.vercel')->useStoragePath($storage);
$app->handleRequest(Request::capture());

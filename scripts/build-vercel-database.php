<?php

use Symfony\Component\Console\Input\ArrayInput;

$root = dirname(__DIR__);
require $root.'/vendor/autoload.php';

$database = tempnam($root.'/database', 'demo-');
if ($database === false) {
    throw new RuntimeException('Could not create demo database.');
}

$_SERVER = [
    'UNISYS_VERCEL_DEMO' => 'true',
    'DB_CONNECTION' => 'sqlite',
    'DB_URL' => '(null)',
    'DB_DATABASE' => $database,
    'CACHE_STORE' => 'array',
] + $_SERVER;

try {
    $app = require $root.'/bootstrap/app.php';
    $app->loadEnvironmentFrom('.env.vercel');
    $status = $app->handleCommand(new ArrayInput([
        'command' => 'migrate',
        '--seed' => true,
        '--force' => true,
        '--no-interaction' => true,
    ]));
    $app->make('db')->purge('sqlite');

    if ($status === 0 && ! rename($database, $root.'/database/vercel-demo.sqlite')) {
        throw new RuntimeException('Could not save demo database.');
    }
} finally {
    if (is_file($database)) {
        unlink($database);
    }
}

exit($status);

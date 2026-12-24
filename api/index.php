<?php
declare(strict_types=1);

ini_set('display_errors', '1');
error_reporting(E_ALL);

$tmpDirectories = [
    '/tmp/storage/framework/views',
    '/tmp/storage/framework/cache/data',
    '/tmp/storage/framework/sessions',
    '/tmp/storage/logs',
];

foreach ($tmpDirectories as $directory) {
    if (! is_dir($directory)) {
        mkdir($directory, 0755, true);
    }
}

$vercelDefaults = [
    'APP_CONFIG_CACHE' => '/tmp/config.php',
    'APP_EVENTS_CACHE' => '/tmp/events.php',
    'APP_PACKAGES_CACHE' => '/tmp/packages.php',
    'APP_ROUTES_CACHE' => '/tmp/routes.php',
    'APP_SERVICES_CACHE' => '/tmp/services.php',
    'VIEW_COMPILED_PATH' => '/tmp/storage/framework/views',
    'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'cookie',
    'QUEUE_CONNECTION' => 'sync',
    'LOG_CHANNEL' => 'stderr',
];

foreach ($vercelDefaults as $key => $value) {
    $current = getenv($key);

    if ($current === false || $current === '') {
        putenv($key.'='.$value);
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

$databaseConnection = getenv('DB_CONNECTION') ?: 'sqlite';
$databasePath = getenv('DB_DATABASE') ?: '';

if ($databaseConnection === 'sqlite' && ($databasePath === '' || ! is_writable(dirname($databasePath)))) {
    $sourceSqlite = __DIR__.'/../database/database.sqlite';
    $tmpSqlite = '/tmp/database.sqlite';

    if (file_exists($sourceSqlite) && ! file_exists($tmpSqlite)) {
        copy($sourceSqlite, $tmpSqlite);
    }

    if (file_exists($tmpSqlite)) {
        putenv('DB_DATABASE='.$tmpSqlite);
        $_ENV['DB_DATABASE'] = $tmpSqlite;
        $_SERVER['DB_DATABASE'] = $tmpSqlite;
    }
}

require __DIR__.'/../public/index.php';

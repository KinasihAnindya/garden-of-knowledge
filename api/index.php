<?php

declare(strict_types=1);

$isDebug = filter_var(getenv('APP_DEBUG') ?: ($_ENV['APP_DEBUG'] ?? 'false'), FILTER_VALIDATE_BOOL);
ini_set('display_errors', $isDebug ? '1' : '0');
error_reporting($isDebug ? E_ALL : 0);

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
    'APP_DEBUG' => 'false',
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
$databaseHost = getenv('DB_HOST') ?: '';

if (in_array($databaseConnection, ['mysql', 'mariadb'], true)
    && ! in_array($databaseHost, ['', '127.0.0.1', 'localhost'], true)
    && (getenv('MYSQL_ATTR_SSL_CA') === false || getenv('MYSQL_ATTR_SSL_CA') === '')
) {
    foreach (['/etc/ssl/certs/ca-certificates.crt', '/etc/pki/tls/certs/ca-bundle.crt', '/etc/ssl/cert.pem'] as $caPath) {
        if (file_exists($caPath)) {
            putenv('MYSQL_ATTR_SSL_CA='.$caPath);
            $_ENV['MYSQL_ATTR_SSL_CA'] = $caPath;
            $_SERVER['MYSQL_ATTR_SSL_CA'] = $caPath;
            break;
        }
    }
}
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

try {
    require __DIR__.'/../public/index.php';
} catch (Throwable $e) {
    http_response_code(500);

    if ($isDebug) {
        echo '<pre style="padding:20px;background:#111;color:#fff;white-space:pre-wrap;">';
        echo 'ERROR: '.$e->getMessage()."\n\n";
        echo 'FILE: '.$e->getFile().' (line '.$e->getLine().")\n\n";
        echo $e->getTraceAsString();
        echo '</pre>';
    } else {
        echo '500 | Terjadi kesalahan pada server.';
    }
}

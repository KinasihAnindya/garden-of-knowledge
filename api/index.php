<?php

declare(strict_types=1);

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

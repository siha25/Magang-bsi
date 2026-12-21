<?php

declare(strict_types=1);

$storagePath = '/tmp/storage';

foreach ([
    'app/private',
    'app/public',
    'framework/cache/data',
    'framework/sessions',
    'framework/views',
    'logs',
] as $directory) {
    $path = $storagePath.'/'.$directory;
    if (! is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

$_ENV['LARAVEL_STORAGE_PATH'] ??= $storagePath;
$_SERVER['LARAVEL_STORAGE_PATH'] ??= $storagePath;
$_ENV['VIEW_COMPILED_PATH'] ??= $storagePath.'/framework/views';
$_SERVER['VIEW_COMPILED_PATH'] ??= $storagePath.'/framework/views';

$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

require __DIR__.'/../public/index.php';

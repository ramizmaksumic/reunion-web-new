<?php

use Illuminate\Foundation\Bootstrap\LoadConfiguration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

if (PHP_SAPI !== 'cli-server' || $_SERVER['HTTP_HOST'] !== '127.0.0.1:18767'
    || (int) $_SERVER['SERVER_PORT'] !== 18767) {
    http_response_code(403);
    exit;
}
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];
if ($path === '/__browser_ready' && $method === 'GET') {
    exit('ready-'.getmypid());
}
if (($_SERVER['HTTP_X_BROWSER_GUARD'] ?? '') !== 'mock-only') {
    http_response_code(403);
    exit;
}

if ($method === 'GET' && preg_match('~^/(assets|images|build)/[a-zA-Z0-9_./-]+\.(css|js|woff2?|ttf|svg|png|jpe?g|webp|ico)$~iD', $path)
    && ! str_contains($path, '..') && is_file($_SERVER['DOCUMENT_ROOT'].$path)) {
    return false;
}
$allowed = [
    'GET' => ['/zatrazi-ponudu', '/politika-privatnosti', '/politika-kolacica', '/livewire/livewire.min.js'],
    'POST' => ['/livewire/update', '/livewire/upload-file'],
];
if (! in_array($path, $allowed[$method] ?? [], true)) {
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__, 2);
$dir = realpath(getenv('BROWSER_DIR') ?: '');
$port = (int) getenv('BROWSER_SMTP');
$key = getenv('BROWSER_KEY');
if (! $dir || ! preg_match('/^reunion-e2e-[a-zA-Z0-9]{6}$/D', basename($dir))
    || realpath(ini_get('upload_tmp_dir')) !== realpath($dir.'/uploads')
    || ! is_file($dir.'/case.sqlite') || $port < 1024 || $port > 65535
    || strlen(base64_decode($key, true)) !== 32 || is_file($root.'/public/hot')) {
    http_response_code(503);
    exit;
}

// The testing environment skips the component's real transport check.
$env = [
    'APP_ENV' => 'browser', 'APP_DEBUG' => 'false', 'APP_KEY' => 'base64:'.$key,
    'APP_URL' => 'http://127.0.0.1:18767', 'ASSET_URL' => '(null)',
    'APP_CONFIG_CACHE' => $dir.'/config.php', 'APP_ROUTES_CACHE' => $dir.'/routes.php',
    'VIEW_COMPILED_PATH' => $dir.'/framework/views',
    'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => $dir.'/case.sqlite', 'DB_URL' => '(null)',
    'CACHE_STORE' => 'file', 'SESSION_DRIVER' => 'file', 'SESSION_COOKIE' => 'browser-session',
    'SESSION_DOMAIN' => '(null)', 'SESSION_SECURE_COOKIE' => 'false',
    'FILESYSTEM_DISK' => 'local', 'LOG_CHANNEL' => 'null',
    'QUEUE_CONNECTION' => 'sync', 'BROADCAST_CONNECTION' => 'null',
    'MAIL_MAILER' => 'smtp', 'MAIL_URL' => '(null)', 'MAIL_HOST' => '127.0.0.1',
    'MAIL_PORT' => $port, 'MAIL_USERNAME' => '(null)', 'MAIL_PASSWORD' => '(null)',
    'MAIL_FROM_ADDRESS' => 'sender@example.test', 'INQUIRY_ADMIN_EMAIL' => 'inquiry@example.test',
    'ADMIN_EMAIL' => 'inquiry@example.test', 'INQUIRY_PRIVACY_URL' => '(null)',
    'GA4_ENABLED' => 'true', 'GA4_MEASUREMENT_ID' => 'G-TEST123456', 'GA4_DEBUG_MODE' => 'false',
];
foreach ($env as $name => $value) {
    $_SERVER[$name] = $_ENV[$name] = (string) $value;
}
define('LARAVEL_START', microtime(true));
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->useEnvironmentPath($dir);
$app->useStoragePath($dir);
$app->afterBootstrapping(LoadConfiguration::class, function () use ($port, $dir) {
    // Remove alternative network transports and inherited connection options.
    config([
        'mail.mailers' => ['smtp' => [
            'transport' => 'smtp', 'scheme' => 'smtp', 'host' => '127.0.0.1',
            'port' => $port, 'timeout' => 15, 'local_domain' => 'localhost',
        ]],
        'mail.from' => ['address' => 'sender@example.test', 'name' => 'Browser'],
        'database.connections' => ['sqlite' => [
            'driver' => 'sqlite', 'database' => $dir.'/case.sqlite', 'prefix' => '',
        ]],
        'cache.stores' => ['file' => [
            'driver' => 'file', 'path' => $dir.'/framework/cache/data', 'lock_path' => $dir.'/framework/cache/data',
        ]],
        'filesystems.disks' => array_intersect_key(config('filesystems.disks'), array_flip(['local', 'inquiry-temporary'])),
    ]);
});
$app->booted(function () use ($dir, $port) {
    Http::preventStrayRequests();
    if (! app()->environment('browser') || app()->runningUnitTests()
        || config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== $dir.'/case.sqlite'
        || config('session.driver') !== 'file' || realpath(config('session.files')) !== realpath($dir.'/framework/sessions')
        || config('cache.default') !== 'file' || realpath(config('filesystems.disks.inquiry-temporary.root')) !== realpath($dir.'/app/private/livewire')
        || config('livewire.temporary_file_upload.disk') !== 'inquiry-temporary'
        || config('mail.default') !== 'smtp' || config('mail.mailers.smtp.host') !== '127.0.0.1'
        || config('mail.mailers.smtp.port') !== $port || config('inquiry.recipient') !== 'inquiry@example.test'
        || config('analytics.enabled') !== true || config('analytics.measurement_id') !== 'G-TEST123456'
        || config('analytics.debug') !== false) {
        http_response_code(503);
        exit('Unsafe inquiry test configuration.');
    }
    if (filesize($dir.'/case.sqlite') === 0) {
        Illuminate\Support\Facades\DB::connection('sqlite')->getPdo()->exec('PRAGMA user_version = 1');
    }
});
$app->handleRequest(Request::capture());

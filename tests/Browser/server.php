<?php

// Router for the loopback-only PHP CLI server. Never boot the normal public entry point.
$port = (int) ($_SERVER['SERVER_PORT'] ?? 0);
$profiles = [
    18762 => [false, null],
    18763 => [true, 'G-TEST123456'],
    18764 => [true, null],
    18765 => [true, 'invalid'],
    18766 => [false, 'G-TEST123456'],
];
if (PHP_SAPI !== 'cli-server' || ! isset($profiles[$port]) || $_SERVER['HTTP_HOST'] !== '127.0.0.1:'.$port
    || ! in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
    http_response_code(403);
    exit;
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/__browser_ready') {
    exit('ready-'.getmypid());
}

[$enabled, $id] = $profiles[$port];
if ($port !== 18762 && ($_SERVER['HTTP_X_BROWSER_GUARD'] ?? '') !== 'mock-only') {
    http_response_code(403);
    exit;
}
$pages = ['/', '/kontakt', '/login', '/register', '/politika-privatnosti', '/politika-kolacica'];
if ($port === 18763) {
    $pages = array_merge($pages, ['/izrada-web-stranica', '/portfolio/single/browser-project',
        '/zatrazi-ponudu', '/livewire/livewire.min.js', '/team/irma-kajan']);
}
if (! in_array($path, $pages, true)) {
    if (preg_match('~^/(assets|images|build)/[a-zA-Z0-9_./-]+\.(css|js|woff2?|ttf|svg|png|jpe?g|webp|ico)$~iD', $path)
        && ! str_contains($path, '..') && is_file($_SERVER['DOCUMENT_ROOT'].$path)) {
        return false;
    }
    http_response_code(404);
    exit;
}

$root = dirname(__DIR__, 2);
if (is_file($root.'/public/hot') || ! is_file($root.'/public/build/manifest.json')) {
    http_response_code(503);
    exit('Stop Vite dev and run npm run build before browser tests.');
}

$isolated = [
    'APP_ENV' => 'testing',
    'APP_URL' => 'http://127.0.0.1:'.$port,
    'APP_DEBUG' => 'false',
    'APP_KEY' => 'base64:'.base64_encode(random_bytes(32)),
    'APP_CONFIG_CACHE' => __DIR__.'/unused/config.php',
    'APP_ROUTES_CACHE' => __DIR__.'/unused/routes.php',
    'ASSET_URL' => '(null)',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => ':memory:',
    'DB_URL' => '(null)',
    'MAIL_MAILER' => 'array',
    'MAIL_URL' => '(null)',
    'INQUIRY_ADMIN_EMAIL' => 'inquiry@example.test',
    'ADMIN_EMAIL' => 'admin@example.test',
    'SESSION_DRIVER' => 'array',
    'SESSION_COOKIE' => 'browser-session',
    'CACHE_STORE' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'BROADCAST_CONNECTION' => 'null',
    'LOG_CHANNEL' => 'null',
    'GA4_ENABLED' => $enabled ? 'true' : 'false',
    'GA4_MEASUREMENT_ID' => $id ?? '(null)',
    'GA4_DEBUG_MODE' => 'false',
];
foreach ($isolated as $name => $value) {
    $_SERVER[$name] = $_ENV[$name] = $value;
}

define('LARAVEL_START', microtime(true));
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->useEnvironmentPath(__DIR__.'/unused');
$app->booted(function () use ($enabled, $id, $path) {
    if (! app()->environment('testing') || config('database.default') !== 'sqlite'
        || config('database.connections.sqlite.database') !== ':memory:'
        || config('database.connections.sqlite.url') || config('analytics.enabled') !== $enabled
        || config('analytics.measurement_id') !== $id || config('analytics.debug') !== false
        || config('mail.default') !== 'array' || config('mail.mailers.array.transport') !== 'array') {
        http_response_code(503);
        exit('Unsafe browser test configuration.');
    }

    if ($path === '/portfolio/single/browser-project') {
        // Only the tables read by this route, on this request's checked SQLite connection.
        Illuminate\Support\Facades\DB::connection('sqlite')->getPdo()->exec(<<<'SQL'
            CREATE TABLE projects (id INTEGER PRIMARY KEY, slug TEXT, name TEXT, category_id INTEGER, description TEXT);
            CREATE TABLE categories (id INTEGER PRIMARY KEY, name TEXT);
            CREATE TABLE tags (id INTEGER PRIMARY KEY, name TEXT);
            CREATE TABLE project_tag (project_id INTEGER, tag_id INTEGER);
            CREATE TABLE project_images (project_id INTEGER, path TEXT);
            INSERT INTO categories VALUES (1, 'Browser category');
            INSERT INTO projects VALUES (1, 'browser-project', 'Synthetic project', 1, 'Test description');
            SQL);
    }
});
$app->handleRequest(Illuminate\Http\Request::capture());

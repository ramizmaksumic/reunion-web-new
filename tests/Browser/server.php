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
$pages = ['/', '/izrada-web-shopa', '/izrada-web-aplikacija', '/digitalni-marketing', '/seo-optimizacija', '/odrzavanje-web-stranica', '/vodjenje-drustvenih-mreza', '/kontakt', '/login', '/register', '/politika-privatnosti', '/politika-kolacica'];
if ($port === 18763) {
    $pages = array_merge($pages, ['/izrada-web-stranica', '/portfolio', '/novosti', '/novosti/browser-post', '/usluge',
        '/google-ads', '/pr-komunikacija', '/foto-video', '/branding', '/team-building', '/portfolio/single/browser-project',
        '/zatrazi-ponudu', '/livewire/livewire.min.js', '/team/irma-kajan', '/team/maher-al-osta', '/team/ramiz-maksumic', '/b4b', '/o-nama',
        '/forgot-password', '/reset-password/local', '/novosti/long-post', '/portfolio/single/long-project']);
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

    if ($path === '/') {
        Illuminate\Support\Facades\DB::connection('sqlite')->getPdo()->exec(<<<'SQL'
            CREATE TABLE projects (slug TEXT PRIMARY KEY, status TEXT);
            INSERT INTO projects VALUES ('via-car-rental', 'aktivan'), ('dzenad-dzino', 'aktivan'), ('hercegovinaliijek', 'aktivan');
            CREATE TABLE categories (id INTEGER PRIMARY KEY, name TEXT);
            INSERT INTO categories VALUES (1, 'Web dizajn'), (2, 'Marketing');
            CREATE TABLE posts (id INTEGER PRIMARY KEY, slug TEXT, title TEXT, image TEXT, category_id INTEGER, created_at TEXT);
            INSERT INTO posts VALUES
                (1, 'prvi', 'Prvi članak', NULL, 1, '2025-01-01'),
                (2, 'drugi', 'Drugi članak o planiranju sadržaja', NULL, 2, '2025-01-02'),
                (3, 'treci', 'Kako provjeriti čitljivost na manjim ekranima?', 'posts/missing.jpg', 1, '2025-01-03');
            SQL);
    }

    if (in_array($path, ['/novosti/long-post', '/novosti', '/novosti/browser-post'], true)) {
        Illuminate\Support\Facades\DB::connection('sqlite')->getPdo()->exec(<<<'SQL'
            CREATE TABLE tags (id INTEGER PRIMARY KEY, name TEXT);
            CREATE TABLE post_tag (post_id INTEGER, tag_id INTEGER);
            CREATE TABLE posts (id INTEGER PRIMARY KEY, slug TEXT, title TEXT, body TEXT, image TEXT, created_at TEXT);
            INSERT INTO posts VALUES (2, 'long-post', 'Digitalna transformacija i planiranje komunikacije za poslovne korisnike', '<p>https://example.test/abcdefghijklmnopqrstuvwxyzabcdefghijklmnopqrstuvwxyzabcdefghijklmnopqrstuvwxyz</p>', 'fixture.jpg', '2026-01-02');
            INSERT INTO posts VALUES (1, 'browser-post', 'Članak za provjeru', 'Čćžšđ', 'fixture.jpg', '2026-01-01');
            SQL);
    }

    if ($path === '/portfolio') {
        Illuminate\Support\Facades\DB::connection('sqlite')->getPdo()->exec(<<<'SQL'
            CREATE TABLE categories (id INTEGER PRIMARY KEY, name TEXT, slug TEXT);
            CREATE TABLE projects (id INTEGER PRIMARY KEY, slug TEXT, name TEXT, description TEXT, image TEXT);
            WITH RECURSIVE n(i) AS (SELECT 2 UNION ALL SELECT i+1 FROM n WHERE i<10)
            INSERT INTO projects SELECT i, 'long-project', 'Digitalna transformacija poslovanja ' || i, 'Opis projekta', 'fixture.jpg' FROM n;
            INSERT INTO projects VALUES (1, 'browser-project', 'Testni projekt', 'Čćžšđ', 'fixture.jpg');
            SQL);
    }

    if (in_array($path, ['/portfolio/single/browser-project', '/portfolio/single/long-project'], true)) {
        // Only the tables read by this route, on this request's checked SQLite connection.
        Illuminate\Support\Facades\DB::connection('sqlite')->getPdo()->exec(<<<'SQL'
            CREATE TABLE projects (id INTEGER PRIMARY KEY, slug TEXT, name TEXT, category_id INTEGER, description TEXT, image TEXT);
            CREATE TABLE categories (id INTEGER PRIMARY KEY, name TEXT);
            CREATE TABLE tags (id INTEGER PRIMARY KEY, name TEXT);
            CREATE TABLE project_tag (project_id INTEGER, tag_id INTEGER);
            CREATE TABLE project_images (project_id INTEGER, path TEXT);
            INSERT INTO categories VALUES (1, 'Browser category');
            INSERT INTO projects VALUES (1, 'browser-project', 'Synthetic project', 1, 'Test description', 'fixture.jpg');
            INSERT INTO projects VALUES (2, 'long-project', 'Digitalna transformacija i komunikacija za poslovne korisnike', 1, 'Opis projekta i plan razvoja digitalnih usluga', 'fixture.jpg');
            INSERT INTO project_images VALUES (2, 'fixture.jpg');
            SQL);
    }
});
$app->handleRequest(Illuminate\Http\Request::capture());

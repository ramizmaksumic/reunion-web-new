<?php

use App\Models\Category;
use App\Models\Project;

beforeEach(function () {
    $this->withoutVite();
    config(['analytics.measurement_id' => 'G-TEST123456']);
});

it('defaults to disabled', function () {
    expect(config('analytics.enabled'))->toBeFalse();
    $this->get('/kontakt')->assertOk()->assertDontSee('reunion-analytics');
});

it('fails closed for an unusable stream', function ($id) {
    config(['analytics.enabled' => true, 'analytics.measurement_id' => $id]);
    $this->get('/kontakt')->assertOk()->assertDontSee('reunion-analytics');
})->with([null, '', 'G-TEST12345', 'G-TEST123456&private', 'UA-123']);

it('exposes only approved public page metadata', function () {
    config(['analytics.enabled' => true]);
    foreach (['/izrada-web-stranica' => 'service_detail', '/izrada-web-shopa' => 'service_detail', '/seo-optimizacija' => 'service_detail', '/odrzavanje-web-stranica' => 'service_detail', '/vodjenje-drustvenih-mreza' => 'service_detail', '/zatrazi-ponudu' => 'inquiry',
        '/politika-kolacica' => 'legal', '/kontakt' => 'contact'] as $path => $type) {
        $this->get($path.'?secret=private')->assertOk()->assertSee(json_encode([
            'id' => 'G-TEST123456', 'debug' => false, 'type' => $type,
            'location' => 'https://reunionagencija.com'.$path,
        ], JSON_UNESCAPED_SLASHES));
    }
    foreach (['/login', '/register', '/dashboard', '/admin', '/team/irma-kajan',
        '/portfolio/single/missing', '/projects/1/documentation', '/missing'] as $path) {
        $this->get($path)->assertDontSee('reunion-analytics');
    }
});

it('uses a bound project slug', function () {
    config(['analytics.enabled' => true]);
    $category = Category::create(['name' => 'Web', 'slug' => 'web']);
    Project::create(['category_id' => $category->id, 'name' => 'Test', 'slug' => 'public-project',
        'description' => 'Test', 'link' => '']);
    $this->get('/portfolio/single/public-project?slug=fake')->assertOk()
        ->assertSee('"type":"project_detail","location":"https://reunionagencija.com/portfolio/single/public-project"');
});

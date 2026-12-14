<?php

use App\Models\Category;
use App\Models\Project;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();
});

it('renders the public consent banner, preferences and footer trigger', function () {
    $this->get(route('home'))->assertOk()
        ->assertSee('data-consent-banner hidden', false)
        ->assertSee('Vaša privatnost')
        ->assertSee('Odbij neobavezne')
        ->assertSee('Prilagodi postavke')
        ->assertSee('Sačuvaj postavke')
        ->assertSee('Postavke kolačića')
        ->assertDontSee('href="#">Privacy policy', false);
});

it('renders a local map placeholder and stores the embed URL in an inert template', function () {
    $html = $this->get(route('contact'))->assertOk()
        ->assertSeeText('Pronađite nas na mapi')
        ->assertSeeText('Učitaj Google Maps')
        ->assertSeeText('Otvori lokaciju u Google Maps')
        ->getContent();

    $document = new DOMDocument();
    $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    $xpath = new DOMXPath($document);

    expect($xpath->query('//iframe[@src]')->length)->toBe(0)
        ->and($xpath->query('//template/iframe[starts-with(@data-src, "https://www.google.com/maps/embed?")]')->length)->toBe(1)
        ->and($xpath->query('//link[contains(@href, "google.com")]')->length)->toBe(0);
});

it('keeps the inquiry component and draft recovery markup available alongside consent', function () {
    $this->get(route('project-inquiry'))->assertOk()
        ->assertSee('data-cookie-consent', false)
        ->assertSee('wire:snapshot', false)
        ->assertSee('restoreDraft', false)
        ->assertSee('reunion-inquiry:v1', false)
        ->assertSee('x-on:inquiry-sent.window', false);
});

it('omits consent UI on guest and protected pages', function () {
    foreach (['login', 'register'] as $route) {
        $this->get(route($route))->assertOk()->assertDontSee('data-cookie-consent', false);
    }

    $category = Category::create(['name' => 'Web', 'slug' => 'web']);
    $project = Project::create([
        'category_id' => $category->id,
        'name' => 'Testni projekt',
        'slug' => 'consent-test',
        'link' => '',
    ]);
    $this->actingAs(User::factory()->create(['role' => 'admin']));

    foreach ([route('admin'), route('admin.posts.create'), route('projects.documentation', $project)] as $url) {
        $this->get($url)->assertOk()
            ->assertDontSee('data-cookie-consent', false)
            ->assertDontSeeText('Postavke kolačića');
    }

    // These views exist even though this route table does not register them.
    \Illuminate\Support\Facades\Route::patch('/test-profile', fn () => abort(404))->name('profile.update');
    \Illuminate\Support\Facades\Route::delete('/test-profile', fn () => abort(404))->name('profile.destroy');
    app('router')->getRoutes()->refreshNameLookups();
    $this->view('dashboard')->assertDontSee('data-cookie-consent', false);
    $this->view('profile.edit', ['user' => auth()->user()])->assertDontSee('data-cookie-consent', false);
});

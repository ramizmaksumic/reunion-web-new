<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Project;

beforeEach(fn () => $this->withoutVite());

it('renders indexable public pages on the server', function ($path, $heading) {
    $this->get($path)->assertOk()
        ->assertSee('<h1', false)
        ->assertSeeText($heading)
        ->assertSee('<meta name="robots" content="index, follow">', false);
})->with([
    ['/', 'Reunion'], ['/o-nama', 'O nama'], ['/usluge', 'Usluge'],
    ['/portfolio', 'Portfolio'], ['/b4b', 'B4B'], ['/izrada-web-stranica', 'Izrada web stranica'],
    ['/izrada-web-aplikacija', 'Izrada web aplikacija'], ['/digitalni-marketing', 'Digitalni marketing'],
    ['/google-ads', 'Google & Meta ads'], ['/pr-komunikacija', 'PR & Eventi'], ['/branding', 'Branding & dizajn'],
    ['/team-building', 'Team building'], ['/novosti', 'Novosti'], ['/kontakt', 'Kontakt'],
    ['/foto-video', 'Foto & Video'], ['/zatrazi-ponudu', 'Zatražite ponudu za svoj projekt'],
    ['/team/ramiz-maksumic', 'Ramiz Maksumić'], ['/team/maher-al-osta', 'Maher Abu Ayman Al-Osta'],
    ['/team/irma-kajan', 'Irma Kajan'],
]);

it('renders stored article and project details and returns 404 for missing slugs', function () {
    $category = Category::create(['name' => 'Web', 'slug' => 'web']);
    Post::create(['category_id' => $category->id, 'title' => 'Testni članak', 'slug' => 'clanak', 'body' => 'Sadržaj testnog članka.']);
    Project::create([
        'category_id' => $category->id, 'name' => 'Testni projekt', 'slug' => 'projekt',
        'description' => 'Opis testnog projekta.', 'link' => '',
    ]);

    $this->get('/novosti/clanak')->assertOk()->assertSeeText('Sadržaj testnog članka.');
    $this->get('/portfolio/single/projekt')->assertOk()->assertSeeText('Opis testnog projekta.');
    $this->get('/novosti/nepostojeci')->assertNotFound();
    $this->get('/portfolio/single/nepostojeci')->assertNotFound();
    $this->get('/nepostojeca-stranica')->assertNotFound();
});

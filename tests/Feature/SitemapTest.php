<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Project;

it('serves only unique canonical public URLs as XML', function () {
    $this->withoutVite();

    $category = Category::create(['name' => 'Web', 'slug' => 'web']);
    Post::create(['category_id' => $category->id, 'title' => 'Objava', 'slug' => 'objava', 'body' => 'Tekst']);
    $project = Project::create([
        'category_id' => $category->id, 'name' => 'Projekt', 'slug' => 'projekt', 'status' => 'odrzavanje', 'link' => '',
    ]);
    Project::create(['category_id' => $category->id, 'name' => 'Aktivan', 'slug' => 'aktivan', 'link' => '']);
    Post::create(['category_id' => $category->id, 'title' => 'Poseban slug', 'slug' => 'a&b?c', 'body' => 'Tekst']);

    $this->get('/novosti/a%26b%3Fc')->assertOk()
        ->assertSee('<link rel="canonical" href="https://reunionagencija.com/novosti/a%26b%3Fc">', false);

    Post::create(['category_id' => $category->id, 'title' => 'Prazan slug', 'slug' => '', 'body' => 'Tekst']);

    $response = $this->get('http://www.reunionagencija.com/sitemap.xml?utm_source=test')
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml; charset=UTF-8');

    $document = simplexml_load_string($response->getContent());
    expect($document)->toBeInstanceOf(SimpleXMLElement::class)
        ->and($document->getName())->toBe('urlset')
        ->and($document->getDocNamespaces()[''])->toBe('http://www.sitemaps.org/schemas/sitemap/0.9');

    $urls = array_map('strval', $document->xpath('//*[local-name()="loc"]'));
    $paths = [
        '/politika-privatnosti', '/politika-kolacica',
        '/', '/o-nama', '/usluge', '/portfolio', '/b4b', '/izrada-web-stranica', '/izrada-web-shopa', '/seo-optimizacija', '/odrzavanje-web-stranica', '/vodjenje-drustvenih-mreza',
        '/izrada-web-aplikacija', '/digitalni-marketing', '/google-ads', '/pr-komunikacija',
        '/branding', '/team-building', '/novosti', '/kontakt', '/foto-video', '/zatrazi-ponudu',
        '/team/ramiz-maksumic', '/team/maher-al-osta', '/team/irma-kajan',
        '/novosti/objava', '/novosti/a%26b%3Fc', '/portfolio/single/projekt', '/portfolio/single/aktivan',
    ];

    expect($urls)->toHaveCount(29)->toEqualCanonicalizing(array_map(fn ($path) => 'https://reunionagencija.com' . $path, $paths))
        ->and($urls)->toBe(array_values(array_unique($urls)))
        ->and($urls)->not->toContain('https://reunionagencija.com/projects/' . $project->id . '/documentation')
        ->and($document->xpath('//*[local-name()="lastmod"]'))->toBe([])
        ->and(file_exists(public_path('sitemap.xml')))->toBeFalse();

});

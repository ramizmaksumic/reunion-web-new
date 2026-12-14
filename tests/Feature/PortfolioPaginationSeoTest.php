<?php

use App\Livewire\Portfolio;
use App\Models\Category;
use App\Models\Project;
use Livewire\Livewire;

beforeEach(function () {
    $this->withoutVite();
    $web = Category::create(['name' => 'Web', 'slug' => 'web']);
    $design = Category::create(['name' => 'Dizajn', 'slug' => 'dizajn']);

    foreach (range(1, 11) as $number) {
        Project::create([
            'category_id' => $number === 11 ? $design->id : $web->id,
            'name' => sprintf('SEO projekt %02d', $number),
            'slug' => 'seo-projekt-' . $number,
            'sort_order' => 20 - $number,
            'link' => '',
        ]);
    }
});

it('renders the correct canonical, Open Graph URL, and portfolio slice', function ($query, $canonicalQuery, $secondPage) {
    $canonical = 'https://reunionagencija.com/portfolio' . $canonicalQuery;
    $response = $this->get('/portfolio' . $query)->assertOk()
        ->assertSee('<link rel="canonical" href="' . $canonical . '">', false)
        ->assertSee('<meta property="og:url" content="' . $canonical . '">', false);

    $response->assertSeeText($secondPage ? 'SEO projekt 10' : 'SEO projekt 01')
        ->assertDontSeeText($secondPage ? 'SEO projekt 01' : 'SEO projekt 10');
})->with([
    ['', '', false],
    ['?page=1', '', false],
    ['?page=2', '?page=2', true],
    ['?page=2&utm_source=test', '?page=2', true],
]);

it('renders crawlable anchors in both directions', function () {
    foreach (['/portfolio' => '/portfolio?page=2', '/portfolio?page=2&utm_source=test' => '/portfolio'] as $from => $to) {
        $html = $this->get($from)->assertOk()->getContent();
        $dom = new DOMDocument();
        $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
        $xpath = new DOMXPath($dom);

        expect($xpath->query("//nav[@role='navigation']//a[@href='$to']")->length)->toBeGreaterThan(0);
    }
});

it('returns 404 for missing and invalid pages', function ($query) {
    $this->get('/portfolio?' . $query)->assertNotFound();
})->with(['page=3', 'page=0', 'page=-1', 'page=2.0', 'page=abc', 'page[]=2', 'page=', 'page=02', 'page=' . PHP_INT_MAX, 'page=999999999999999999999']);

it('preserves Livewire page changes and resets the page when filtering', function () {
    Livewire::test(Portfolio::class)
        ->call('nextPage')
        ->assertSet('paginators.page', 2)
        ->assertSee('SEO projekt 10')
        ->call('setCategory', 'dizajn')
        ->assertSet('paginators.page', 1)
        ->assertSee('SEO projekt 11')
        ->assertDontSee('SEO projekt 10');
});

it('allows the first page of an empty portfolio', function () {
    Project::query()->delete();

    $this->get('/portfolio')->assertOk();
    $this->get('/portfolio?page=2')->assertNotFound();
});

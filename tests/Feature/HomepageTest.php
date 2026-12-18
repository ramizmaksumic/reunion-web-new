<?php

use App\Models\Category;
use App\Models\Post;
use App\Models\Project;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->withoutVite();
    $this->category = Category::create(['name' => 'Digitalna kultura', 'slug' => 'kultura']);
});

it('renders the complete home document with anchor targets and real service URLs', function () {
    $page = $this->get('/')->assertOk()
        ->assertSeeInOrder(['<header', '<h1', 'id="usluge"', 'id="projekti"', 'id="reunion-digital-standard"',
            '04 / O NAMA', '05 / NOVOSTI I ZNANJE', '06 / ZAPOČNIMO SARADNJU', '<footer'], false)
        ->assertSee('href="#projekti"', false)->assertSee('href="#usluge"', false)
        ->assertDontSee('#uvod')->assertDontSee('href=""', false)
        ->assertSeeText('Prikaz aplikacije Reunion Audit s demonstracijskim podacima.')
        ->assertSee(route('social-media').'#reunion-digital-standard')
        ->assertSee(route('post'))->assertSee(route('portfolio'))
        ->assertDontSee('post-grid')->assertSeeText('© '.now()->year);
    $html = $page->getContent();
    expect(substr_count($html, '<h1'))->toBe(1)
        ->and(substr_count($html, 'data-quote="content"'))->toBe(2);
    $services = str($html)->after('id="usluge"')->before('</section>')->toString();
    expect(substr_count($services, '<a '))->toBe(13);
    foreach (['web-design', 'web-shop', 'web-dev', 'website-maintenance', 'social-media', 'seo-optimization',
        'google-ads', 'social-media-management', 'branding', 'pr-komunikacija', 'foto-video', 'team-building', 'services'] as $name) {
        expect($services)->toContain('href="'.route($name).'"');
    }
    $this->get(route('social-media'))->assertOk()->assertSee('id="reunion-digital-standard"', false);
});

it('keeps four ordered visuals but links only active portfolio records', function () {
    foreach (['via-car-rental', 'hercegovinaliijek', 'dzenad-dzino', 'ks-parfemi'] as $slug) {
        Project::create(['slug' => $slug, 'name' => $slug, 'category_id' => $this->category->id,
            'link' => '', 'status' => 'aktivan']);
    }
    $page = $this->get('/')->assertOk()
        ->assertSeeInOrder(['hercegovinalijek-400.webp', 'Hercegovinalijek', 'dzenad-dzino-400.webp', 'Dženad Džino',
            'ks-parfemi-400.webp', 'KS Parfemi', 'via-car-rental-400.webp', 'Via Car Rental'])
        ->assertDontSee(route('single-portfolio', 'ks-parfemi'));
    foreach (['hercegovinaliijek', 'dzenad-dzino', 'via-car-rental'] as $slug) {
        $page->assertSee(route('single-portfolio', $slug));
    }
    Project::whereSlug('dzenad-dzino')->update(['status' => 'neaktivan']);
    Project::whereSlug('via-car-rental')->delete();
    $html = $this->get('/')->assertOk()->assertSeeText('Dženad Džino')->assertSeeText('Via Car Rental')->getContent();
    $grid = str($html)->after('class="project-grid"')->before('Pogledaj sve projekte')->beforeLast('<a')->toString();
    expect(substr_count($grid, '<article>'))->toBe(4)
        ->and(substr_count($grid, '<a '))->toBe(1)
        ->and(substr_count($grid, '↗'))->toBe(1)
        ->and($grid)->toContain('hercegovinaliijek');
});

it('limits public posts deterministically and stays within three selects', function () {
    Storage::fake('public')->put('posts/local.jpg', 'fixture');
    $this->freezeTime();
    foreach (range(1, 5) as $i) {
        $post = Post::create(['title' => "Vijest $i", 'slug' => "vijest-$i", 'body' => 'Unused body',
            'category_id' => $this->category->id, 'image' => $i === 4 ? 'posts/local.jpg' : 'posts/missing.jpg']);
        if ($i === 5) {
            $post->created_at = now()->addDay();
            $post->save();
        }
    }
    DB::enableQueryLog();
    $page = $this->get('/')->assertOk();
    $selects = collect(DB::getQueryLog())->filter(fn ($q) => str_starts_with(strtolower($q['query']), 'select'));
    DB::disableQueryLog();
    expect($selects)->toHaveCount(3);
    foreach ($selects as $query) {
        expect($query['query'])->not->toContain('body', 'baner', 'tags', 'select *');
    }
    $page->assertSeeInOrder(['Vijest 4', 'Vijest 3', 'Vijest 2'])
        ->assertDontSeeText('Vijest 1')->assertDontSeeText('Vijest 5')
        ->assertSeeText('Digitalna kultura')->assertSee(asset('storage/posts/local.jpg'))
        ->assertDontSee('missing.jpg')->assertSee(route('single-post', 'vijest-4'));
    DB::flushQueryLog();
    DB::enableQueryLog();
    $this->get('/usluge')->assertOk();
    expect(DB::getQueryLog())->toBeEmpty();
    DB::disableQueryLog();
});

it('renders only available cards even without a related category', function ($count) {
    // The normal schema requires a category. Simulate an orphan in isolated SQLite.
    DB::connection()->getPdo()->exec('PRAGMA defer_foreign_keys = ON');
    foreach (range(1, $count) as $i) {
        Post::create(['title' => "Članak $i", 'slug' => "clanak-$i", 'category_id' => 99999, 'body' => 'Test']);
    }
    $html = $this->get('/')->assertOk()->assertSeeText('Članak 1')->assertDontSeeText('Digitalna kultura')->getContent();
    expect(substr_count($html, 'class="post-cover"'))->toBe($count);
})->with([1, 2]);

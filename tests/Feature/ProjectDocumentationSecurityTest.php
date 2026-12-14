<?php

use App\Models\Category;
use App\Models\Project;
use App\Models\User;

beforeEach(function () {
    $this->withoutVite();

    $category = Category::create(['name' => 'Web', 'slug' => 'web']);
    $this->project = Project::create([
        'category_id' => $category->id,
        'name' => 'Testni projekt',
        'slug' => 'testni-projekt',
        'link' => '',
    ]);
    $this->project->structureNodes()->create([
        'type' => 'file',
        'name' => 'Testni dokument',
        'description' => 'Sintetički opis dokumentacije',
        'is_public' => true,
    ]);
    $this->documentationUrl = route('projects.documentation', $this->project);
});

it('redirects guests to login and returns administrators to the intended page', function () {
    $admin = User::factory()->create(['role' => 'admin']);

    $this->get($this->documentationUrl)->assertRedirect(route('login'))
        ->assertSessionHas('url.intended', $this->documentationUrl)
        ->assertDontSee('Testni dokument');
    $this->get(route('login'))->assertOk();
    $this->post(route('login'), ['email' => $admin->email, 'password' => 'password'])
        ->assertRedirect($this->documentationUrl);
    $this->assertAuthenticatedAs($admin);
    $this->get($this->documentationUrl)->assertOk()->assertSeeText('Testni dokument');
});

it('denies ordinary users even when a documentation node is marked public', function () {
    $this->actingAs(User::factory()->create())
        ->get($this->documentationUrl)->assertForbidden()->assertDontSee('Testni dokument');
});

it('serves documentation to administrators with private caching and robots directives', function () {
    $response = $this->actingAs(User::factory()->create(['role' => 'admin']))
        ->get($this->documentationUrl)->assertOk()
        ->assertSeeText('Testni dokument')
        ->assertSee('<meta name="robots" content="noindex, nofollow">', false);

    $headers = $response->baseResponse->headers;
    expect($headers->hasCacheControlDirective('private'))->toBeTrue()
        ->and($headers->hasCacheControlDirective('no-store'))->toBeTrue();
});

it('rechecks the admin role when Livewire updates a component from the admin page', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $html = $this->actingAs($admin)->get(route('admin'))->assertOk()->getContent();
    $document = new DOMDocument();
    $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    $snapshot = (new DOMXPath($document))->evaluate('string((//*[@*[name()="wire:snapshot"]])[1]/@*[name()="wire:snapshot"])');

    expect(json_decode($snapshot, true, flags: JSON_THROW_ON_ERROR)['memo']['path'])->toBe('admin');

    $admin->forceFill(['role' => 'user'])->save();
    $this->actingAs($admin->fresh())->postJson(route('livewire.update'), [
        'components' => [[
            'snapshot' => $snapshot,
            'updates' => [],
            'calls' => [['path' => '', 'method' => 'setSection', 'params' => ['documentation']]],
        ]],
    ], ['X-Livewire' => 'true'])->assertForbidden();
});

it('excludes documentation from sitemap while keeping public portfolio routes accessible', function () {
    $xml = $this->get(route('sitemap'))->assertOk()->getContent();
    $document = simplexml_load_string($xml);
    $urls = array_map('strval', $document->xpath('//*[local-name()="loc"]'));

    expect($urls)->not->toContain('https://reunionagencija.com' . parse_url($this->documentationUrl, PHP_URL_PATH))
        ->toContain('https://reunionagencija.com/portfolio/single/testni-projekt');

    $this->get(route('portfolio'))->assertOk()->assertSeeText('Testni projekt');
    $this->get(route('single-portfolio', ['project' => $this->project->slug]))
        ->assertOk()->assertDontSee('Testni dokument');
});

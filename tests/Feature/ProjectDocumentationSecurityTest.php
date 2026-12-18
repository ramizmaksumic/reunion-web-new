<?php

use App\Livewire\Admin\Documentation\Index;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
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

it('restricts a private download to admins of the matching project context', function () {
    expect(config('filesystems.disks.documentation.serve'))->toBeFalse()
        ->and(config('filesystems.disks.documentation.root'))->toBe(storage_path('app/documentation'));
    Storage::fake('documentation');
    $node = $this->project->structureNodes()->firstOrFail();
    $path = $this->project->id.'/'.str_repeat('a', 40).'.txt';
    $node->forceFill(['file_path' => $path])->save();
    Storage::disk('documentation')->put($path, 'test-only-content');
    $url = route('projects.documentation.download', [$this->project, $node]);

    $this->get($url)->assertRedirect(route('login'));
    $this->get('/storage/documentation/'.$path)->assertForbidden()->assertDontSee('test-only-content');
    $this->actingAs(User::factory()->create())->get($url)->assertForbidden();
    $this->actingAs(User::factory()->create(['role' => 'admin']));
    $this->get($this->documentationUrl)->assertSee($url)->assertDontSee($path);
    $response = $this->get($url)->assertOk()->assertDownload(basename($path))
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
        ->assertHeader('Content-Type', 'application/octet-stream');
    expect($response->streamedContent())->toBe('test-only-content')
        ->and($response->headers->hasCacheControlDirective('no-store'))->toBeTrue();
    $other = $this->project->replicate();
    $other->slug = 'different-project';
    $other->save();
    $this->get(route('projects.documentation.download', [$other, $node]))->assertNotFound();
    Storage::disk('documentation')->delete($path);
    $this->get($url)->assertNotFound();
    $node->forceFill(['file_path' => 'documentation/legacy.txt'])->save();
    Storage::disk('documentation')->put('documentation/legacy.txt', 'untrusted');
    $this->get($url)->assertNotFound();
});

it('keeps, replaces and removes private uploads including nested attachments', function () {
    Storage::fake('public');
    Storage::fake('documentation');
    Storage::fake('inquiry-temporary');
    $this->actingAs(User::factory()->create(['role' => 'admin']));
    $folder = $this->project->structureNodes()->create(['type' => 'folder', 'name' => 'Files']);
    $editor = Livewire::test(Index::class)->call('selectProject', $this->project->id)
        ->call('create', $folder->id)->set('type', 'file')->set('name', 'Attachment')
        ->set('file', UploadedFile::fake()->createWithContent('test.txt', 'first'))
        ->call('save')->assertHasNoErrors();
    $node = $folder->children()->firstOrFail();
    $old = $node->attachmentPath();
    expect($old)->not->toBeNull()->and(Storage::disk('public')->allFiles())->toBe([]);
    Storage::disk('documentation')->assertExists($old);
    $editor->call('edit', $node->id)->set('name', 'Updated')->call('save')->assertHasNoErrors();
    expect($node->refresh()->file_path)->toBe($old);
    $editor->call('edit', $node->id)->set('file', UploadedFile::fake()->createWithContent('new.txt', 'second'))
        ->call('save')->assertHasNoErrors();
    $new = $node->refresh()->attachmentPath();
    Storage::disk('documentation')->assertMissing($old)->assertExists($new);
    $editor->call('delete', $folder->id);
    Storage::disk('documentation')->assertMissing($new);
    $this->assertDatabaseMissing('project_structure_nodes', ['id' => $node->id]);
});

it('cleans the project attachment directory after project deletion', function () {
    Storage::fake('documentation');
    Storage::fake('public');
    $path = $this->project->id.'/'.str_repeat('b', 40).'.pdf';
    Storage::disk('documentation')->put($path, 'synthetic');
    $this->project->delete();
    Storage::disk('documentation')->assertMissing($path);
});

<?php

use App\Models\User;

beforeEach(fn () => $this->withoutVite());

it('allows auth crawling and advertises the absolute sitemap URL', function () {
    $robots = file_get_contents(public_path('robots.txt'));

    expect($robots)->toMatch('/^Sitemap: https:\/\/reunionagencija\.com\/sitemap\.xml\r?$/m')
        ->toMatch('/^Allow: \/\r?$/m')
        ->not->toMatch('/^Disallow:/mi');
});

it('marks public auth forms noindex', function ($path) {
    $this->get($path)->assertOk()->assertSee('<meta name="robots" content="noindex, follow">', false);
})->with(['/login', '/register', '/forgot-password', '/reset-password/example-token']);

it('marks authenticated verification and password confirmation prompts noindex', function () {
    $this->actingAs(User::factory()->unverified()->create());

    foreach (['/verify-email', '/confirm-password'] as $path) {
        $this->get($path)->assertOk()->assertSee('<meta name="robots" content="noindex, follow">', false);
    }
});

it('keeps admin access role protected', function () {
    $this->get('/admin')->assertRedirect(route('login'));

    $user = User::factory()->create();
    $this->actingAs($user)->get('/admin')->assertForbidden();

    $user->forceFill(['role' => 'admin'])->save();
    $this->actingAs($user)->get('/admin')->assertOk();
});

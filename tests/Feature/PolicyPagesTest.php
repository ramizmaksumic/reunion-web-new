<?php

beforeEach(function () {
    $this->withoutVite();
});

it('serves indexable policies to guests without setting consent', function ($path, $title, $description, $sections) {
    $canonical = 'https://reunionagencija.com'.$path;
    $html = $this->get($path.'?utm_source=test')->assertOk()
        ->assertCookieMissing('reunion_consent')
        ->assertSee("<title>$title | Reunion</title>", false)
        ->assertSee('name="description" content="'.$description.'"', false)
        ->assertSee('name="robots" content="index, follow"', false)
        ->assertSee('rel="canonical" href="'.$canonical.'"', false)
        ->assertSee('property="og:url" content="'.$canonical.'"', false)
        ->assertSee('property="og:title" content="'.$title.' | Reunion"', false)
        ->assertSee('property="og:description" content="'.$description.'"', false)
        ->getContent();

    $document = new DOMDocument();
    $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    $xpath = new DOMXPath($document);
    expect($xpath->query('//h1')->length)->toBe(1)
        ->and($xpath->query('//h1')->item(0)->textContent)->toBe($title)
        ->and($xpath->query('//article/h2')->length)->toBe($sections)
        ->and($xpath->query('//footer//button[@data-consent-open]')->length)->toBe(1);

    foreach (['//footer', '//section[@data-consent-banner]', '//dialog[@id="cookie-consent-settings"]'] as $area) {
        foreach (['privacy-policy', 'cookie-policy'] as $route) {
            expect($xpath->query($area.'//a[@href="'.route($route).'"]')->length)->toBe(1);
        }
    }
})->with([
    ['/politika-privatnosti', 'Politika privatnosti', 'Saznajte kako Reunion d.o.o. prikuplja, koristi i štiti lične podatke posjetilaca web stranice.', 18],
    ['/politika-kolacica', 'Politika kolačića', 'Informacije o kolačićima, njihovoj svrsi i upravljanju postavkama privatnosti na Reunion web stranici.', 8],
]);

it('links the privacy notice before submission and respects inquiry overrides', function () {
    config(['inquiry.privacy_url' => null]);
    $link = 'href="'.route('privacy-policy').'"';
    foreach (['contact', 'project-inquiry'] as $route) {
        $main = str($this->get(route($route))->assertOk()->getContent())->between('<main', '</main>');
        expect((string) $main)->toContain($link, 'target="_blank" rel="noopener">Politici privatnosti');
    }

    $this->view('components.form')->assertSeeInOrder([$link, 'type="submit"'], false)
        ->assertSeeText('Molimo vas da ne dostavljate');

    config(['inquiry.privacy_url' => 'https://example.com/custom']);
    $this->get(route('project-inquiry'))->assertOk()
        ->assertSeeInOrder(['<form', 'href="https://example.com/custom"', 'type="submit"'], false);
});

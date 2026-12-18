<?php

it('serves the complete SEO service with accessible examples and a generic inquiry link', function () {
    $this->withoutVite();
    config(['analytics.enabled' => false]);
    $path = '/seo-optimizacija';
    expect(route('seo-optimization', [], false))->toBe($path);
    $this->get('/usluge')->assertOk()->assertSee('href="'.route('seo-optimization').'"', false);
    $this->call('HEAD', $path)->assertOk();
    $html = $this->get($path.'?service=seo&utm_source=test')->assertOk()->assertViewIs('seo-optimization')
        ->assertSee('data-consent-banner hidden', false)->assertDontSee('reunion-analytics')
        ->assertSee('content="index, follow"', false)->assertSeeText('Reunion Audit')
        ->assertSeeText('demonstracijske podatke')->assertDontSeeText('Odabrani SEO projekti')
        ->assertDontSeeText('Hotel Swiss Plus')->getContent();

    $dom = new DOMDocument();
    $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    $xpath = new DOMXPath($dom);
    $title = 'SEO optimizacija u BiH | SEO agencija Reunion';
    $description = 'SEO audit, tehnička i on-page SEO optimizacija web stranica i web shopova. Jednokratna ili mjesečna saradnja prema potrebama vašeg poslovanja.';
    foreach ([
        '//title' => $title,
        '//meta[@name="description"]/@content' => $description,
        '//meta[@property="og:title"]/@content' => $title,
        '//meta[@property="og:description"]/@content' => $description,
        '//meta[@property="og:image"]/@content' => asset('images/services/seo-og.jpg'),
        '//h1' => 'SEO optimizacija',
        '//main//a[@data-quote="content"]/@href' => route('project-inquiry'),
    ] as $selector => $value) {
        expect($xpath->query($selector)->length)->toBe(1)
            ->and($xpath->evaluate("normalize-space($selector)"))->toBe($value);
    }
    expect($xpath->query('//main//article')->length)->toBe(3)
        ->and($xpath->query('//main//ol/li')->length)->toBe(4)
        ->and($xpath->query('//main//details[not(@open) and summary and p[normalize-space()]]')->length)->toBe(8)
        ->and(array_slice(getimagesize(public_path('images/services/seo-og.jpg')), 0, 2))->toBe([1200, 630]);

    foreach (['seo-intro' => 'Google Search Console', 'seo-rds' => 'Reunion Audit'] as $name => $alt) {
        $file = "images/services/$name.webp";
        $image = $xpath->query('//main//figure/img[@src="'.asset($file).'"]')->item(0);
        [$width, $height] = getimagesize(public_path($file));
        expect($image->getAttribute('alt'))->toContain($alt)
            ->and($image->getAttribute('width'))->toBe((string) $width)
            ->and($image->getAttribute('height'))->toBe((string) $height)
            ->and($image->getAttribute('loading'))->toBe($name === 'seo-rds' ? 'lazy' : '');
    }
});

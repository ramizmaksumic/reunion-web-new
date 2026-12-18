<?php

it('links the digital marketing service and renders its accessible content independently of GA4', function () {
    $this->withoutVite();
    config(['analytics.enabled' => false]);
    expect(route('social-media', [], false))->toBe('/digitalni-marketing');
    $this->get('/usluge')->assertOk()->assertSee('href="'.route('social-media').'"', false);
    $html = $this->get('/digitalni-marketing?service=seo')->assertOk()->assertViewIs('social-media')
        ->assertSee('data-consent-banner hidden', false)->assertDontSee('reunion-analytics')
        ->assertSee('content="index, follow"', false)
        ->assertSeeText('Individualna ponuda')->assertSeeText('Reunion Digital Standard')
        ->assertSeeText('Prikaz aplikacije Reunion Audit s demonstracijskim podacima testne kompanije.')
        ->assertSeeText('Ne garantuje marketinške rezultate.')->getContent();

    $canonical = 'https://reunionagencija.com/digitalni-marketing';
    $this->head('/digitalni-marketing')->assertOk();
    foreach (['', '?utm_source=test&service_slug=bad'] as $query) {
        $this->get('/digitalni-marketing'.$query)->assertOk()
            ->assertSee('<link rel="canonical" href="'.$canonical.'">', false)
            ->assertSee('<meta property="og:url" content="'.$canonical.'">', false)
            ->assertSee('<meta property="og:type" content="website">', false);
    }

    $dom = new DOMDocument();
    $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    $xpath = new DOMXPath($dom);
    $title = 'Digitalni marketing u BiH | Reunion agencija';
    $description = 'Digitalna strategija, SEO optimizacija, Google i Meta Ads i vođenje društvenih mreža. Digitalni marketing prilagođen vašem poslovanju.';
    expect($xpath->evaluate('string(//title)'))->toBe($title)
        ->and($xpath->evaluate('string(//meta[@name="description"]/@content)'))->toBe($description)
        ->and($xpath->evaluate('string(//meta[@property="og:title"]/@content)'))->toBe($title)
        ->and($xpath->evaluate('string(//meta[@property="og:description"]/@content)'))->toBe($description)
        ->and($xpath->evaluate('string(//meta[@property="og:image"]/@content)'))->toBe(asset('images/services/digital-marketing-og.jpg'))
        ->and($xpath->query('//h1')->length)->toBe(1)
        ->and($xpath->evaluate('normalize-space(//main//h1)'))->toBe('Digitalni marketing')
        ->and($xpath->query('//main//details/summary')->length)->toBe(8)
        ->and($xpath->query('//main//ol/li')->length)->toBe(4)
        ->and($xpath->query('//main//details[@open]')->length)->toBe(0)
        ->and($xpath->query('//main//details[p[normalize-space()]]')->length)->toBe(8)
        ->and($xpath->query('//main//img')->length)->toBe(3);

    foreach (['seo-optimization', 'google-ads', 'social-media-management', 'web-design', 'web-shop', 'web-dev', 'website-maintenance', 'project-inquiry'] as $route) {
        expect($xpath->query('//main//a[@href="'.route($route).'"]')->length)->toBe(1);
    }
    expect(array_slice(getimagesize(public_path('images/services/digital-marketing-og.jpg')), 0, 3))
        ->toBe([1200, 630, IMAGETYPE_JPEG]);

    foreach (['digital-marketing-intro', 'digital-marketing-rds'] as $index => $name) {
        $path = "images/services/$name.webp";
        $image = $xpath->query('//main//img')->item($index);
        [$width, $height, $type] = getimagesize(public_path($path));
        expect($type)->toBe(IMAGETYPE_WEBP)
            ->and($image->getAttribute('src'))->toBe(asset($path))
            ->and(trim($image->getAttribute('alt')))->not->toBe('')
            ->and($image->getAttribute('width'))->toBe((string) $width)
            ->and($image->getAttribute('height'))->toBe((string) $height)
            ->and($image->getAttribute('loading'))->toBe($index ? 'lazy' : 'eager');
    }

    $level = 0;
    foreach ($xpath->query('//main//*[self::h1 or self::h2 or self::h3 or self::h4 or self::h5 or self::h6]') as $heading) {
        $next = (int) substr($heading->tagName, 1);
        expect($next)->toBeLessThanOrEqual($level + 1);
        $level = $next;
    }
    foreach ($xpath->query('//main//img') as $image) {
        expect($image->hasAttribute('alt'))->toBeTrue()
            ->and(public_path(ltrim(parse_url($image->getAttribute('src'), PHP_URL_PATH), '/')))->toBeFile();
    }
});

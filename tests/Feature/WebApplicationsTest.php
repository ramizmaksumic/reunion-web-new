<?php

it('links the applications service and renders its accessible content independently of GA4', function () {
    $this->withoutVite();
    config(['analytics.enabled' => false]);
    expect(route('web-dev', [], false))->toBe('/izrada-web-aplikacija');
    $this->get('/usluge')->assertOk()->assertSee('href="'.route('web-dev').'"', false);
    $html = $this->get('/izrada-web-aplikacija?service=seo')->assertOk()->assertViewIs('web-dev')
        ->assertSee('data-consent-banner hidden', false)->assertDontSee('reunion-analytics')
        ->assertSee('content="index, follow"', false)
        ->assertSeeText('Individualna ponuda')->assertDontSeeText('90 dana')->assertDontSeeText('25+')
        ->assertSeeText('Klijentski projekt')->assertSeeText('Interni razvojni projekt')
        ->assertSeeText('Vlastita aplikacija Reuniona')->assertSeeText('demonstracijskim podacima')->getContent();

    $canonical = 'https://reunionagencija.com/izrada-web-aplikacija';
    $this->head('/izrada-web-aplikacija')->assertOk();
    foreach (['', '?utm_source=test&service_slug=bad'] as $query) {
        $this->get('/izrada-web-aplikacija'.$query)->assertOk()
            ->assertSee('<link rel="canonical" href="'.$canonical.'">', false)
            ->assertSee('<meta property="og:url" content="'.$canonical.'">', false)
            ->assertSee('<meta property="og:type" content="website">', false);
    }

    $dom = new DOMDocument();
    $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    $xpath = new DOMXPath($dom);
    $title = 'Izrada web aplikacija u BiH | Custom razvoj | Reunion';
    $description = 'Razvijamo prilagođene web aplikacije, rezervacijske sisteme i poslovne platforme za digitalizaciju i automatizaciju poslovanja u BiH.';
    expect($xpath->evaluate('string(//title)'))->toBe($title)
        ->and($xpath->evaluate('string(//meta[@name="description"]/@content)'))->toBe($description)
        ->and($xpath->evaluate('string(//meta[@property="og:title"]/@content)'))->toBe($title)
        ->and($xpath->evaluate('string(//meta[@property="og:description"]/@content)'))->toBe($description)
        ->and($xpath->evaluate('string(//meta[@property="og:image"]/@content)'))->toBe(asset('images/services/web-applications-og.jpg'))
        ->and($xpath->query('//h1')->length)->toBe(1)
        ->and($xpath->evaluate('normalize-space(//main//h1)'))->toBe('Izrada web aplikacija')
        ->and($xpath->query('//main//details/summary')->length)->toBe(8)
        ->and($xpath->query('//main//ol/li')->length)->toBe(6)
        ->and($xpath->query('//main//details[@open]')->length)->toBe(0)
        ->and($xpath->query('//main//details[p[normalize-space()]]')->length)->toBe(8)
        ->and($xpath->query('//main//img')->length)->toBe(5);

    foreach (['web-design', 'web-shop', 'website-maintenance', 'project-inquiry'] as $route) {
        expect($xpath->query('//main//a[@href="'.route($route).'"]')->length)->toBe(1);
    }
    expect(array_slice(getimagesize(public_path('images/services/web-applications-og.jpg')), 0, 3))
        ->toBe([1200, 630, IMAGETYPE_JPEG]);

    foreach (['web-applications-intro', 'nova-prica-app', 'booking-bih-app', 'reunion-audit-app'] as $index => $name) {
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

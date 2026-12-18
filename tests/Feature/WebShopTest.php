<?php

it('links the shop service and renders its accessible content independently of GA4', function () {
    $this->withoutVite();
    config(['analytics.enabled' => false]);
    expect(route('web-shop', [], false))->toBe('/izrada-web-shopa');
    $this->get('/usluge')->assertOk()->assertSee('href="'.route('web-shop').'"', false);
    $html = $this->get('/izrada-web-shopa?service=seo')->assertOk()->assertViewIs('web-shop')
        ->assertSee('data-consent-banner hidden', false)->assertDontSee('reunion-analytics')
        ->assertSee('content="index, follow"', false)->assertSeeText('2.500 KM')
        ->assertSeeText('Via Car Rental')->getContent();

    $dom = new DOMDocument();
    $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    $xpath = new DOMXPath($dom);
    $title = 'Izrada web shopa u BiH | WooCommerce i Laravel | Reunion';
    $description = 'Izrada web shopa s custom dizajnom u BiH. WooCommerce web shopovi od 2.500 KM, a prilagođeni Laravel e-commerce sistemi prema individualnoj procjeni.';
    expect($xpath->evaluate('string(//title)'))->toBe($title)
        ->and($xpath->evaluate('string(//meta[@name="description"]/@content)'))->toBe($description)
        ->and($xpath->evaluate('string(//meta[@property="og:title"]/@content)'))->toBe($title)
        ->and($xpath->evaluate('string(//meta[@property="og:description"]/@content)'))->toBe($description)
        ->and($xpath->evaluate('string(//meta[@property="og:image"]/@content)'))->toBe(asset('images/services/web-shop-og.jpg'))
        ->and($xpath->query('//h1')->length)->toBe(1)
        ->and($xpath->evaluate('normalize-space(//main//h1)'))->toBe('Izrada web shopa')
        ->and($xpath->query('//main//details/summary')->length)->toBe(7)
        ->and($xpath->query('//main//ol/li')->length)->toBe(5)
        ->and($xpath->query('//main//details[@open]')->length)->toBe(0)
        ->and($xpath->query('//main//details[p[normalize-space()]]')->length)->toBe(7)
        ->and($xpath->query('//main//img')->length)->toBe(5);

    $cards = '//main//section[.//h2[contains(., "Odabrani e-commerce")]]//article';
    expect($xpath->query($cards)->length)->toBe(2)
        ->and($xpath->evaluate("normalize-space(($cards)[1]/h3)"))->toBe('KS Parfemi')
        ->and($xpath->evaluate("normalize-space(($cards)[2]/h3)"))->toBe('Via Car Rental')
        ->and($xpath->query($cards.'//a')->length)->toBe(1)
        ->and($xpath->evaluate("string(($cards)[2]//a/@href)"))->toBe(url('/portfolio/single/via-car-rental'))
        ->and($html)->not->toContain('Ortosar')
        ->and(array_slice(getimagesize(public_path('images/services/web-shop-og.jpg')), 0, 2))->toBe([1200, 630]);

    foreach (['web-shop-intro', 'web-shop-ux', 'ks-parfemi', 'via-car-rental'] as $index => $name) {
        $path = "images/services/$name.webp";
        $image = $xpath->query('//main//img')->item($index);
        [$width, $height] = getimagesize(public_path($path));
        expect($image->getAttribute('src'))->toBe(asset($path))
            ->and(trim($image->getAttribute('alt')))->toContain($index === 3 ? 'Via Car Rental' : 'KS Parfemi')
            ->and($image->getAttribute('width'))->toBe((string) $width)
            ->and($image->getAttribute('height'))->toBe((string) $height)
            ->and($image->getAttribute('loading'))->toBe($index ? 'lazy' : '');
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

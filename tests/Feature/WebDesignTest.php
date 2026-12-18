<?php

it('preserves the web design route, metadata and service content', function ($query) {
    $this->withoutVite();
    config(['analytics.enabled' => false]);
    $path = '/izrada-web-stranica';
    $canonical = 'https://reunionagencija.com'.$path;
    expect(route('web-design', [], false))->toBe($path);
    $this->get('/usluge')->assertOk()->assertSee('href="'.route('web-design').'"', false);
    $this->call('HEAD', $path.$query)->assertOk();
    $html = $this->get($path.$query)->assertOk()->assertViewIs('web-design')
        ->assertSee('data-consent-banner hidden', false)->assertDontSee('reunion-analytics')
        ->assertSeeText('Od 800 KM')->assertSeeText('prilagođeni razvoj bez CMS-a')
        ->assertSeeText('90 dana tehničke garancije')->assertSeeText('Od primopredaje')
        ->assertSeeText('Garancija ne uključuje nove zahtjeve')
        ->assertSeeText('Nakon primopredaje i izmirenja ugovorenih obaveza')
        ->assertSeeText('Nastavak saradnje s nama nije obavezan.')
        ->assertSeeText('50 KM mjesečno')->assertSeeText('40 KM po satu')
        ->assertDontSeeText('Ukupno projekata')->getContent();

    $dom = new DOMDocument();
    $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    $xpath = new DOMXPath($dom);
    $title = 'Izrada web stranica u BiH | Custom web dizajn | Reunion';
    $description = 'Izrada web stranica s individualnim dizajnom i custom razvojem. Prezentacijske stranice od 800 KM, WordPress i Laravel rješenja prema potrebama poslovanja.';
    foreach ([
        '//title' => $title,
        '//meta[@name="description"]/@content' => $description,
        '//meta[@name="robots"]/@content' => 'index, follow',
        '//link[@rel="canonical"]/@href' => $canonical,
        '//meta[@property="og:url"]/@content' => $canonical,
        '//meta[@property="og:title"]/@content' => $title,
        '//meta[@property="og:description"]/@content' => $description,
        '//meta[@property="og:image"]/@content' => 'https://reunionagencija.com/images/services/web-design-og.jpg',
        '//h1' => 'Izrada web stranica',
        '//main//a[@data-quote="content"]/@href' => route('project-inquiry'),
    ] as $selector => $value) {
        expect($xpath->query($selector)->length)->toBe(1)
            ->and($xpath->evaluate("normalize-space($selector)"))->toBe($value);
    }

    $level = 0;
    foreach ($xpath->query('//main//*[self::h1 or self::h2 or self::h3 or self::h4]') as $heading) {
        $next = (int) substr($heading->tagName, 1);
        expect($next)->toBeLessThanOrEqual($level + 1);
        $level = $next;
    }
    expect($xpath->query('//main//details')->length)->toBe(8)
        ->and($xpath->query('//main//details[not(@open) and summary and p[normalize-space()]]')->length)->toBe(8)
        ->and($xpath->query('//main//ol/li')->length)->toBe(6);

    foreach (['web-dev', 'web-shop', 'seo-optimization', 'website-maintenance', 'social-media',
        'google-ads', 'foto-video', 'pr-komunikacija', 'branding', 'team-building'] as $name) {
        expect($xpath->query('//main//a[@href="'.route($name).'"]')->length)->toBe(1);
    }
    $projects = '//main//section[.//h2="Odabrani projekti"]//article';
    expect($xpath->query($projects)->length)->toBe(3);
    expect($html)->not->toContain('Promo Profil', 'web-design-promoprofil.webp')
        ->and($html)->toContain('Za Autoprevoz Mostar koristili smo postojeću temu.');
    foreach (['Hercegovinalijek' => 'hercegovinaliijek', 'Autoprevoz Mostar' => 'autoprevoz-bus-mostar', 'Dženad Džino' => 'dzenad-dzino'] as $name => $slug) {
        $card = $projects.'[.//h3[normalize-space()="'.$name.'"]]';
        expect($xpath->query($card)->length)->toBe(1)
            ->and($xpath->query($card.'//a')->length)->toBe(1)
            ->and($xpath->evaluate("string($card//a/@href)"))->toBe(route('single-portfolio', $slug));
    }
})->with(['', '?utm_source=test&service=seo']);

it('renders the approved web design visuals with intrinsic dimensions', function () {
    $this->withoutVite();
    $dom = new DOMDocument();
    $dom->loadHTML($this->get('/izrada-web-stranica')->assertOk()->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    $xpath = new DOMXPath($dom);
    foreach (['intro', 'figma', 'hercegovinalijek', 'autoprevoz', 'dzino'] as $key) {
        $file = "images/services/web-design-$key.webp";
        $img = $xpath->query('//main//img[@src="'.asset($file).'"]')->item(0);
        [$width, $height] = getimagesize(public_path($file));
        expect([$width, $height])->toBe(in_array($key, ['intro', 'figma']) ? [1440, 760] : [960, 720])
            ->and($img->getAttribute('width'))->toBe((string) $width)
            ->and($img->getAttribute('height'))->toBe((string) $height)
            ->and(trim($img->getAttribute('alt')))->not->toBeEmpty()
            ->and($img->getAttribute('loading'))->toBe($key === 'intro' ? 'eager' : 'lazy');
    }
    expect(array_slice(getimagesize(public_path('images/services/web-design-og.jpg')), 0, 2))->toBe([1200, 630]);
});

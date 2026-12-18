<?php

it('serves the maintenance packages with their monthly limits and a generic inquiry link', function () {
    $this->withoutVite();
    config(['analytics.enabled' => false]);
    $path = '/odrzavanje-web-stranica';
    expect(route('website-maintenance', [], false))->toBe($path);
    $this->get('/usluge')->assertOk()->assertSee('href="'.route('website-maintenance').'"', false);
    $this->call('HEAD', $path)->assertOk();
    $html = $this->get($path.'?service=seo&utm_source=test')->assertOk()->assertViewIs('website-maintenance')
        ->assertSee('data-consent-banner hidden', false)->assertDontSee('reunion-analytics')
        ->assertSee('content="index, follow"', false)->assertSeeText('40 KM / sat')
        ->assertSeeText('Minimalna obračunska jedinica je jedan sat.')
        ->assertSeeText('Novi paketi ne mijenjaju postojeće ugovore.')
        ->assertDontSeeText('Najpopularniji')->getContent();

    $dom = new DOMDocument();
    $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    $xpath = new DOMXPath($dom);
    $title = 'Održavanje web stranica od 50 KM | Reunion';
    $description = 'Profesionalno održavanje web stranica od 50 KM mjesečno. Sigurnosne kopije, ažuriranja, tehničke provjere i developerska podrška prema potrebi.';
    foreach ([
        '//title' => $title,
        '//meta[@name="description"]/@content' => $description,
        '//meta[@property="og:title"]/@content' => $title,
        '//meta[@property="og:description"]/@content' => $description,
        '//meta[@property="og:image"]/@content' => asset('images/services/maintenance-og.jpg'),
        '//h1' => 'Održavanje web stranica',
        '//main//a[@data-quote="content"]/@href' => route('project-inquiry'),
    ] as $selector => $value) {
        expect($xpath->query($selector)->length)->toBe(1)
            ->and($xpath->evaluate("normalize-space($selector)"))->toBe($value);
    }
    expect($xpath->query('//main//article')->length)->toBe(3)
        ->and($xpath->query('//main//article//a')->length)->toBe(0)
        ->and($xpath->query('//main//details[not(@open) and summary and p[normalize-space()]]')->length)->toBe(8)
        ->and(array_slice(getimagesize(public_path('images/services/maintenance-og.jpg')), 0, 2))->toBe([1200, 630]);

    foreach ([
        ['Osnovni paket', '50 KM', 'Jedna mjesečna', 'Developerske intervencije nisu uključene'],
        ['Poslovni paket', '100 KM', 'Sedmične sigurnosne kopije umjesto mjesečnih', 'Do jednog sata developerskog rada mjesečno'],
        ['Napredni paket', '300 KM', 'Dnevne automatizirane sigurnosne kopije umjesto sedmičnih', 'Ukupno do 5 sati developerskog rada mjesečno'],
    ] as $index => [$name, $price, $backup, $hours]) {
        $card = $xpath->query('//main//article')->item($index);
        expect($xpath->evaluate('normalize-space(h3)', $card))->toBe($name)
            ->and($xpath->evaluate('normalize-space(p[1])', $card))->toBe($price.' mjesečno')
            ->and($card->textContent)->toContain($backup, $hours);
    }

    $file = 'images/services/maintenance-intro.webp';
    $image = $xpath->query('//main//img[@src="'.asset($file).'"]')->item(0);
    expect(array_slice(getimagesize(public_path($file)), 0, 2))->toBe([1440, 760])
        ->and($image->getAttribute('alt'))->toContain('Ilustracija tehničkog održavanja')
        ->and($image->getAttribute('width'))->toBe('1440')
        ->and($image->getAttribute('height'))->toBe('760');
});

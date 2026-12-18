<?php

it('serves the social media packages with content totals and a generic inquiry link', function () {
    $this->withoutVite();
    config(['analytics.enabled' => false]);
    $path = '/vodjenje-drustvenih-mreza';
    expect(route('social-media-management', [], false))->toBe($path);
    $this->get('/usluge')->assertOk()->assertSee('href="'.route('social-media-management').'"', false);
    $this->get('/digitalni-marketing')->assertOk()->assertViewIs('social-media');
    $this->call('HEAD', $path)->assertOk();
    $html = $this->get($path.'?service=seo&utm_source=test')->assertOk()->assertViewIs('social-media-management')
        ->assertSee('data-consent-banner hidden', false)->assertDontSee('reunion-analytics')
        ->assertSee('content="index, follow"', false)->assertSeeText('20 kreiranih sadržajnih jedinica i 40 pojedinačnih objavljivanja.')
        ->assertSeeText('Reels videe izrađujemo iz dostavljenih materijala')
        ->assertSeeText('Zaseban originalni sadržaj za pojedinačne platforme ugovaramo dodatno.')
        ->assertSeeText('Jedna runda korekcija po sadržajnoj jedinici je uključena.')
        ->assertSeeText('Upravljanje plaćenim kampanjama i budžet za oglašavanje nisu uključeni.')
        ->assertSeeText('Novi paketi ne mijenjaju postojeće ugovore.')
        ->assertDontSeeText('Najpopularniji')->getContent();

    $dom = new DOMDocument();
    $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    $xpath = new DOMXPath($dom);
    $title = 'Vođenje društvenih mreža od 200 KM | Reunion';
    $description = 'Profesionalno vođenje društvenih mreža za poslovne subjekte u BiH. Planiranje sadržaja, grafički dizajn, objavljivanje i analiza rezultata.';
    foreach ([
        '//title' => $title,
        '//meta[@name="description"]/@content' => $description,
        '//meta[@property="og:title"]/@content' => $title,
        '//meta[@property="og:description"]/@content' => $description,
        '//meta[@property="og:image"]/@content' => asset('images/services/social-media-og.jpg'),
        '//h1' => 'Vođenje društvenih mreža',
        '//main//a[@data-quote="content"]/@href' => route('project-inquiry'),
    ] as $selector => $value) {
        expect($xpath->query($selector)->length)->toBe(1)
            ->and($xpath->evaluate("normalize-space($selector)"))->toBe($value);
    }
    expect($xpath->query('//main//article')->length)->toBe(4)
        ->and($xpath->query('//main//article//a')->length)->toBe(0)
        ->and($xpath->query('//main//details[not(@open) and summary and p[normalize-space()]]')->length)->toBe(8)
        ->and(array_slice(getimagesize(public_path('images/services/social-media-og.jpg')), 0, 2))->toBe([1200, 630]);

    foreach ([
        ['Osnovni', 200, 4, 0, 0, 4, 1],
        ['Poslovni', 400, 8, 0, 4, 12, 2],
        ['Napredni', 600, 10, 2, 8, 20, 2],
        ['Premium', 800, 12, 4, 12, 28, 3],
    ] as $index => [$name, $price, $posts, $reels, $stories, $total, $networks]) {
        $card = $xpath->query('//main//article')->item($index);
        expect($xpath->evaluate('normalize-space(h3)', $card))->toBe($name.' paket')
            ->and($xpath->evaluate('normalize-space(p[1])', $card))->toBe($price.' KM mjesečno')
            ->and($xpath->evaluate('normalize-space(p[3])', $card))->toStartWith($total.' sadržajn')
            ->and($total)->toBe($posts + $reels + $stories)
            ->and($card->textContent)->toContain($networks === 1 ? '1 društvena mreža' : "Do $networks društvene mreže");
        foreach (['standardn' => $posts, 'reels' => $reels, 'story' => $stories] as $format => $count) {
            $items = $xpath->query("ul/li[contains(., '$format')]", $card);
            expect($items->length)->toBe($count ? 1 : 0);
            if ($count) {
                expect($items->item(0)->textContent)->toStartWith("$count $format");
            }
        }
    }

    expect($xpath->query('//main//figure[img and figcaption]')->length)->toBe(3);
    foreach (['intro', 'tzh-01', 'tzh-02', 'swiss-01'] as $key) {
        $file = "images/services/social-media-$key.webp";
        $image = $xpath->query('//main//img[@src="'.asset($file).'"]')->item(0);
        [$width, $height] = getimagesize(public_path($file));
        expect([$width, $height])->toBe($key === 'intro' ? [1440, 760] : [720, 900])
            ->and($image->getAttribute('width'))->toBe((string) $width)
            ->and($image->getAttribute('height'))->toBe((string) $height)
            ->and(trim($image->getAttribute('alt')))->not->toBeEmpty()
            ->and($image->getAttribute('loading'))->toBe($key === 'intro' ? '' : 'lazy');
    }
});

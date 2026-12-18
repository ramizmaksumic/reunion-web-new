<?php

it('renders exactly one canonical and Open Graph URL without tracking', function ($path) {
    $this->withoutVite();

    $html = $this->get('http://www.reunionagencija.com' . $path . '?utm_source=test&gclid=demo')
        ->assertOk()->getContent();
    $dom = new DOMDocument();
    $dom->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING | LIBXML_NONET);
    $xpath = new DOMXPath($dom);
    $canonical = $xpath->query("/html/head/link[@rel='canonical']");
    $ogUrl = $xpath->query("/html/head/meta[@property='og:url']");

    expect($canonical->length)->toBe(1)
        ->and($ogUrl->length)->toBe(1)
        ->and($canonical->item(0)->getAttribute('href'))->toBe('https://reunionagencija.com' . $path)
        ->and($ogUrl->item(0)->getAttribute('content'))->toBe('https://reunionagencija.com' . $path);

    foreach (['title', "meta[@name='description']", "meta[@name='robots']"] as $tag) {
        expect($xpath->query('/html/head/' . $tag)->length)->toBe(1);
    }
})->with(['/', '/izrada-web-stranica', '/izrada-web-shopa', '/seo-optimizacija', '/odrzavanje-web-stranica', '/vodjenje-drustvenih-mreza', '/foto-video', '/portfolio', '/zatrazi-ponudu']);

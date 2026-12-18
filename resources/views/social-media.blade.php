@extends('layouts.site')

@section('title', 'Digitalni marketing u BiH | Reunion agencija')
@section('meta_description', 'Digitalna strategija, SEO optimizacija, Google i Meta Ads i vođenje društvenih mreža. Digitalni marketing prilagođen vašem poslovanju.')
@section('meta_keywords', 'digitalni marketing')
@section('og_title', 'Digitalni marketing u BiH | Reunion agencija')
@section('og_description', 'Digitalna strategija, SEO optimizacija, Google i Meta Ads i vođenje društvenih mreža. Digitalni marketing prilagođen vašem poslovanju.')
@section('og_image', asset('images/services/digital-marketing-og.jpg'))

@section('content')
{{-- Kompaktna navigacija samo na ovoj stranici, bez promjene zajedničkog headera. --}}
<style>
    @media (48rem <= width < 80rem) {
        header > .container > nav,
        header > .container > div:has(> [data-quote="header"]) { display: none; }
        header > .container > div:has(> button[aria-label="mobile-btn"]),
        header > div[x-show] { display: block; }
    }
</style>
<div class="[&_h1]:text-4xl min-[450px]:[&_h1]:text-5xl md:[&_h1]:text-7xl lg:[&_h1]:text-8xl">
    <x-page-hero-section title="Digitalni marketing"
        description="Povezujemo strategiju, digitalne kanale i analitiku u sistem prilagođen ciljevima vašeg poslovanja." />
</div>

<div class="font-body text-lg leading-relaxed [overflow-wrap:anywhere]">
    <div class="bg-secondary">
        <div class="mx-auto flex max-w-screen-2xl flex-col gap-4 px-5 py-8 text-center text-xl font-semibold md:flex-row md:items-center md:justify-between md:px-16 md:text-left md:text-2xl">
            <p>Strategija. Implementacija. Analitika.</p>
            <p class="text-primary">Individualna ponuda</p>
        </div>
    </div>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
        <img src="{{ asset('images/services/digital-marketing-intro.webp') }}" width="1344" height="756" loading="eager"
            alt="Ilustracija digitalne strategije s kanalima oglašavanja i analitikom" class="h-auto w-full rounded-2xl">
        <div>
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Više od pojedinačnih kampanja</h2>
            <p class="mt-5">Digitalni marketing nije samo oglašavanje ili redovno objavljivanje sadržaja. To je plansko povezivanje digitalnih kanala, komunikacije i korisničkog iskustva s poslovnim ciljevima.</p>
            <p class="mt-5">U Reunionu polazimo od analize poslovanja, tržišta i postojećeg digitalnog nastupa. Na osnovu toga predlažemo kanale, aktivnosti i prioritete koji imaju smisla za vaš biznis. Ne mora svaka firma biti prisutna na svakoj platformi.</p>
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <div>
                <h2 class="font-heading text-2xl leading-snug md:text-3xl">Digitalna strategija kao samostalna usluga</h2>
                <p class="mt-5">Ako niste sigurni odakle krenuti ili želite unaprijediti postojeći nastup, možemo izraditi digitalnu strategiju kao zaseban projekat.</p>
                <p class="mt-5">Dobijate dogovoreni strateški dokument koji možete realizovati samostalno, s vlastitim timom ili u saradnji s nama. Nastavak saradnje nije obavezan.</p>
            </div>
            <div class="rounded-2xl bg-white p-6 lg:p-10">
                <h3 class="text-xl font-semibold">Šta uključuje strategija?</h3>
                <ul class="mt-5 list-disc space-y-3 pl-5 marker:text-primary">
                    <li>Analiza postojećeg digitalnog prisustva i konkurencije.</li>
                    <li>Definisanje ciljnih grupa i poslovnih ciljeva.</li>
                    <li>Odabir relevantnih kanala i komunikacijskih pravaca.</li>
                    <li>Prijedlog prioriteta, aktivnosti i raspodjele budžeta.</li>
                    <li>Definisanje pokazatelja uspješnosti i plana praćenja.</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Naše usluge digitalnog marketinga</h2>
        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            <article class="flex flex-col rounded-2xl bg-secondary p-6 xl:p-8">
                <h3 class="font-heading text-xl leading-relaxed">SEO optimizacija</h3>
                <p class="mt-4">Tehnička i sadržajna optimizacija za bolju vidljivost u organskoj pretrazi. Jednokratni audit, projektna optimizacija ili kontinuirana saradnja.</p>
                <p class="mt-auto pt-6">
                    <a class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary" href="{{ route('seo-optimization') }}">Saznajte više o SEO optimizaciji</a>
                </p>
            </article>
            <article class="flex flex-col rounded-2xl bg-secondary p-6 xl:p-8">
                <h3 class="font-heading text-xl leading-relaxed">Google &amp; Meta Ads</h3>
                <p class="mt-4">Planiranje, postavljanje i optimizacija plaćenih kampanja prema dogovorenim ciljevima, publici i budžetu.</p>
                <p class="mt-auto pt-6">
                    <a class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary" href="{{ route('google-ads') }}">Saznajte više o oglašavanju</a>
                </p>
            </article>
            <article class="flex flex-col rounded-2xl bg-secondary p-6 xl:p-8">
                <h3 class="font-heading text-xl leading-relaxed">Vođenje društvenih mreža</h3>
                <p class="mt-4">Planiranje komunikacije, kreiranje sadržaja, objavljivanje i analiza u skladu s odabranim paketom.</p>
                <p class="mt-auto pt-6">
                    <a class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary" href="{{ route('social-media-management') }}">Pogledajte pakete</a>
                </p>
            </article>
        </div>
    </section>

    <section id="reunion-digital-standard" class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <div>
                <h2 class="font-heading text-2xl leading-snug md:text-3xl">Reunion Digital Standard</h2>
                <p class="mt-5 text-xl font-semibold">Koliko je vaš biznis spreman za digitalni rast?</p>
                <p class="mt-5">Reunion Digital Standard je naša metodologija strukturirane procjene digitalnog poslovanja. Za analizu i prikaz rezultata razvili smo vlastitu web aplikaciju Reunion Audit.</p>
                <p class="mt-5">Procjena obuhvata četiri oblasti:</p>
                <ul class="mt-3 list-disc space-y-2 pl-5 marker:text-primary">
                    <li>Digitalna prisutnost.</li>
                    <li>Korisničko iskustvo i konverzija.</li>
                    <li>Digitalna efikasnost i automatizacija.</li>
                    <li>Marketing i rast.</li>
                </ul>
                <p class="mt-5">Rezultati nam pomažu identificirati nedostatke, odrediti prioritete i pripremiti prijedlog narednih aktivnosti. Procjena nije garancija poslovnog rasta niti nezavisna certifikacija.</p>
            </div>
            <figure>
                <a href="{{ asset('images/services/digital-marketing-rds.webp') }}" class="block rounded-2xl focus-visible:outline-2 focus-visible:outline-primary">
                    <img src="{{ asset('images/services/digital-marketing-rds.webp') }}" width="1470" height="945" loading="lazy"
                        alt="Otvori uvećani prikaz aplikacije Reunion Audit s ocjenama četiri oblasti testne kompanije"
                        class="h-auto w-full rounded-2xl shadow-md">
                </a>
                <figcaption class="mt-4 text-base">Prikaz aplikacije Reunion Audit s demonstracijskim podacima testne kompanije.</figcaption>
            </figure>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Modeli saradnje</h2>
        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            @foreach ([
                'Strategija i analiza' => 'Samostalni projekat s dogovorenim obimom analize i strateškim dokumentom.',
                'Realizacija pojedinačnih aktivnosti' => 'SEO, oglašavanje, sadržaj ili druge dogovorene aktivnosti prema konkretnim potrebama.',
                'Kontinuirana saradnja' => 'Koordinacija dogovorenih digitalnih aktivnosti, praćenje pokazatelja i periodično prilagođavanje plana.',
            ] as $heading => $text)
                <div class="flex flex-col rounded-2xl bg-secondary p-6 xl:p-8">
                    <h3 class="text-xl font-semibold">{{ $heading }}</h3>
                    <p class="mt-4">{{ $text }}</p>
                    <p class="mt-auto pt-6 font-semibold text-primary">Individualna ponuda</p>
                </div>
            @endforeach
        </div>
        <p class="mt-6 max-w-4xl">Budžet za plaćeno oglašavanje nije uključen u naknadu za upravljanje, osim ako je izričito drugačije ugovoreno.</p>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Kako izgleda saradnja?</h2>
            <ol class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    'Analiza' => 'Upoznajemo poslovanje, ciljeve i postojeće kanale.',
                    'Strategija' => 'Definišemo prioritete, aktivnosti i pokazatelje.',
                    'Realizacija' => 'Implementiramo dogovorene aktivnosti.',
                    'Evaluacija' => 'Analiziramo dostupne podatke i predlažemo unapređenja.',
                ] as $heading => $text)
                    <li>
                        <span aria-hidden="true" class="font-heading text-4xl text-primary">0{{ $loop->iteration }}</span>
                        <h3 class="mt-4 text-xl font-semibold">{{ $heading }}</h3>
                        <p class="mt-2">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 space-y-12">
        <section class="max-w-5xl">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Kako mjerimo uspješnost?</h2>
            <p class="mt-5">Pokazatelje biramo prema ciljevima projekta: relevantna posjeta, vidljivost u pretrazi, upiti, konverzije, doseg ili angažman. Praćenje zavisi od dostupnih podataka, tehničkih mogućnosti i potrebnih saglasnosti korisnika. Rezultate posmatramo u kontekstu tržišta, ponude, budžeta i prodajnog procesa. Ne garantujemo pozicije, broj upita ili prodaju.</p>
        </section>
        <section>
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Digitalni marketing i web kao povezan sistem</h2>
            <p class="mt-5 max-w-5xl">Kvalitetna web stranica i korisničko iskustvo važni su za realizaciju digitalne strategije. Po potrebi predlažemo unapređenja weba, online prodaje ili poslovnih procesa.</p>
            <ul class="mt-6 flex flex-wrap gap-x-8 gap-y-4">
                <li><a class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary" href="{{ route('web-design') }}">Izrada web stranica</a></li>
                <li><a class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary" href="{{ route('web-shop') }}">Izrada web shopa</a></li>
                <li><a class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary" href="{{ route('web-dev') }}">Izrada web aplikacija</a></li>
                <li><a class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary" href="{{ route('website-maintenance') }}">Održavanje web stranica</a></li>
            </ul>
        </section>
    </div>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Česta pitanja</h2>
            <div class="mt-10 space-y-4">
                @foreach ([
                    'Koliko košta digitalni marketing?' => 'Cijena zavisi od obima aktivnosti, kanala, ciljeva i potrebnih resursa. Ponudu pripremamo nakon početne analize zahtjeva.',
                    'Mogu li naručiti samo digitalnu strategiju?' => 'Da. Strategija je samostalna usluga i ne obavezuje vas na daljnju saradnju.',
                    'Moram li koristiti sve digitalne kanale?' => 'Ne. Predlažemo kanale relevantne za vaše poslovanje i ciljnu publiku.',
                    'Da li je budžet za oglase uključen u cijenu?' => 'U pravilu nije. Budžet kampanja i naknadu za upravljanje definišemo odvojeno u ponudi.',
                    'Možete li preuzeti postojeće kampanje i profile?' => 'Da, nakon pregleda postojećeg stanja i uz odgovarajuće pristupe i dogovoreni obim rada.',
                    'Šta je Reunion Digital Standard?' => 'Naša metodologija procjene digitalnog poslovanja uz podršku vlastite aplikacije Reunion Audit.',
                    'Kada mogu očekivati rezultate?' => 'Rok zavisi od kanala, početnog stanja, budžeta i ciljeva. SEO i plaćeno oglašavanje imaju različitu dinamiku. Konkretne rezultate nije moguće unaprijed garantovati.',
                    'Mogu li kombinovati više usluga?' => 'Da. Obim saradnje prilagođavamo potrebama poslovanja i dogovorenim prioritetima.',
                ] as $heading => $text)
                    <details class="group rounded-2xl bg-white">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-2xl p-6 text-xl font-semibold focus-visible:outline-2 focus-visible:outline-primary">
                            {{ $heading }}
                            <span aria-hidden="true" class="text-2xl text-primary group-open:hidden">+</span>
                            <span aria-hidden="true" class="hidden text-2xl text-primary group-open:block">−</span>
                        </summary>
                        <p class="max-w-5xl px-6 pb-6">{{ $text }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 text-center">
        <img src="{{ asset('images/certifikat.png') }}" width="2392" height="2277" alt="" loading="lazy" class="mx-auto mb-10 w-50">
        <h2 class="font-heading text-2xl md:text-3xl">Reunion web standard</h2>
        <p class="mx-auto mt-5 max-w-4xl">Reunion web standard je skup pravila po kojima radimo i koja su sastavni dokument
            prilikom potpisivanja svakog novog ugovora i poslovne saradnje. Time se obavezujemo da će usluga biti urađena po
            najvišim poslovnim standardima.</p>
        <p class="mt-5 font-bold">Standard se odnosi na način rada i kvalitet usluge. Ne garantuje marketinške rezultate.</p>
    </section>
</div>

<x-project-inquiry-cta />
@endsection

@extends('layouts.site')

@section('title', 'Izrada web stranica u BiH | Custom web dizajn | Reunion')
@section('meta_description', 'Izrada web stranica s individualnim dizajnom i custom razvojem. Prezentacijske stranice od 800 KM, WordPress i Laravel rješenja prema potrebama poslovanja.')
@section('meta_keywords', 'izrada web stranica Mostar')
@section('og_title', 'Izrada web stranica u BiH | Custom web dizajn | Reunion')
@section('og_description', 'Izrada web stranica s individualnim dizajnom i custom razvojem. Prezentacijske stranice od 800 KM, WordPress i Laravel rješenja prema potrebama poslovanja.')
@section('og_image', \App\Support\SeoUrl::ORIGIN . '/images/services/web-design-og.jpg')

@section('content')
<div class="[&_h1]:text-3xl min-[450px]:[&_h1]:text-4xl md:[&_h1]:text-7xl lg:[&_h1]:text-8xl">
    <x-page-hero-section title="Izrada web stranica"
        description="Individualni dizajn. Prilagođeni razvoj. Pouzdana tehnička izvedba." />
</div>

<div class="font-body text-lg leading-relaxed [overflow-wrap:anywhere]">
    <div class="bg-secondary">
        <div class="mx-auto flex max-w-screen-2xl flex-col gap-4 px-5 py-8 text-center text-xl font-semibold md:flex-row md:items-center md:justify-between md:px-16 md:text-left md:text-2xl">
            <p>Stvaramo jedan po jedan.</p>
            <p class="text-primary">Od 800 KM</p>
        </div>
    </div>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
        <img src="{{ asset('images/services/web-design-intro.webp') }}" width="1440" height="760" loading="eager"
            alt="Prikaz početne stranice Dženada Džine." class="h-auto w-full rounded-2xl">
        <div>
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Web stranica prilagođena vašem poslovanju</h2>
            <p class="mt-5">Svako poslovanje ima različite potrebe, publiku i ciljeve. Zato strukturu, dizajn i način izrade web stranice prilagođavamo identitetu i potrebama klijenta.</p>
            <p class="mt-5">Od strukture sadržaja i vizuelnog dizajna do programiranja, testiranja i objavljivanja, svaki korak planiramo kao dio jedinstvenog projekta.</p>
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Modeli izrade web stranica</h2>
            <p class="mt-5 max-w-4xl">Nudimo tri modela izrade. Konačan obim projekta definišemo ponudom.</p>
            <div class="mt-10 grid gap-6 xl:grid-cols-3">
                <article class="rounded-2xl bg-white p-6 xl:p-8">
                    <h3 class="font-heading text-xl leading-relaxed xl:min-h-[2lh]">Prezentacijske web stranice</h3>
                    <p class="mt-4 text-2xl font-semibold text-primary">Od 800 KM</p>
                    <p class="mt-4">Za poslovanja kojima je potrebna profesionalna prezentacija bez čestih izmjena sadržaja.</p>
                    <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>Individualni dizajn i prilagođeni razvoj bez CMS-a</li>
                        <li>Prezentacija poslovanja i usluga</li>
                        <li>Responsive izvedba</li>
                        <li>Kontakt podaci i kontakt forma</li>
                        <li>Osnovna tehnička SEO priprema i objavljivanje</li>
                    </ul>
                </article>
                <article class="rounded-2xl bg-white p-6 xl:p-8">
                    <h3 class="font-heading text-xl leading-relaxed xl:min-h-[2lh]">Poslovne i korporativne web stranice</h3>
                    <p class="mt-4 text-2xl font-semibold text-primary">Individualna ponuda</p>
                    <p class="mt-4">Za sadržajno bogatije stranice sa samostalnim upravljanjem sadržajem.</p>
                    <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>UX/UI dizajn u Figmi</li>
                        <li>Custom WordPress tema i administracija</li>
                        <li>Prilagođeni tipovi sadržaja i kategorije</li>
                        <li>Funkcionalnosti prema zahtjevima</li>
                        <li>Tehnička i on-page SEO priprema</li>
                        <li>Testiranje, optimizacija i obuka</li>
                    </ul>
                </article>
                <article class="rounded-2xl bg-white p-6 xl:p-8">
                    <h3 class="font-heading text-xl leading-relaxed xl:min-h-[2lh]">Napredna web rješenja</h3>
                    <p class="mt-4 text-2xl font-semibold text-primary">Individualna ponuda</p>
                    <p class="mt-4">Za projekte koji prevazilaze standardne poslovne stranice.</p>
                    <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>Individualni dizajn i arhitektura</li>
                        <li>Custom WordPress ili Laravel razvoj</li>
                        <li>Specifične poslovne funkcionalnosti</li>
                        <li>Integracije, napredni katalozi i pretraživanje prema zahtjevima</li>
                        <li>Rezervacijski i prilagođeni administracijski sistemi prema zahtjevima</li>
                    </ul>
                </article>
            </div>
            <p class="mt-6 max-w-5xl">Za sve modele primjenjujemo isti standard kvaliteta. Cijena zavisi od obima i kompleksnosti projekta.
                Za složenije poslovne sisteme pogledajte uslugu <a href="{{ route('web-dev') }}" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">Izrada web aplikacija</a>.</p>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
        <div>
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Individualni UX/UI dizajn</h2>
            <p class="mt-5">Prije razvoja definišemo strukturu stranice, sadržaj, korisničke tokove i vizuelni identitet. Kada je ugovoren individualni UX/UI dizajn, u Figmi oblikujemo ključne stranice, tipografiju, boje i pozive na akciju. Klijent ima uvid u dizajnerski proces i odobrava rješenje prije produkcije.</p>
        </div>
        <figure>
            <img src="{{ asset('images/services/web-design-figma.webp') }}" width="1440" height="760" loading="lazy"
                alt="Dizajn stranica Dženada Džine u Figma radnom prostoru." class="h-auto w-full rounded-2xl">
            <figcaption class="mt-3 text-base">Prikaz radnog prostora u Figmi tokom dizajniranja web stranice Dženada Džine.</figcaption>
        </figure>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Tehnologije i custom razvoj</h2>
            <div class="mt-10 grid gap-6 lg:grid-cols-3">
            @foreach ([
                'HTML, CSS i JavaScript' => 'Prilagođena prezentacijska rješenja bez CMS-a kada samostalno uređivanje sadržaja nije potrebno.',
                'WordPress' => 'Zavisno od potreba projekta razvijamo custom temu ili prilagođavamo postojeću WordPress temu. Administraciju usklađujemo s načinom upravljanja sadržajem.',
                'Laravel' => 'Za zahtjevnije projekte kojima su potrebne specifične funkcionalnosti, poslovna logika ili integracije.',
            ] as $heading => $text)
                <article class="rounded-2xl bg-white p-6 xl:p-8">
                    <h3 class="font-heading text-xl leading-relaxed text-primary">{{ $heading }}</h3>
                    <p class="mt-4">{{ $text }}</p>
                </article>
            @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Šta uključuje izrada web stranice?</h2>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            'Responsive dizajn' => 'Prilagodba različitim veličinama ekrana.',
            'SEO temelji' => 'Semantički HTML, metapodaci, čisti URL-ovi, indeksabilnost i sitemap gdje je primjenjivo.',
            'Upravljanje sadržajem' => 'Prilagođena administracija kod CMS projekata.',
            'Performanse' => 'Optimizacija slika i tehničke izvedbe.',
            'Tehnička sigurnost' => 'Zaštitne mjere primjerene tehnologiji i obimu projekta.',
            'Kontakt forme' => 'Implementacija prema dogovorenim potrebama.',
            'Testiranje' => 'Provjera prikaza i ugovorenih funkcionalnosti.',
            'Obuka' => 'Upute za samostalno upravljanje sadržajem kod CMS projekata.',
        ] as $heading => $text)
            <div class="rounded-2xl bg-secondary p-6">
                <h3 class="text-xl font-semibold">{{ $heading }}</h3>
                <p class="mt-3">{{ $text }}</p>
            </div>
        @endforeach
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Kako izgleda proces izrade?</h2>
            <ol class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-6">
            @foreach ([
                'Analiza' => 'Ciljevi, publika i zahtjevi.',
                'Struktura' => 'Organizacija sadržaja i funkcionalnosti.',
                'Dizajn' => 'Vizuelno rješenje i odobrenje klijenta.',
                'Razvoj' => 'Implementacija odobrenog rješenja.',
                'Testiranje' => 'Tehničke i funkcionalne provjere.',
                'Objavljivanje' => 'Primopredaja i obuka gdje je primjenjivo.',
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

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Odabrani projekti</h2>
        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            <article class="rounded-2xl bg-secondary">
                <img src="{{ asset('images/services/web-design-hercegovinalijek.webp') }}" width="960" height="720" loading="lazy"
                    alt="Početna stranica Hercegovinalijeka." class="h-auto w-full rounded-t-2xl object-contain">
                <div class="p-6">
                    <h3 class="font-heading text-xl leading-relaxed text-primary"><a href="{{ route('single-portfolio', 'hercegovinaliijek') }}" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">Hercegovinalijek</a></h3>
                    <p class="mt-3">Korporativna web stranica.</p>
                </div>
            </article>
            <article class="rounded-2xl bg-secondary">
                <img src="{{ asset('images/services/web-design-autoprevoz.webp') }}" width="960" height="720" loading="lazy"
                    alt="Web stranica putničke agencije Autoprevoz Mostar." class="h-auto w-full rounded-t-2xl object-contain">
                <div class="p-6">
                    <h3 class="font-heading text-xl leading-relaxed text-primary"><a href="{{ route('single-portfolio', 'autoprevoz-bus-mostar') }}" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">Autoprevoz Mostar</a></h3>
                    <p class="mt-3">Web stranica putničke agencije s pregledom turističkih aranžmana, ekskurzija i usluga prevoza.</p>
                </div>
            </article>
            <article class="rounded-2xl bg-secondary">
                <img src="{{ asset('images/services/web-design-dzino.webp') }}" width="960" height="720" loading="lazy"
                    alt="Početna stranica Dženada Džine." class="h-auto w-full rounded-t-2xl object-contain">
                <div class="p-6">
                    <h3 class="font-heading text-xl leading-relaxed text-primary"><a href="{{ route('single-portfolio', 'dzenad-dzino') }}" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">Dženad Džino</a></h3>
                    <p class="mt-3">Autorska web stranica s galerijama, vlogovima i GPS turama.</p>
                </div>
            </article>
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Vlasništvo, garancija i sloboda izbora</h2>
            <div class="mt-10 grid gap-6 xl:grid-cols-3">
            @foreach ([
                'Vaša web stranica. Vaše vlasništvo.' => 'Nakon primopredaje i izmirenja ugovorenih obaveza klijent stiče ugovorena vlasnička prava nad izrađenim rješenjem i dobija izvorni kod i odgovarajuće pristupe, uz poštivanje licenci trećih strana.',
                '90 dana tehničke garancije' => 'Od primopredaje bez dodatne naknade otklanjamo nedostatke naše izvedbe i neispravnosti ugovorenih funkcionalnosti. Garancija ne uključuje nove zahtjeve, izmjene sadržaja ili dizajna, redovno održavanje niti probleme uzrokovane naknadnim intervencijama ili promjenama vanjskog okruženja koje nisu posljedica naše izvedbe. Zakonska prava klijenta ostaju nepromijenjena.',
                'Bez obavezujuće saradnje' => 'Klijent slobodno bira ko će održavati i razvijati njegovu web stranicu. Nastavak saradnje s nama nije obavezan.',
            ] as $heading => $text)
                <article class="rounded-2xl bg-white p-6 xl:p-8">
                    <h3 class="font-heading text-xl leading-relaxed text-primary">{{ $heading }}</h3>
                    <p class="mt-4">{{ $text }}</p>
                </article>
            @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Koliko košta i traje izrada web stranice?</h2>
        <div class="mt-6 grid gap-6 lg:grid-cols-2 lg:gap-16">
            <p>Prezentacijske stranice izrađujemo od 800 KM, okvirno za 1–2 sedmice. Poslovne i korporativne stranice obično zahtijevaju 3–6 sedmica, uz individualnu ponudu. Napredna rješenja procjenjujemo prema obimu projekta.</p>
            <p>Cijena i rok zavise od sadržaja, kompleksnosti dizajna, funkcionalnosti, tehnologije, dostave materijala i odobravanja. Hosting, domene i licence trećih strana preciziraju se ponudom.</p>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 pb-16 md:px-16 md:pb-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Podrška nakon objavljivanja</h2>
        <div class="mt-6 grid gap-6 lg:grid-cols-2 lg:gap-16">
            <p>Nudimo <a href="{{ route('website-maintenance') }}" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">održavanje web stranica</a> od 50 KM mjesečno i jednokratne developerske intervencije po cijeni od 40 KM po satu, prema dogovorenom obimu.</p>
            <p>Kontinuirana <a href="{{ route('seo-optimization') }}" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">SEO optimizacija</a>, istraživanje ključnih riječi i razvoj SEO sadržaja ugovaraju se zasebno.
                Za online prodaju pogledajte uslugu <a href="{{ route('web-shop') }}" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">Izrada web shopa</a>.</p>
        </div>
        <h3 class="mt-8 text-xl font-semibold">Ostale usluge</h3>
        <ul class="mt-4 flex flex-wrap gap-x-6 gap-y-3">
            <li><a href="{{ route('social-media') }}" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">Digitalni marketing</a></li>
            <li><a href="{{ route('google-ads') }}" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">Google &amp; Meta ads</a></li>
            <li><a href="{{ route('foto-video') }}" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">Foto &amp; video</a></li>
            <li><a href="{{ route('pr-komunikacija') }}" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">PR &amp; Eventi</a></li>
            <li><a href="{{ route('branding') }}" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">Branding &amp; dizajn</a></li>
            <li><a href="{{ route('team-building') }}" class="font-semibold text-primary underline underline-offset-4 focus-visible:outline-2 focus-visible:outline-primary">Team building</a></li>
        </ul>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Česta pitanja</h2>
            <div class="mt-10 space-y-4">
            @foreach ([
                'Koliko košta izrada web stranice?' => 'Od 800 KM za jednostavnu prezentacijsku stranicu bez CMS-a. Ostale projekte procjenjujemo individualno.',
                'Koliko traje izrada?' => 'Okvirno 1–2 sedmice za prezentacijske i 3–6 sedmica za poslovne stranice. Rok za složenije projekte dogovaramo individualno.',
                'Koristite li gotove teme?' => 'Da, kada postojeća WordPress tema odgovara potrebama projekta. Za Autoprevoz Mostar koristili smo postojeću temu. Individualni dizajn i razvoj custom teme dogovaramo prema zahtjevima projekta.',
                'Mogu li samostalno uređivati sadržaj?' => 'Da, kod projekata s ugovorenim CMS-om. Stranice bez CMS-a zahtijevaju tehničku intervenciju za izmjene.',
                'Ko je vlasnik web stranice?' => 'Klijent nakon primopredaje i izmirenja obaveza, u obimu ugovorenih prava i uz licence trećih strana.',
                'Da li je SEO uključen?' => 'SEO temelji jesu. Kontinuirana optimizacija i praćenje rezultata zasebna su usluga. Ne garantujemo pozicije.',
                'Šta obuhvata tehnička garancija?' => '90 dana od primopredaje za nedostatke naše izvedbe i ugovorenih funkcionalnosti. Ne obuhvata nove zahtjeve, održavanje ili probleme uzrokovane vanjskim promjenama koje nisu naš propust.',
                'Moram li ugovoriti održavanje?' => 'Ne. Održavanje je opcionalno, a dostupne su i jednokratne intervencije.',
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
        <p class="mt-5 font-bold">Reunion web standard ujedno služi i kao garancija za usluge Reunion web & marketing agencije.</p>
    </section>
</div>

<x-project-inquiry-cta />
@endsection

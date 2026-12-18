@extends('layouts.site')

@section('title', 'Vođenje društvenih mreža od 200 KM | Reunion')
@section('meta_description', 'Profesionalno vođenje društvenih mreža za poslovne subjekte u BiH. Planiranje sadržaja, grafički dizajn, objavljivanje i analiza rezultata.')
@section('og_title', 'Vođenje društvenih mreža od 200 KM | Reunion')
@section('og_description', 'Profesionalno vođenje društvenih mreža za poslovne subjekte u BiH. Planiranje sadržaja, grafički dizajn, objavljivanje i analiza rezultata.')
@section('og_image', asset('images/services/social-media-og.jpg'))

@section('content')
<div class="[&_h1]:text-3xl min-[450px]:[&_h1]:text-4xl md:[&_h1]:text-7xl lg:[&_h1]:text-8xl">
    <x-page-hero-section title="Vođenje društvenih mreža"
        description="Profesionalna komunikacija. Prepoznatljiv sadržaj. Kontinuirano digitalno prisustvo." />
</div>

<div class="font-body text-lg leading-relaxed [overflow-wrap:anywhere]">
    <div class="bg-secondary">
        <div class="mx-auto flex max-w-screen-2xl flex-col gap-4 px-5 py-8 text-center text-xl font-semibold md:flex-row md:items-center md:justify-between md:px-16 md:text-left md:text-2xl">
            <p>Strategija. Kreativnost. Kontinuitet.</p>
            <p class="text-primary">Od 200 KM mjesečno</p>
        </div>
    </div>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
        <img src="{{ asset('images/services/social-media-intro.webp') }}" width="1440" height="760"
            alt="Prikaz sadržaja za društvene mreže Hotela Swiss Plus i Turističke zajednice HNK/Ž na mobilnim uređajima."
            class="h-auto w-full rounded-2xl">
        <div>
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Više od redovnog objavljivanja</h2>
            <p class="mt-5">Društvene mreže predstavljaju prostor u kojem poslovni subjekti svakodnevno komuniciraju sa svojom publikom. Kvalitetna komunikacija zahtijeva više od povremenog objavljivanja. Potrebni su razumijevanje brenda, planiranje tema i dosljedan vizuelni identitet.</p>
            <p class="mt-5">U Reunion agenciji planiramo, oblikujemo i objavljujemo sadržaj prema potrebama vašeg poslovanja. Obim saradnje prilagođavamo ciljevima, raspoloživim materijalima i odabranim platformama.</p>
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Paketi vođenja društvenih mreža</h2>
            <p class="mt-5 max-w-4xl">Od osnovnog digitalnog prisustva do intenzivnije komunikacije. Cijene su mjesečne i odnose se na jedan brend.</p>
            <div class="mt-10 grid gap-6 md:grid-cols-2 xl:grid-cols-4 xl:gap-5">
                <article class="rounded-2xl bg-white p-6">
                    <h3 class="font-heading text-xl leading-relaxed">Osnovni paket</h3>
                    <p class="mt-4 text-primary">
                        <strong class="whitespace-nowrap text-4xl">200 KM</strong>
                        <span class="font-semibold">mjesečno</span>
                    </p>
                    <p class="mt-4">Za manje poslovne subjekte kojima je važno uredno i redovno digitalno prisustvo.</p>
                    <p class="mt-5 text-xl font-semibold">4 sadržajne jedinice</p>
                    <ul class="mt-3 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>4 standardne objave</li>
                        <li>1 društvena mreža</li>
                        <li>Grafički dizajn</li>
                        <li>Pisanje tekstova</li>
                        <li>Planiranje i objavljivanje sadržaja</li>
                    </ul>
                </article>
                <article class="rounded-2xl bg-white p-6">
                    <h3 class="font-heading text-xl leading-relaxed">Poslovni paket</h3>
                    <p class="mt-4 text-primary">
                        <strong class="whitespace-nowrap text-4xl">400 KM</strong>
                        <span class="font-semibold">mjesečno</span>
                    </p>
                    <p class="mt-4">Za poslovne subjekte koji žele redovnu profesionalnu komunikaciju.</p>
                    <p class="mt-5 text-xl font-semibold">12 sadržajnih jedinica</p>
                    <ul class="mt-3 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>8 standardnih objava</li>
                        <li>4 story objave</li>
                        <li>Do 2 društvene mreže</li>
                        <li>Grafički dizajn i pisanje tekstova</li>
                        <li>Mjesečni plan sadržaja</li>
                        <li>Objavljivanje sadržaja</li>
                        <li>Osnovni mjesečni izvještaj</li>
                    </ul>
                </article>
                <article class="rounded-2xl bg-white p-6">
                    <h3 class="font-heading text-xl leading-relaxed">Napredni paket</h3>
                    <p class="mt-4 text-primary">
                        <strong class="whitespace-nowrap text-4xl">600 KM</strong>
                        <span class="font-semibold">mjesečno</span>
                    </p>
                    <p class="mt-4">Za brendove kojima su društvene mreže važan komunikacijski kanal.</p>
                    <p class="mt-5 text-xl font-semibold">20 sadržajnih jedinica</p>
                    <ul class="mt-3 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>10 standardnih objava</li>
                        <li>2 reels videa</li>
                        <li>8 story objava</li>
                        <li>Do 2 društvene mreže</li>
                        <li>Grafički dizajn i pisanje tekstova</li>
                        <li>Mjesečni plan sadržaja</li>
                        <li>Objavljivanje sadržaja</li>
                        <li>Osnovno moderiranje komentara</li>
                        <li>Mjesečni analitički izvještaj</li>
                    </ul>
                </article>
                <article class="rounded-2xl bg-white p-6">
                    <h3 class="font-heading text-xl leading-relaxed">Premium paket</h3>
                    <p class="mt-4 text-primary">
                        <strong class="whitespace-nowrap text-4xl">800 KM</strong>
                        <span class="font-semibold">mjesečno</span>
                    </p>
                    <p class="mt-4">Za poslovne subjekte kojima je potrebno intenzivnije upravljanje komunikacijom.</p>
                    <p class="mt-5 text-xl font-semibold">28 sadržajnih jedinica</p>
                    <ul class="mt-3 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>12 standardnih objava</li>
                        <li>4 reels videa</li>
                        <li>12 story objava</li>
                        <li>Do 3 društvene mreže</li>
                        <li>Grafički dizajn i pisanje tekstova</li>
                        <li>Strategija i mjesečni plan sadržaja</li>
                        <li>Objavljivanje sadržaja</li>
                        <li>Moderiranje komentara i poruka</li>
                        <li>Detaljan mjesečni izvještaj</li>
                        <li>Mjesečne konsultacije</li>
                    </ul>
                </article>
            </div>
            <h3 class="mt-10 font-heading text-xl leading-relaxed">Kako računamo sadržaj?</h3>
            <div class="mt-5 grid gap-6 lg:grid-cols-2 lg:gap-16">
                <div>
                    <p>Svaku kreiranu sadržajnu jedinicu računamo jednom. Objavljujemo je na svim ugovorenim platformama koje podržavaju njen format. Uključene su razumne prilagodbe formata, dimenzija, teksta, hashtagova i poveznica.</p>
                    <p class="mt-4">Reels videe izrađujemo iz dostavljenih materijala, osim ako je produkcija zasebno ugovorena. Zaseban originalni sadržaj za pojedinačne platforme ugovaramo dodatno.</p>
                    <p class="mt-4">Raspodjelu formata možemo prilagoditi vašim potrebama uz zadržavanje ugovorenog obima rada i zahtjevnosti produkcije.</p>
                </div>
                <div class="rounded-2xl bg-white p-6">
                    <h4 class="text-xl font-semibold">Napredni paket za Facebook i Instagram</h4>
                    <ul class="mt-4 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>Na Facebooku objavljujemo 10 standardnih objava, 2 reels videa i 8 story objava.</li>
                        <li>Na Instagramu objavljujemo istih 10 standardnih objava, 2 reels videa i 8 story objava.</li>
                    </ul>
                    <p class="mt-5 font-semibold text-primary">20 kreiranih sadržajnih jedinica i 40 pojedinačnih objavljivanja.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Šta obuhvata naša usluga?</h2>
        <p class="mt-5">Obim aktivnosti zavisi od odabranog paketa.</p>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            'Planiranje komunikacije' => 'Teme i ritam prema poslovnim potrebama.',
            'Grafički dizajn' => 'Vizuali usklađeni s identitetom brenda.',
            'Pisanje tekstova' => 'Jasne poruke prilagođene publici i platformi.',
            'Objavljivanje' => 'Priprema formata, zakazivanje i distribucija.',
            'Moderiranje' => 'Osnovna komunikacija u ugovorenom obimu.',
            'Analitika' => 'Pregled dostupnih pokazatelja i preporuke prema paketu.',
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
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Sadržaj prilagođen identitetu vašeg brenda</h2>
            <p class="mt-5 max-w-4xl">Različite djelatnosti zahtijevaju različite vizuelne pristupe. Primjeri sadržaja iz našeg rada prikazuju turističku promociju, informativnu komunikaciju i promociju događaja.</p>
            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <figure>
                    <img src="{{ asset('images/services/social-media-tzh-01.webp') }}" width="720" height="900"
                        loading="lazy" alt="Panorama Mostara na najavi sajma Hercegovina u Kragujevcu" class="h-auto w-full object-contain">
                    <figcaption class="mt-4">
                        <span class="block text-xl font-semibold">Turistička zajednica HNK/Ž</span>
                        Hercegovina u Kragujevcu
                    </figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/services/social-media-tzh-02.webp') }}" width="720" height="900"
                        loading="lazy" alt="Konji pod planinom na objavi o snimanju dokumentarno-turističkog filma" class="h-auto w-full object-contain">
                    <figcaption class="mt-4">
                        <span class="block text-xl font-semibold">Turistička zajednica HNK/Ž</span>
                        Rumunska državna televizija u Hercegovini
                    </figcaption>
                </figure>
                <figure>
                    <img src="{{ asset('images/services/social-media-swiss-01.webp') }}" width="720" height="900"
                        loading="lazy" alt="Plakat za večer muzike uživo s gitaristom i pjevačicom u Hotelu Swiss Plus" class="h-auto w-full object-contain">
                    <figcaption class="mt-4">
                        <span class="block text-xl font-semibold">Hotel Swiss Plus Bihać</span>
                        Promocija muzičkog događaja
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Kako izgleda saradnja?</h2>
        <ol class="mt-10 grid gap-8 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            'Analiza' => 'Upoznajemo poslovanje, publiku, postojeće kanale i ciljeve.',
            'Planiranje' => 'Dogovaramo paket, teme, formate i materijale.',
            'Realizacija' => 'Pripremamo sadržaj, usaglašavamo ga s klijentom i objavljujemo.',
            'Evaluacija' => 'Pregledamo saradnju i prema ugovorenom paketu analiziramo pokazatelje i prilagođavamo plan.',
        ] as $heading => $text)
            <li>
                <span aria-hidden="true" class="font-heading text-4xl text-primary">0{{ $loop->iteration }}</span>
                <h3 class="mt-4 text-xl font-semibold">{{ $heading }}</h3>
                <p class="mt-2">{{ $text }}</p>
            </li>
        @endforeach
        </ol>
    </section>

    <div class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid gap-10 lg:grid-cols-2 lg:gap-16">
            <section>
                <h2 class="font-heading text-2xl leading-snug md:text-3xl">Dodatne usluge</h2>
                <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                    <li>Foto i video produkcija na lokaciji, putni troškovi i zahtjevnija video produkcija ugovaraju se zasebno.</li>
                    <li>Upravljanje plaćenim kampanjama i budžet za oglašavanje nisu uključeni.</li>
                    <li>Izradu logotipa i kompletnog vizuelnog identiteta ugovaramo zasebno.</li>
                    <li>Posebne kampanje, nagradne igre, praćenje događaja uživo i lansiranja procjenjuju se zasebno.</li>
                </ul>
            </section>
            <section>
                <h2 class="font-heading text-2xl leading-snug md:text-3xl">Uslovi saradnje</h2>
                <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                    <li>Cijene se odnose na jedan poslovni subjekt odnosno brend.</li>
                    <li>Klijent osigurava potrebne informacije i materijale, osim kada je produkcija zasebno ugovorena.</li>
                    <li>Jedna runda korekcija po sadržajnoj jedinici je uključena.</li>
                    <li>Moderiranje se obavlja u radnom vremenu u ugovorenom obimu. Ne uključuje dostupnost 24/7 niti preuzimanje korisničke službe.</li>
                    <li>Dodatni rad zahtijeva prethodni dogovor i odobrenje klijenta.</li>
                    <li>Novi paketi ne mijenjaju postojeće ugovore.</li>
                    <li>Ne garantujemo rast broja pratitelja, dosega, angažmana ili prodaje. Rezultati zavise od publike, tržišta i platformi.</li>
                </ul>
            </section>
        </div>
    </div>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Česta pitanja</h2>
        <div class="mt-10 space-y-4">
        @foreach ([
            'Koliko košta vođenje društvenih mreža?' => 'Paketi počinju od 200 KM mjesečno. Poslovni iznosi 400 KM, Napredni 600 KM, a Premium 800 KM. Dodatne aktivnosti ugovaraju se zasebno.',
            'Kako se računa broj objava na više mreža?' => 'Kreirani sadržaj objavljujemo na svim ugovorenim platformama koje podržavaju format. Broj jedinica se ne dijeli između mreža. Zaseban originalni sadržaj ugovara se dodatno.',
            'Koje društvene mreže možete voditi?' => 'Platforme dogovaramo prema potrebama poslovanja, npr. Facebook, Instagram i LinkedIn, unutar broja mreža iz paketa. Formati se prilagođavaju mogućnostima platforme.',
            'Da li je plaćeno oglašavanje uključeno?' => 'Ne. Upravljanje kampanjama i budžet za oglase ugovaraju se zasebno.',
            'Da li kreirate fotografije i video sadržaj?' => 'Redovni dizajn i ugovoreni reels iz dostavljenih materijala su uključeni. Terensko fotografisanje, snimanje i zahtjevnija produkcija ugovaraju se zasebno.',
            'Da li odgovarate na komentare i poruke?' => 'Napredni paket uključuje osnovno moderiranje komentara, a Premium i moderiranje poruka, u radnom vremenu i dogovorenom obimu. Korisnička služba nije uključena.',
            'Mogu li prilagoditi paket?' => 'Da, raspodjelu formata možemo prilagoditi dogovorom unutar ugovorenog obima rada, prema zahtjevnosti produkcije.',
            'Garantujete li rast pratitelja ili prodaje?' => 'Ne. Planiramo i realiziramo ugovoreni sadržaj, ali rezultati zavise od brojnih faktora izvan naše kontrole.',
        ] as $heading => $text)
            <details class="group rounded-2xl bg-secondary">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded-2xl p-6 text-xl font-semibold focus-visible:outline-2 focus-visible:outline-primary">
                    {{ $heading }}
                    <span aria-hidden="true" class="text-2xl text-primary group-open:hidden">+</span>
                    <span aria-hidden="true" class="hidden text-2xl text-primary group-open:block">−</span>
                </summary>
                <p class="max-w-5xl px-6 pb-6">{{ $text }}</p>
            </details>
        @endforeach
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

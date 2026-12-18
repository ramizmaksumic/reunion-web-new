@extends('layouts.site')

@section('title', 'Izrada web shopa u BiH | WooCommerce i Laravel | Reunion')
@section('meta_description', 'Izrada web shopa s custom dizajnom u BiH. WooCommerce web shopovi od 2.500 KM, a prilagođeni Laravel e-commerce sistemi prema individualnoj procjeni.')
@section('og_title', 'Izrada web shopa u BiH | WooCommerce i Laravel | Reunion')
@section('og_description', 'Izrada web shopa s custom dizajnom u BiH. WooCommerce web shopovi od 2.500 KM, a prilagođeni Laravel e-commerce sistemi prema individualnoj procjeni.')
@section('og_image', asset('images/services/web-shop-og.jpg'))

@section('content')
<x-page-hero-section title="Izrada web shopa"
    description="Razvijamo online trgovine prilagođene vašim proizvodima, kupcima i poslovnim procesima. Od profesionalnih WooCommerce web shopova do potpuno prilagođenih e-commerce sistema." />

<div class="font-body text-lg leading-relaxed [overflow-wrap:anywhere]">
    <div class="bg-secondary">
        <div class="mx-auto flex max-w-screen-2xl flex-col gap-4 px-5 py-8 text-center text-xl font-semibold md:flex-row md:items-center md:justify-between md:px-16 md:text-left md:text-2xl">
            <p>Custom dizajn. Fleksibilan razvoj.</p>
            <p class="text-primary">WooCommerce web shop od <span class="whitespace-nowrap">2.500 KM</span></p>
        </div>
    </div>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
        <img src="{{ asset('images/services/web-shop-intro.webp') }}" width="1200" height="800"
            alt="Web shop KS Parfemi na ekranu laptopa" class="h-auto w-full rounded-2xl">
        <div>
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Web shop kao dio vašeg poslovanja</h2>
            <p class="mt-5">Kvalitetan web shop nije samo digitalni katalog proizvoda. To je prodajni kanal koji treba biti usklađen s načinom na koji poslujete, upravljate proizvodima, komunicirate s kupcima i obrađujete narudžbe.</p>
            <p class="mt-5">Svakom projektu pristupamo individualno, analizirajući poslovne ciljeve, strukturu proizvoda, ciljnu publiku i potrebne funkcionalnosti.</p>
            <p class="mt-5">Dizajn svakog web shopa razvijamo od početka, bez oslanjanja na gotove vizualne predloške. Na taj način gradimo prepoznatljivo korisničko iskustvo usklađeno s vašim brendom.</p>
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Tehnologija prilagođena vašem poslovanju</h2>
            <p class="mt-5 max-w-4xl">Ne postoji jedno tehnološko rješenje koje odgovara svakom poslovnom modelu. Odabir platforme zavisi od vaših trenutnih potreba, kompleksnosti poslovanja i planova za budući razvoj.</p>
            <div class="mt-10 grid gap-6 md:grid-cols-2">
                <article class="rounded-2xl bg-white p-6 lg:p-10">
                    <h3 class="font-heading text-xl leading-relaxed text-primary xl:text-2xl">WooCommerce web shopovi</h3>
                    <p class="mt-4">Fleksibilno i provjereno rješenje za kompanije koje žele profesionalnu online trgovinu uz jednostavno upravljanje proizvodima, sadržajem i narudžbama.</p>
                    <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>Individualno razvijen dizajn</li>
                        <li>Jednostavna administracija</li>
                        <li>Fleksibilno upravljanje proizvodima</li>
                        <li>Mogućnost integracije dodatnih funkcionalnosti</li>
                        <li>Proširivanje sistema prema potrebama poslovanja</li>
                    </ul>
                </article>
                <article class="rounded-2xl bg-white p-6 lg:p-10">
                    <h3 class="font-heading text-xl leading-relaxed text-primary xl:text-2xl">Custom e-commerce sistemi</h3>
                    <p class="mt-4">Za poslovne modele koji zahtijevaju specifične funkcionalnosti, razvijamo prilagođena e-commerce rješenja koristeći Laravel framework.</p>
                    <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>Prilagođena poslovna logika</li>
                        <li>Individualno projektovana arhitektura</li>
                        <li>Specifični prodajni procesi</li>
                        <li>Integracije s postojećim poslovnim sistemima</li>
                        <li>Mogućnost razvoja dodatnih modula</li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Šta može uključivati vaš web shop?</h2>
        <p class="mt-5 max-w-4xl">Funkcionalnosti definišemo prema potrebama konkretnog projekta, vrsti proizvoda i načinu poslovanja.
            Integracije zavise od tehničkih uslova i ugovorenog obima projekta. Početna cijena ne uključuje sve navedene funkcionalnosti.</p>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            'Upravljanje proizvodima' => 'Kategorije, atributi, varijacije proizvoda, cijene, akcije i dostupnost artikala.',
            'Pretraga i filtriranje' => 'Organizacija kataloga koja kupcima olakšava pronalazak odgovarajućih proizvoda.',
            'Plaćanje' => 'Plaćanje pouzećem i integracija podržanih sistema za online kartično plaćanje.',
            'Dostava' => 'Definisanje pravila, zona i troškova dostave te integracija s dostavnim službama prema mogućnostima njihovih sistema.',
            'Upravljanje narudžbama' => 'Pregled narudžbi, statusa, podataka o kupcima i obavijesti.',
            'Višejezičnost' => 'Prilagodba online trgovine različitim jezičkim tržištima.',
            'Poslovne integracije' => 'Povezivanje s ERP sistemima, skladišnim programima i drugim poslovnim rješenjima, zavisno od dostupnih integracijskih mogućnosti.',
            'Administracija i edukacija' => 'Edukacija vašeg tima za samostalno upravljanje proizvodima, sadržajem i svakodnevnim radom trgovine.',
        ] as $heading => $text)
            <div class="rounded-2xl bg-secondary p-6">
                <h3 class="text-xl font-semibold">{{ $heading }}</h3>
                <p class="mt-3">{{ $text }}</p>
            </div>
        @endforeach
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
            <div>
                <h2 class="font-heading text-2xl leading-snug md:text-3xl">Dizajn koji olakšava kupovinu</h2>
                <p class="mt-5">Vizualni identitet web shopa važan je za prepoznatljivost brenda, ali jednako je važno kako se korisnik snalazi unutar trgovine.</p>
                <p class="mt-5">Posebnu pažnju posvećujemo organizaciji proizvoda, navigaciji, mobilnom prikazu, prezentaciji informacija i jednostavnosti procesa kupovine.</p>
                <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>Custom UX/UI dizajn</li>
                        <li>Responzivna prilagodba svim uređajima</li>
                        <li>Jasna prezentacija proizvoda</li>
                        <li>Pregledna navigacija i struktura kategorija</li>
                        <li>Jednostavan proces naručivanja</li>
                        <li>Tehničke SEO osnove</li>
                        <li>Optimizacija performansi</li>
                    </ul>
                <p class="mt-5">Cilj je ukloniti nepotrebne prepreke između korisnika i njegove odluke o kupovini.</p>
            </div>
            <img src="{{ asset('images/services/web-shop-ux.webp') }}" width="1200" height="800" loading="lazy"
                alt="Prikaz trgovine KS Parfemi na laptopu i stranice proizvoda na telefonu" class="h-auto w-full rounded-2xl">
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Kako izgleda proces izrade web shopa?</h2>
        <ol class="mt-10 grid gap-8 sm:grid-cols-2 xl:grid-cols-5">
        @foreach ([
            'Analiza i planiranje' => 'Definišemo poslovne ciljeve, strukturu proizvoda, funkcionalnosti i odgovarajuće tehnološko rješenje.',
            'Dizajn' => 'Kreiramo individualni vizualni koncept i korisničko iskustvo prije početka razvoja.',
            'Razvoj' => 'Implementiramo odobreni dizajn, funkcionalnosti i ugovorene integracije.',
            'Testiranje' => 'Provjeravamo funkcionalnost trgovine, proces naručivanja, prikaz na različitim uređajima i implementirane integracije.',
            'Lansiranje i edukacija' => 'Pripremamo web shop za produkciju i educiramo vaš tim za samostalno upravljanje trgovinom.',
        ] as $heading => $text)
            <li>
                <span aria-hidden="true" class="font-heading text-4xl text-primary">0{{ $loop->iteration }}</span>
                <h3 class="mt-4 text-xl font-semibold">{{ $heading }}</h3>
                <p class="mt-2">{{ $text }}</p>
            </li>
        @endforeach
        </ol>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Odabrani e-commerce i komercijalni projekti</h2>
            <div class="mt-10 grid gap-6 md:grid-cols-2">
                <article class="rounded-2xl bg-white p-6 lg:p-8">
                    <img src="{{ asset('images/services/ks-parfemi.webp') }}" width="1200" height="720" loading="lazy"
                        alt="Početna stranica KS Parfemi s ponudom arapskih parfema" class="h-auto w-full rounded-2xl">
                    <h3 class="mt-6 font-heading text-xl leading-relaxed text-primary">KS Parfemi</h3>
                    <p class="mt-4">Online trgovina parfema s organizacijom kataloga prema karakteristikama proizvoda.</p>
                </article>
                <article class="rounded-2xl bg-white p-6 lg:p-8">
                    <img src="{{ asset('images/services/via-car-rental.webp') }}" width="1200" height="720" loading="lazy"
                        alt="Početna stranica Via Car Rental s obrascem za odabir termina najma vozila" class="h-auto w-full rounded-2xl">
                    <h3 class="mt-6 font-heading text-xl leading-relaxed text-primary">
                        <a href="{{ route('single-portfolio', 'via-car-rental') }}" class="underline underline-offset-4">Via Car Rental</a>
                    </h3>
                    <p class="mt-4">Specijalizirani digitalni sistem za predstavljanje vozila i rent-a-car usluga.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Razvoj ne završava lansiranjem</h2>
        <div class="mt-6 grid gap-6 lg:grid-cols-2 lg:gap-16">
            <p>Potrebe online trgovine mijenjaju se zajedno s poslovanjem. Novi proizvodi, integracije, tehnički zahtjevi i marketinške aktivnosti često zahtijevaju kontinuirano unapređivanje sistema.</p>
            <p>Nakon lansiranja nudimo mogućnost nastavka saradnje kroz tehničko održavanje, razvoj dodatnih funkcionalnosti, SEO optimizaciju i digitalno oglašavanje.</p>
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Česta pitanja o izradi web shopa</h2>
            <div class="mt-10 space-y-4">
            @foreach ([
                'Koliko košta izrada web shopa?' => 'Cijena izrade profesionalnog WooCommerce web shopa počinje od 2.500 KM. Konačna cijena zavisi od obima projekta, potrebnih funkcionalnosti, kompleksnosti dizajna i integracija. Custom e-commerce sistemi procjenjuju se individualno.',
                'Koliko traje izrada web shopa?' => 'Izrada standardnog WooCommerce web shopa u prosjeku traje od četiri do šest sedmica. Kompleksniji projekti mogu zahtijevati duži period realizacije, zavisno od funkcionalnosti, integracija i dostupnosti potrebnih materijala.',
                'Da li koristite gotove WordPress teme?' => 'Ne. Vizualni dizajn svakog web shopa razvijamo individualno, u skladu s identitetom brenda i potrebama projekta.',
                'Da li mogu samostalno dodavati proizvode?' => 'Da. Administracija web shopa omogućava upravljanje proizvodima, cijenama, sadržajem i narudžbama. Nakon realizacije projekta pružamo edukaciju za korištenje sistema.',
                'Da li je moguće integrisati online kartično plaćanje?' => 'Da. Moguće je integrisati podržane sisteme za online kartično plaćanje, poput Monrija. Realizacija zavisi od tehničkih i ugovornih uslova odabranog pružaoca usluge.',
                'Da li je moguće povezati web shop s postojećim ERP sistemom?' => 'Moguće je razviti integraciju s postojećim poslovnim ili skladišnim sistemom, nakon analize njegove tehničke dokumentacije i dostupnih mogućnosti povezivanja.',
                'Da li nudite održavanje web shopa?' => 'Da. Nakon lansiranja moguće je ugovoriti tehničko održavanje, podršku i daljnji razvoj web shopa.',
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
        <img src="{{ asset('images/certifikat.png') }}" alt="" loading="lazy" class="mx-auto mb-10 w-50">
        <h2 class="font-heading text-2xl md:text-3xl">Reunion web standard</h2>
        <p class="mx-auto mt-5 max-w-4xl">Reunion web standard je skup pravila po kojima radimo i koja su sastavni dokument
            prilikom potpisivanja svakog novog ugovora i poslovne saradnje. Time se obavezujemo da će usluga biti urađena po
            najvišim poslovnim standardima.</p>
        <p class="mt-5 font-bold">Reunion web standard ujedno služi i kao garancija za usluge Reunion web & marketing agencije.</p>
    </section>
</div>

<x-project-inquiry-cta />
@endsection

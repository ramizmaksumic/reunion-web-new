@extends('layouts.site')

@section('title', 'Održavanje web stranica od 50 KM | Reunion')
@section('meta_description', 'Profesionalno održavanje web stranica od 50 KM mjesečno. Sigurnosne kopije, ažuriranja, tehničke provjere i developerska podrška prema potrebi.')
@section('og_title', 'Održavanje web stranica od 50 KM | Reunion')
@section('og_description', 'Profesionalno održavanje web stranica od 50 KM mjesečno. Sigurnosne kopije, ažuriranja, tehničke provjere i developerska podrška prema potrebi.')
@section('og_image', asset('images/services/maintenance-og.jpg'))

@section('content')
<div class="[&_h1]:text-3xl min-[450px]:[&_h1]:text-4xl md:[&_h1]:text-7xl lg:[&_h1]:text-8xl">
    <x-page-hero-section title="Održavanje web stranica"
        description="Brinemo o tehničkoj ispravnosti, sigurnosti i kontinuiranom razvoju vaše web stranice." />
</div>

<div class="font-body text-lg leading-relaxed [overflow-wrap:anywhere]">
    <div class="bg-secondary">
        <div class="mx-auto flex max-w-screen-2xl flex-col gap-4 px-5 py-8 text-center text-xl font-semibold md:flex-row md:items-center md:justify-between md:px-16 md:text-left md:text-2xl">
            <p>Pouzdanost. Sigurnost. Kontinuitet.</p>
            <p class="text-primary">Od 50 KM mjesečno</p>
        </div>
    </div>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
        <img src="{{ asset('images/services/maintenance-intro.webp') }}" width="1440" height="760"
            alt="Ilustracija tehničkog održavanja s prikazom ažuriranja, sigurnosnih kopija i provjera na laptopu"
            class="h-auto w-full rounded-2xl">
        <div>
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Zašto je redovno održavanje važno?</h2>
            <p class="mt-5">Objava web stranice nije kraj njenog životnog ciklusa. Softver, dodaci i serversko okruženje se mijenjaju, a redovne tehničke provjere pomažu da se problemi otkriju prije nego što ozbiljnije utiču na poslovanje.</p>
            <p class="mt-5">Sigurnosne kopije, kontrolisana ažuriranja i provjera ključnih funkcionalnosti smanjuju rizik od gubitka podataka i prekida rada. Održavanje planiramo prema tehnologiji, namjeni i potrebama vaše stranice.</p>
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Paketi mjesečnog održavanja</h2>
            <p class="mt-5 max-w-4xl">Od osnovne tehničke brige do kontinuirane developerske podrške — odaberite model saradnje prema potrebama poslovanja. Cijene se odnose na jednu web stranicu.</p>
            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                <article class="rounded-2xl bg-white p-6 xl:p-8">
                    <h3 class="font-heading text-xl leading-relaxed">Osnovni paket</h3>
                    <p class="mt-4 text-primary">
                        <strong class="whitespace-nowrap text-4xl">50 KM</strong>
                        <span class="font-semibold">mjesečno</span>
                    </p>
                    <p class="mt-5">Za stranice kojima je potrebna redovna preventivna tehnička briga.</p>
                    <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>Jedna mjesečna sigurnosna kopija</li>
                        <li>Redovno ažuriranje sistema i dodataka</li>
                        <li>Provjera tehničke ispravnosti</li>
                        <li>Osnovna sigurnosna provjera</li>
                        <li>Obavijest o uočenim problemima</li>
                        <li>Developerske intervencije nisu uključene</li>
                    </ul>
                </article>
                <article class="rounded-2xl bg-white p-6 xl:p-8">
                    <h3 class="font-heading text-xl leading-relaxed">Poslovni paket</h3>
                    <p class="mt-4 text-primary">
                        <strong class="whitespace-nowrap text-4xl">100 KM</strong>
                        <span class="font-semibold">mjesečno</span>
                    </p>
                    <p class="mt-5">Za poslovne stranice kojima su potrebne i redovne manje izmjene.</p>
                    <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>Sve usluge Osnovnog paketa</li>
                        <li>Sedmične sigurnosne kopije umjesto mjesečnih</li>
                        <li>Do jednog sata developerskog rada mjesečno</li>
                        <li>Izmjene sadržaja unutar ugovorenog sata</li>
                        <li>Provjera performansi</li>
                        <li>Prioritetna podrška</li>
                    </ul>
                </article>
                <article class="rounded-2xl bg-white p-6 xl:p-8">
                    <h3 class="font-heading text-xl leading-relaxed">Napredni paket</h3>
                    <p class="mt-4 text-primary">
                        <strong class="whitespace-nowrap text-4xl">300 KM</strong>
                        <span class="font-semibold">mjesečno</span>
                    </p>
                    <p class="mt-5">Za poslovne stranice i sisteme kojima je potrebna aktivnija tehnička podrška.</p>
                    <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>Sve usluge Poslovnog paketa</li>
                        <li>Dnevne automatizirane sigurnosne kopije umjesto sedmičnih</li>
                        <li>Ukupno do 5 sati developerskog rada mjesečno</li>
                        <li>Praćenje dostupnosti stranice</li>
                        <li>Kontinuirana tehnička unapređenja unutar uključenih sati</li>
                        <li>Mjesečni izvještaj o aktivnostima</li>
                    </ul>
                </article>
            </div>
            <p class="mt-6 max-w-5xl">Učestalost automatiziranih kopija i mogućnost monitoringa potvrđujemo nakon tehničke procjene hosting okruženja. Prioritetna podrška ne podrazumijeva dostupnost 24/7 niti garantovano vrijeme odziva.</p>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Šta obuhvata održavanje web stranica?</h2>
        <p class="mt-5">Obim i učestalost aktivnosti zavise od ugovorenog paketa.</p>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            'Sigurnosne kopije' => 'Izrada kopija datoteka i baze podataka, gdje je primjenjivo, prema ugovorenoj učestalosti.',
            'Ažuriranja' => 'Kontrolisana ažuriranja sistema, tema i dodataka prema kompatibilnosti i tehničkim uslovima.',
            'Tehničke i sigurnosne provjere' => 'Provjera ključnih funkcionalnosti i uočljivih tehničkih ili sigurnosnih problema.',
            'Performanse' => 'Provjera brzine i tehničkih uslova rada te preporuke za unapređenja u okviru odgovarajućeg paketa.',
            'Izmjene sadržaja' => 'Manje izmjene postojećih tekstova, slika i drugih elemenata unutar ugovorenih developerskih sati.',
            'Developerska podrška' => 'Dijagnostika, manje tehničke intervencije i unapređenja prema ugovorenom obimu rada.',
        ] as $heading => $text)
            <div class="rounded-2xl bg-secondary p-6">
                <h3 class="text-xl font-semibold">{{ $heading }}</h3>
                <p class="mt-3">{{ $text }}</p>
            </div>
        @endforeach
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid items-center gap-8 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <h2 class="font-heading text-2xl leading-snug md:text-3xl">Trebate developera za jednokratnu intervenciju?</h2>
                <p class="mt-5">Bez obaveznog mjesečnog ugovora možete naručiti izmjene sadržaja, otklanjanje tehničkih grešaka, konfiguraciju dodataka, prilagodbe dizajna i manje funkcionalne nadogradnje.</p>
                <p class="mt-5">Minimalna obračunska jedinica je jedan sat. Kompleksni custom razvoj i hitne intervencije procjenjujemo individualno. Dodatni rad započinjemo nakon dogovora o obimu i cijeni.</p>
            </div>
            <p class="text-4xl font-bold text-primary lg:text-center xl:text-5xl">40 KM / sat</p>
        </div>
    </section>

    <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid gap-10 lg:grid-cols-2 lg:gap-16">
        <section>
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Održavamo i stranice koje nismo razvijali</h2>
            <p class="mt-5">Radimo s WordPress, WooCommerce i Laravel projektima prema inicijalnoj tehničkoj procjeni. Prije preuzimanja održavanja provjeravamo stanje sistema, pristupe, verzije softvera i hosting okruženje. Ako su potrebne prethodne sanacije ili veće nadogradnje, predlažemo ih zasebno.</p>
        </section>
        <section>
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Uslovi saradnje</h2>
            <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                <li>Cijene paketa odnose se na jednu web stranicu mjesečno.</li>
                <li>Neiskorišteni developerski sati ne prenose se u naredni mjesec.</li>
                <li>Dodatni rad obračunava se po dogovorenoj satnici uz prethodno odobrenje klijenta.</li>
                <li>Hosting, domene i komercijalne licence nisu uključeni.</li>
                <li>Sanacija prethodno postojećih problema i kompromitiranih stranica ugovara se zasebno.</li>
                <li>SEO optimizacija je zasebna usluga.</li>
                <li>Dostupnost automatiziranih kopija i monitoringa zavisi od tehničkih mogućnosti hostinga.</li>
                <li>Novi paketi ne mijenjaju postojeće ugovore.</li>
            </ul>
        </section>
    </div>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Česta pitanja o održavanju web stranica</h2>
            <div class="mt-10 space-y-4">
            @foreach ([
                'Koliko košta održavanje web stranice?' => 'Osnovni paket iznosi 50 KM mjesečno, Poslovni 100 KM, a Napredni 300 KM po stranici. Za kompleksnije sisteme obim saradnje utvrđujemo nakon tehničke procjene.',
                'Morate li vi biti autor moje web stranice?' => 'Ne. Možemo preuzeti održavanje postojećih stranica nakon provjere tehnologije, pristupa i tehničkog stanja.',
                'Šta ako ažuriranje izazove problem?' => 'Procjenjujemo uzrok i mogućnost sigurnog povratka na prethodno stanje. Obim potrebne sanacije zavisi od problema i ugovorenog paketa. Dodatne radove dogovaramo prije realizacije.',
                'Da li održavanje uključuje izmjene sadržaja?' => 'Poslovni paket uključuje jedan, a Napredni ukupno pet sati developerskog rada mjesečno. Izmjene sadržaja koriste taj fond sati. U Osnovnom paketu intervencije se ugovaraju dodatno.',
                'Da li održavate web shopove?' => 'Da, prema tehničkoj procjeni. Učestalost kopija i način ažuriranja prilagođavamo potrebama trgovine i riziku gubitka novih narudžbi.',
                'Da li održavanje uključuje SEO optimizaciju?' => 'Ne. Tehničko održavanje i SEO optimizacija su zasebne usluge koje je moguće kombinovati.',
                'Mogu li ugovoriti samo jednokratnu intervenciju?' => 'Da. Standardne developerske intervencije iznose 40 KM po satu, uz minimalni obračun jednog sata. Kompleksne i hitne intervencije procjenjujemo zasebno.',
                'Prenose li se neiskorišteni sati u naredni mjesec?' => 'Ne. Uključeni sati namijenjeni su radu tokom ugovorenog mjeseca.',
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

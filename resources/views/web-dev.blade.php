@extends('layouts.site')

@section('title', 'Izrada web aplikacija u BiH | Custom razvoj | Reunion')
@section('meta_description', 'Razvijamo prilagođene web aplikacije, rezervacijske sisteme i poslovne platforme za digitalizaciju i automatizaciju poslovanja u BiH.')
@section('og_title', 'Izrada web aplikacija u BiH | Custom razvoj | Reunion')
@section('og_description', 'Razvijamo prilagođene web aplikacije, rezervacijske sisteme i poslovne platforme za digitalizaciju i automatizaciju poslovanja u BiH.')
@section('og_image', asset('images/services/web-applications-og.jpg'))

@section('content')
<div class="[&_h1]:text-4xl min-[450px]:[&_h1]:text-5xl md:[&_h1]:text-7xl lg:[&_h1]:text-8xl">
    <x-page-hero-section title="Izrada web aplikacija"
        description="Razvijamo prilagođene digitalne sisteme koji pojednostavljuju poslovne procese, povezuju podatke i omogućavaju dalji razvoj poslovanja." />
</div>

<div class="font-body text-lg leading-relaxed [overflow-wrap:anywhere]">
    <div class="bg-secondary">
        <div class="mx-auto flex max-w-screen-2xl flex-col gap-4 px-5 py-8 text-center text-xl font-semibold md:flex-row md:items-center md:justify-between md:px-16 md:text-left md:text-2xl">
            <p>Poslovna logika. Automatizacija. Custom razvoj.</p>
            <p class="text-primary">Individualna ponuda</p>
        </div>
    </div>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
        <figure>
            <img src="{{ asset('images/services/web-applications-intro.webp') }}" width="1344" height="756" loading="eager"
                alt="Panel za događaje, Reunion Audit i pretraga smještaja BookingBiH" class="h-auto w-full rounded-2xl">
            <figcaption class="mt-3 text-base">Ilustrativni prikazi aplikacija s demonstracijskim podacima.</figcaption>
        </figure>
        <div>
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Više od klasične web stranice</h2>
            <p class="mt-5">Za razliku od <a class="font-semibold text-primary underline underline-offset-4" href="{{ route('web-design') }}">klasične web stranice</a>, web aplikacija nije samo mjesto na kojem predstavljate svoje poslovanje. Ona je alat kojim upravljate poslovnim procesima, korisnicima, rezervacijama i podacima.</p>
            <p class="mt-5">U Reunionu razvijamo aplikacije prema stvarnim potrebama poslovanja. Prije početka razvoja analiziramo postojeće procese, definišemo funkcionalnosti i planiramo arhitekturu sistema. Cilj je da tehnologija odgovara vašem načinu rada, a ne obrnuto.</p>
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Koje web aplikacije razvijamo?</h2>
            <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ([
                    'Rezervacijski sistemi' => 'Upravljanje terminima, stolovima, smještajem i raspoloživošću.',
                    'Interne poslovne aplikacije' => 'Digitalizacija evidencija, zadataka i svakodnevnih operacija.',
                    'Administratorski paneli' => 'Centralizovano upravljanje sadržajem, korisnicima i podacima.',
                    'Digitalne platforme' => 'Sistemi s različitim korisničkim ulogama, pretragom i poslovnim pravilima.',
                    'E-commerce sistemi' => 'Prilagođeni prodajni procesi, katalozi i integracije.',
                    'SaaS i MVP razvoj' => 'Početne funkcionalne verzije proizvoda s planom daljeg razvoja.',
                ] as $heading => $text)
                    <div class="flex flex-col rounded-2xl p-6 bg-white">
                        <h3 class="text-xl font-semibold">{{ $heading }}</h3>
                        <p class="mt-3">{{ $text }}</p>
                        @if ($heading === 'E-commerce sistemi')
                            <p class="mt-3"><a class="font-semibold text-primary underline underline-offset-4" href="{{ route('web-shop') }}">Izrada web shopa</a></p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Modeli razvoja</h2>
        <div class="mt-10 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                'MVP — prva funkcionalna verzija' => 'Za provjeru poslovne ideje uz jasno definisane ključne funkcionalnosti.',
                'Poslovna web aplikacija' => 'Za digitalizaciju konkretnog poslovnog procesa, s korisničkim ulogama, administracijom i izvještajima prema potrebama.',
                'Kompleksna digitalna platforma' => 'Za sisteme s više modula, integracijama i složenijom poslovnom logikom. Razvoj se može planirati kroz faze.',
            ] as $heading => $text)
                <div class="flex flex-col rounded-2xl p-6 bg-secondary">
                    <h3 class="text-xl font-semibold">{{ $heading }}</h3>
                    <p class="mt-3">{{ $text }}</p>
                    <p class="mt-auto pt-6 font-semibold text-primary">Individualna ponuda</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Tehnologije i arhitektura</h2>
            <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ([
                    'Laravel i PHP' => 'Serverska logika, autentifikacija i poslovna pravila.',
                    'Livewire i Alpine.js' => 'Interaktivni korisnički interfejsi.',
                    'Tailwind CSS' => 'Prilagođen, responzivan dizajn.',
                    'MySQL' => 'Strukturirano upravljanje podacima.',
                ] as $heading => $text)
                    <div class="flex flex-col rounded-2xl p-6 bg-white">
                        <h3 class="text-xl font-semibold">{{ $heading }}</h3>
                        <p class="mt-3">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
            <p class="mt-6 max-w-4xl">Tehnologije biramo prema zahtjevima projekta. Integracije s drugim sistemima planiramo prema dostupnosti njihovih API-ja i tehničkim uslovima.</p>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Šta obuhvata razvoj?</h2>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                'Analiza zahtjeva i poslovnih procesa',
                'UX/UI dizajn i korisnički tokovi',
                'Frontend i backend razvoj',
                'Modeliranje baze podataka',
                'Autentifikacija i kontrola pristupa prema ulogama',
                'Integracije i automatizacija prema dogovorenom obimu',
                'Funkcionalno testiranje i osnovne sigurnosne provjere',
                'Priprema za produkciju, primopredaja i obuka prema ugovoru',
            ] as $text)
                <div class="flex flex-col rounded-2xl p-6 bg-secondary">
                    <p class="font-semibold">{{ $text }}</p>
                </div>
            @endforeach
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Kako izgleda proces razvoja?</h2>
            <ol class="mt-10 grid gap-5 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-6">
                @foreach ([
                    'Analiza' => 'Razumijevanje problema, korisnika i ciljeva.',
                    'Specifikacija' => 'Funkcionalnosti, obim, procjena i faze.',
                    'Dizajn' => 'Struktura, korisnički tokovi i interfejs.',
                    'Razvoj' => 'Implementacija i provjere po modulima.',
                    'Testiranje' => 'Provjera dogovorenih scenarija i korekcije.',
                    'Lansiranje' => 'Objava, primopredaja i dogovor o daljoj podršci.',
                ] as $heading => $text)
                    <li>
                        <span aria-hidden="true" class="font-heading text-4xl text-primary">0{{ $loop->iteration }}</span>
                        <h3 class="mt-4 text-xl font-semibold">{{ $heading }}</h3>
                        <p class="mt-3">{{ $text }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Odabrani projekti</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <article class="flex flex-col rounded-2xl bg-secondary p-6">
                <img src="{{ asset('images/services/nova-prica-app.webp') }}" width="960" height="540" loading="lazy"
                    alt="Nova priča – stranica za goste i administracija događaja" class="h-auto w-full rounded-xl">
                <h3 class="mt-6 font-heading text-xl leading-relaxed text-primary">Gastro Pub Nova priča</h3>
                <p class="mt-2 font-semibold">Klijentski projekt</p>
                <p class="mt-4">Web aplikacija za rezervacije stolova i upravljanje događajima. Javni dio namijenjen gostima povezan je s administratorskim panelom za upravljanje sadržajem i rezervacijama.</p>
                <p class="mt-auto pt-5 text-base italic">Ilustrativni prikaz korisničkog i administratorskog interfejsa s prikrivenim podacima.</p>
            </article>
            <article class="flex flex-col rounded-2xl bg-secondary p-6">
                <img src="{{ asset('images/services/booking-bih-app.webp') }}" width="960" height="540" loading="lazy"
                    alt="BookingBiH – pretraga smještaja i panel za iznajmljivače" class="h-auto w-full rounded-xl">
                <h3 class="mt-6 font-heading text-xl leading-relaxed text-primary">BookingBiH</h3>
                <p class="mt-2 font-semibold">Interni razvojni projekt</p>
                <p class="mt-4">Razvoj platforme za pretragu smještaja i upravljanje objektima i rezervacijama kroz korisnički panel.</p>
                <p class="mt-auto pt-5 text-base italic">Ilustrativni prikaz razvojne verzije platforme s demonstracijskim podacima.</p>
            </article>
            <article class="flex flex-col rounded-2xl bg-secondary p-6">
                <img src="{{ asset('images/services/reunion-audit-app.webp') }}" width="960" height="540" loading="lazy"
                    alt="Reunion Audit – demonstracijski izvještaj i pregled analiza" class="h-auto w-full rounded-xl">
                <h3 class="mt-6 font-heading text-xl leading-relaxed text-primary">Reunion Audit</h3>
                <p class="mt-2 font-semibold">Vlastita aplikacija Reuniona</p>
                <p class="mt-4">Aplikacija za strukturiranu analizu digitalnog poslovanja prema metodologiji Reunion Digital Standard. Obuhvata digitalnu prisutnost, korisničko iskustvo i konverzije, digitalnu efikasnost i automatizaciju te marketing i rast.</p>
                <p class="mt-auto pt-5 text-base italic">Ilustrativni prikaz aplikacije s demonstracijskim podacima.</p>
            </article>
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid gap-10 lg:grid-cols-2">
            <div>
                <h2 class="font-heading text-2xl leading-snug md:text-3xl">Koliko košta izrada web aplikacije?</h2>
                <p class="mt-5">Cijenu određujemo nakon analize zahtjeva. Na procjenu utiču broj i složenost funkcionalnosti, korisničke uloge, integracije, obrada podataka, sigurnosni zahtjevi i obim testiranja. Prije početka rada definišemo obim, cijenu i plan realizacije. Kod većih projekata moguće je ugovoriti razvoj kroz faze.</p>
            </div>
            <div>
                <h2 class="font-heading text-2xl leading-snug md:text-3xl">Koliko traje razvoj?</h2>
                <p class="mt-5">Jednostavnije aplikacije okvirno 4–6 sedmica, srednje složeni sistemi 8–12 sedmica, a kompleksne platforme tri mjeseca ili duže. Rokovi su orijentacioni i potvrđuju se nakon specifikacije, uzimajući u obzir integracije i dostupnost materijala i povratnih informacija.</p>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Vlasništvo, garancija i podrška</h2>
        <div class="mt-10 grid gap-6 lg:grid-cols-3">
            <div class="rounded-2xl bg-secondary p-6">
                <h3 class="text-xl font-semibold">Vlasništvo</h3>
                <p class="mt-3">Nakon završetka i izmirenja ugovorenih obaveza klijent dobija ugovorena prava nad namjenski razvijenim rješenjem i pristup dogovorenim isporukama. Licence i komponente trećih strana ostaju pod svojim uslovima.</p>
            </div>
            <div class="rounded-2xl bg-secondary p-6">
                <h3 class="text-xl font-semibold">Tehnička garancija</h3>
                <p class="mt-3">Trajanje i obim tehničke garancije za greške u isporučenim funkcionalnostima definišemo ugovorom.</p>
            </div>
            <div class="rounded-2xl bg-secondary p-6">
                <h3 class="text-xl font-semibold">Sloboda izbora</h3>
                <p class="mt-3">Nastavak saradnje nije obavezan. Hosting, nove funkcionalnosti i dugoročna podrška ugovaraju se zasebno.</p>
                <p class="mt-3"><a class="font-semibold text-primary underline underline-offset-4" href="{{ route('website-maintenance') }}">Održavanje web stranica</a> i aplikacija procjenjujemo pojedinačno.</p>
            </div>
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Česta pitanja</h2>
            <div class="mt-10 space-y-4">
                @foreach ([
                    'Koliko košta izrada web aplikacije?' => 'Svaki projekt procjenjujemo pojedinačno nakon definisanja funkcionalnosti, integracija i tehničkih zahtjeva.',
                    'Koja je razlika između web stranice i web aplikacije?' => 'Web stranica prvenstveno predstavlja informacije, dok web aplikacija omogućava interakciju s podacima i izvršavanje poslovnih procesa. Granica zavisi od funkcionalnosti.',
                    'Možemo li prvo razviti MVP?' => 'Da. Možemo definisati osnovne funkcionalnosti i planirati kasnije nadogradnje.',
                    'Može li se aplikacija povezati s postojećim sistemom?' => 'Da, kada postoje odgovarajući tehnički uslovi, pristupi i dokumentacija. Integracije procjenjujemo pojedinačno.',
                    'Može li se koristiti na mobilnom telefonu?' => 'Web interfejs prilagođavamo dogovorenim uređajima. Native mobilne aplikacije nisu automatski dio ponude.',
                    'Da li dobijam vlasništvo nad aplikacijom?' => 'Da, u skladu s ugovorom i nakon izmirenja obaveza, uz poštovanje licenci trećih strana.',
                    'Da li pružate podršku nakon lansiranja?' => 'Da, održavanje i dalji razvoj možemo ugovoriti zasebno.',
                    'Koliko traje izrada web aplikacije?' => 'Zavisi od složenosti. Precizniji rok određujemo nakon analize i specifikacije.',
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

@extends('layouts.site')

@section('title', 'SEO optimizacija u BiH | SEO agencija Reunion')
@section('meta_description', 'SEO audit, tehnička i on-page SEO optimizacija web stranica i web shopova. Jednokratna ili mjesečna saradnja prema potrebama vašeg poslovanja.')
@section('og_title', 'SEO optimizacija u BiH | SEO agencija Reunion')
@section('og_description', 'SEO audit, tehnička i on-page SEO optimizacija web stranica i web shopova. Jednokratna ili mjesečna saradnja prema potrebama vašeg poslovanja.')
@section('og_image', asset('images/services/seo-og.jpg'))

@section('content')
<div class="[&_h1]:text-3xl min-[450px]:[&_h1]:text-4xl md:[&_h1]:text-7xl lg:[&_h1]:text-8xl">
    <x-page-hero-section title="SEO optimizacija"
        description="Razvijamo organsku vidljivost vašeg poslovanja kroz tehničku i sadržajnu optimizaciju web stranica, istraživanje tržišta i odluke zasnovane na podacima." />
</div>

<div class="font-body text-lg leading-relaxed [overflow-wrap:anywhere]">
    <div class="bg-secondary">
        <div class="mx-auto flex max-w-screen-2xl flex-col gap-4 px-5 py-8 text-center text-xl font-semibold md:flex-row md:items-center md:justify-between md:px-16 md:text-left md:text-2xl">
            <p>Analiza. Strategija. Implementacija. Mjerenje.</p>
            <p class="text-primary">SEO saradnja prema potrebama vašeg poslovanja.</p>
        </div>
    </div>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
        <figure>
            <img src="{{ asset('images/services/seo-intro.webp') }}" width="1440" height="760"
                alt="Grafikon klikova i prikaza za reunionagencija.com u Google Search Console" class="h-auto w-full rounded-2xl">
            <figcaption class="mt-3 text-base">Primjer analize klikova i prikaza u Google Search Console za period od tri mjeseca.</figcaption>
        </figure>
        <div>
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">SEO kao dio poslovne strategije</h2>
            <p class="mt-5">SEO optimizacija obuhvata aktivnosti kojima web stranicu činimo razumljivijom pretraživačima, relevantnijom za upite potencijalnih kupaca i korisnijom ljudima koji je posjećuju.</p>
            <p class="mt-5">Naš pristup zasniva se na analizi stvarnog stanja web stranice, konkurencije, namjere pretrage i poslovnih ciljeva. Prioritete određujemo prema identificiranim problemima i prilikama, umjesto primjene istog paketa aktivnosti na svaki projekt.</p>
            <p class="mt-5">Kao web i SEO agencija, povezujemo tehničku analizu s iskustvom u razvoju web stranica i aplikacija. Ne zaustavljamo se na preporukama: prema ugovorenom obimu saradnje implementiramo i konkretna unapređenja.</p>
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Tri modela SEO saradnje</h2>
            <p class="mt-5 max-w-4xl">Od jednokratne analize do kontinuirane optimizacije, model saradnje biramo prema potrebama i mogućnostima vašeg poslovanja. Cijenu određujemo individualno nakon inicijalne procjene.</p>
            <div class="mt-10 grid gap-6 lg:grid-cols-3">
                <article class="flex flex-col rounded-2xl bg-white p-6 xl:p-8">
                    <h3 class="font-heading text-xl leading-relaxed text-primary">SEO audit</h3>
                    <p class="mt-4">Jednokratna detaljna analiza postojećeg stanja web stranice.</p>
                    <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>Analiza tehničkog stanja i indeksiranja</li>
                        <li>Pregled sadržaja, strukture i metapodataka</li>
                        <li>Istraživanje relevantnih upita i konkurencije</li>
                        <li>Identifikacija problema i prilika</li>
                    </ul>
                    <p class="mt-auto pt-6"><strong>Rezultat:</strong> izvještaj s preporukama i prioritetima za daljnji rad.</p>
                </article>
                <article class="flex flex-col rounded-2xl bg-white p-6 xl:p-8">
                    <h3 class="font-heading text-xl leading-relaxed text-primary">Tehnička i on-page SEO optimizacija</h3>
                    <p class="mt-4">Projektna saradnja usmjerena na implementaciju konkretnih unapređenja.</p>
                    <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>Definisanje obima na osnovu analize</li>
                        <li>Rješavanje ugovorenih tehničkih problema</li>
                        <li>Optimizacija strukture, sadržaja i metapodataka</li>
                        <li>Provjera implementiranih izmjena</li>
                    </ul>
                    <p class="mt-auto pt-6"><strong>Rezultat:</strong> implementirana i dokumentovana SEO unapređenja.</p>
                </article>
                <article class="flex flex-col rounded-2xl bg-white p-6 xl:p-8">
                    <h3 class="font-heading text-xl leading-relaxed text-primary">Mjesečna SEO optimizacija</h3>
                    <p class="mt-4">Kontinuirana saradnja za poslovanja koja žele sistematski razvijati organsku vidljivost.</p>
                    <ul class="mt-5 list-disc space-y-2 pl-5 marker:text-primary">
                        <li>Praćenje vidljivosti i tehničkog stanja</li>
                        <li>Kontinuirana optimizacija postojećih stranica</li>
                        <li>Identifikacija novih prilika i prioriteta</li>
                        <li>Izvještavanje i planiranje narednih aktivnosti</li>
                    </ul>
                    <p class="mt-auto pt-6"><strong>Rezultat:</strong> kontinuiran proces optimizacije i praćenja napretka.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Šta obuhvata SEO optimizacija?</h2>
        <p class="mt-5 max-w-4xl">Konkretne aktivnosti definišemo prema vrsti web stranice, tehničkom stanju i ugovorenom modelu saradnje.</p>
        <div class="mt-10 grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            'Tehnički SEO' => 'Indeksiranje, dostupnost stranica, sitemap, canonical oznake, preusmjerenja, performanse i strukturirani podaci.',
            'Istraživanje ključnih riječi' => 'Analiza relevantnih upita, namjere pretrage i mapiranje ključnih riječi na odgovarajuće stranice.',
            'On-page SEO' => 'Optimizacija naslova, meta opisa, hijerarhije sadržaja i relevantnosti postojećih stranica.',
            'Arhitektura i interno povezivanje' => 'Organizacija sadržaja, logična hijerarhija stranica i kontekstualno povezivanje relevantnih tema.',
            'E-commerce SEO' => 'Optimizacija kategorija, proizvoda, navigacije i indeksiranja web shopova prema tehničkim mogućnostima platforme.',
            'Local SEO na web stranici' => 'Optimizacija lokalne relevantnosti sadržaja i dosljednosti poslovnih podataka na web stranici.',
            'Analiza konkurencije' => 'Pregled rezultata pretrage i identifikacija prilika za unapređenje vlastitog sadržaja i strukture.',
            'Mjerenje i izvještavanje' => 'Praćenje impresija, klikova, organskog prometa i, kada je mjerenje pravilno uspostavljeno, relevantnih konverzija.',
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
                <h2 class="font-heading text-2xl leading-snug md:text-3xl">Reunion Digital Standard</h2>
                <p class="mt-5">Digitalna uspješnost poslovanja ne zavisi samo od pozicija u rezultatima pretrage. Važni su i korisničko iskustvo, digitalni procesi i način na koji se marketinške aktivnosti povezuju s poslovnim ciljevima.</p>
                <p class="mt-5">Reunion Digital Standard (RDS) je naše vlastito rješenje za strukturiranu digitalnu analizu. Razvijamo ga s ciljem sistematičnog sagledavanja digitalne prisutnosti, identifikacije prostora za unapređenje i određivanja prioriteta.</p>
                <p class="mt-5">Za širu digitalnu analizu koristimo aplikaciju Reunion Audit. Specijalizirani SEO audit usmjeren je na tehničko stanje, sadržaj i vidljivost web stranice u pretrazi. U okviru saradnje možemo razmotriti primjenu RDS metodologije prema potrebama projekta.</p>
            </div>
            <figure>
                <img src="{{ asset('images/services/seo-rds.webp') }}" width="1440" height="760" loading="lazy"
                    alt="Demonstracijski pregled digitalne analize u aplikaciji Reunion Audit" class="h-auto w-full rounded-2xl">
                <figcaption class="mt-3 text-base">Reunion Audit prikazuje demonstracijske podatke. Prikazane ocjene ne predstavljaju rezultate klijenata.</figcaption>
            </figure>
        </div>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Kako izgleda proces SEO saradnje?</h2>
        <ol class="mt-10 grid gap-8 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            'Analiza' => 'Upoznajemo poslovanje, ciljano tržište, web stranicu i trenutno stanje organske vidljivosti.',
            'Strategija' => 'Definišemo prioritete, preporučeni model saradnje i obim aktivnosti.',
            'Implementacija' => 'Prema ugovorenom modelu provodimo tehnička i sadržajna unapređenja ili dostavljamo preporuke za implementaciju.',
            'Mjerenje' => 'Provjeravamo izvršene izmjene i pratimo dostupne pokazatelje u skladu s obimom saradnje.',
        ] as $heading => $text)
            <li>
                <span aria-hidden="true" class="font-heading text-4xl text-primary">0{{ $loop->iteration }}</span>
                <h3 class="mt-4 text-xl font-semibold">{{ $heading }}</h3>
                <p class="mt-2">{{ $text }}</p>
            </li>
        @endforeach
        </ol>
    </section>

    <section class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20 border-t border-secondary">
        <h2 class="font-heading text-2xl leading-snug md:text-3xl">Odluke zasnovane na podacima</h2>
        <div class="mt-6 grid gap-6 lg:grid-cols-2 lg:gap-16">
            <p>U radu koristimo Google Search Console, Google Analytics 4 i specijalizirane SEO alate poput OpenSEO-a. Kombinujemo podatke o pretragama, tehničke analize i ručne provjere kako bismo bolje razumjeli stanje web stranice i odredili prioritete.</p>
            <p>Pristup podacima i mjerenje usklađujemo s dostupnim ovlaštenjima, postavkama analitike i primjenjivim pravilima privatnosti.</p>
        </div>
    </section>

    <section class="bg-secondary">
        <div class="mx-auto max-w-screen-2xl px-5 py-16 md:px-16 md:py-20">
            <h2 class="font-heading text-2xl leading-snug md:text-3xl">Česta pitanja o SEO optimizaciji</h2>
            <div class="mt-10 space-y-4">
            @foreach ([
                'Koliko košta SEO optimizacija?' => 'Cijena zavisi od trenutnog stanja web stranice, njene veličine, konkurencije, ciljanog tržišta i poslovnih ciljeva. Nakon inicijalne procjene definišemo preporučeni obim aktivnosti, model saradnje i potrebni budžet. Inicijalna procjena za ponudu nije isto što i detaljan ugovoreni SEO audit.',
                'Kada mogu očekivati rezultate SEO optimizacije?' => 'Vrijeme potrebno za vidljive rezultate zavisi od početnog stanja, konkurencije, obima izmjena i načina na koji pretraživači obrađuju sadržaj. Tehnička unapređenja mogu se provjeriti odmah nakon implementacije, dok promjene organske vidljivosti često zahtijevaju više vremena, ponekad i nekoliko mjeseci.',
                'Možete li garantovati prvu poziciju na Googleu?' => 'Ne. Pozicije zavise od brojnih faktora, uključujući konkurenciju, relevantnost sadržaja i sisteme rangiranja pretraživača. Možemo definisati i dokumentovati aktivnosti koje provodimo te pratiti njihov učinak, ali ne možemo garantovati određenu poziciju.',
                'Da li je SEO audit dovoljan za poboljšanje vidljivosti?' => 'Audit identificira probleme i prilike te daje preporuke. Za ostvarivanje potencijalnih poboljšanja potrebno je implementirati odgovarajuće izmjene i pratiti njihov učinak.',
                'Da li radite SEO optimizaciju web shopova?' => 'Da. Web shopovi zahtijevaju poseban pristup zbog kategorija, velikog broja proizvoda, filtera i načina indeksiranja. Obim aktivnosti definišemo nakon tehničke analize.',
                'Da li optimizirate postojeće web stranice?' => 'Da. Radimo s WordPress, WooCommerce i Laravel projektima, a druge platforme procjenjujemo prema tehničkim mogućnostima i dostupnim pristupima.',
                'Da li SEO saradnja uključuje pisanje članaka i izgradnju backlinkova?' => 'Naš primarni fokus je tehnički i on-page SEO, uključujući optimizaciju postojećeg sadržaja. Kada postoji potreba za novim sadržajem, možemo dati preporuke, a produkcija je predmet posebnog dogovora. Izgradnja backlinkova nije standardni dio naše ponude.',
                'Da li je SEO optimizacija isto što i Google Ads oglašavanje?' => 'Ne. SEO se odnosi na organsku vidljivost, dok Google Ads omogućava plaćeno oglašavanje. Ova dva pristupa mogu se dopunjavati, ali imaju različite modele rada i mjerenja.',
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

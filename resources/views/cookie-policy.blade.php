@extends('layouts.policy', [
    'policyTitle' => 'Politika kolačića',
    'policyDescription' => 'Informacije o kolačićima, njihovoj svrsi i upravljanju postavkama privatnosti na Reunion web stranici.',
])

@section('policy')
    <p>Ova Politika kolačića objašnjava način na koji web stranica reunionagencija.com koristi kolačiće i srodne tehnologije, njihovu svrhu i mogućnosti upravljanja korisničkim postavkama.</p>

    <h2 id="odjeljak-1">1. Šta su kolačići?</h2>
    <p>Kolačići su male tekstualne datoteke koje web stranica pohranjuje u pregledniku korisnika.</p>
    <p>Osim kolačića, web stranice mogu koristiti i druge tehnologije lokalne pohrane podataka, poput sessionStorage i localStorage.</p>
    <p>Ove tehnologije mogu služiti za osiguravanje funkcionalnosti web stranice, pamćenje korisničkih postavki, analizu posjećenosti i prikaz vanjskih sadržaja.</p>

    <h2 id="odjeljak-2">2. Vrste kolačića koje koristimo</h2>
    <p>Naša web stranica razlikuje tri kategorije kolačića i srodnih tehnologija.</p>

    <h3>2.1. Neophodni</h3>
    <p>Neophodni kolačići i tehnologije omogućavaju osnovno funkcionisanje i sigurnost web stranice, upravljanje korisničkom sesijom i pamćenje postavki privatnosti.</p>
    <p>Za njihovu upotrebu nije potrebna prethodna saglasnost kada su neophodni za pružanje usluge koju je korisnik zatražio.</p>

    <div class="mt-5 overflow-x-auto" tabindex="0" role="region" aria-label="Neophodni kolačići">
        <table class="w-full min-w-[32rem] table-fixed text-left text-base [&_td]:p-3 [&_th]:p-3">
            <thead class="bg-secondary">
                <tr>
                    <th scope="col" class="w-2/5">Naziv</th>
                    <th scope="col" class="w-2/5">Svrha</th>
                    <th scope="col">Trajanje</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-primary/20">
                <tr>
                    <td>reunion-web-marketing-agencija-mostar-session</td>
                    <td>Upravljanje korisničkom sesijom</td>
                    <td>120 minuta</td>
                </tr>
                <tr>
                    <td>XSRF-TOKEN</td>
                    <td>Zaštita od neovlaštenih zahtjeva (CSRF)</td>
                    <td>120 minuta</td>
                </tr>
                <tr>
                    <td>reunion_consent</td>
                    <td>Pamćenje korisničkih postavki saglasnosti</td>
                    <td>180 dana</td>
                </tr>
            </tbody>
        </table>
    </div>

    <p>Web stranica koristi i lokalnu pohranu za sinhronizaciju postavki saglasnosti između otvorenih kartica preglednika.</p>

    <h3>2.2. Analitički</h3>
    <p>Analitičke tehnologije omogućavaju nam razumijevanje načina na koji posjetioci koriste web stranicu, mjerenje posjećenosti i unapređenje sadržaja i korisničkog iskustva.</p>
    <p>U tu svrhu možemo koristiti Google Analytics 4 (GA4). Primjenjujemo osnovni način upravljanja saglasnošću (Basic Consent Mode). Google Analytics se ne učitava prije davanja saglasnosti za analitičke tehnologije niti u slučaju odbijanja analitičkih kolačića.</p>
    <p>Nakon davanja saglasnosti mogu se koristiti sljedeći analitički kolačići:</p>

    <div class="mt-5 overflow-x-auto" tabindex="0" role="region" aria-label="Analitički kolačići">
        <table class="w-full min-w-[32rem] table-fixed text-left text-base [&_td]:p-3 [&_th]:p-3">
            <thead class="bg-secondary">
                <tr>
                    <th scope="col" class="w-2/5">Naziv</th>
                    <th scope="col" class="w-2/5">Svrha</th>
                    <th scope="col">Trajanje</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-primary/20">
                <tr>
                    <td>reunion_ga</td>
                    <td>Razlikovanje preglednika pomoću analitičkog identifikatora</td>
                    <td>180 dana</td>
                </tr>
                <tr>
                    <td>reunion_ga_YHJ9B9LCXS</td>
                    <td>Čuvanje podataka o stanju analitičke sesije</td>
                    <td>180 dana</td>
                </tr>
            </tbody>
        </table>
    </div>

    <p>Rok trajanja oba kolačića je 180 dana i ne produžava se automatski prilikom ponovnih posjeta. Ovaj rok se razlikuje od roka čuvanja podataka o korisnicima i pojedinačnim događajima u Google Analyticsu, koji je podešen na 14 mjeseci.</p>
    <p>Personalizacija oglasa u našim postavkama Google Analyticsa je isključena.</p>
    <p>Odbijanje analitičkih kolačića ne ograničava osnovne funkcionalnosti web stranice.</p>
    <p>Dodatne informacije o analitičkim događajima, podacima koje obrađujemo i rokovima njihovog čuvanja dostupne su u našoj <a href="{{ route('privacy-policy') }}">Politici privatnosti</a>.</p>

    <h3>2.3. Vanjski sadržaj</h3>
    <p>Na kontakt stranici koristimo Google Maps za prikaz poslovne lokacije.</p>
    <p>Interaktivna mapa blokirana je prema zadanim postavkama i učitava se tek nakon što korisnik odobri kategoriju vanjskog sadržaja ili odabere opciju „Učitaj Google Maps“.</p>
    <p>Učitavanjem mape uspostavlja se komunikacija s Googleovim servisima, koji mogu koristiti vlastite kolačiće i srodne tehnologije te obrađivati tehničke podatke korisnika.</p>
    <p>Dodatne informacije dostupne su u Googleovoj politici privatnosti:</p>
    <p><a href="https://policies.google.com/privacy">https://policies.google.com/privacy</a></p>

    <h2 id="odjeljak-3">3. Privremeno čuvanje nacrta ponude</h2>
    <p>Forma „Zatraži ponudu“ omogućava korisnicima privremeno čuvanje određenih unesenih podataka radi nastavka popunjavanja forme.</p>
    <p>Ova funkcionalnost koristi sessionStorage i aktivira se na zahtjev korisnika.</p>
    <p>Podaci se čuvaju unutar preglednika korisnika tokom sesije kartice i ne koriste se u analitičke ili marketinške svrhe.</p>

    <h2 id="odjeljak-4">4. Upravljanje saglasnošću</h2>
    <p>Prilikom prve posjete web stranici korisniku se prikazuje banner za upravljanje kolačićima.</p>
    <p>Korisnik može:</p>
    <ul>
        <li>Prihvatiti sve kategorije.</li>
        <li>Odbiti sve neobavezne kategorije.</li>
        <li>Samostalno odabrati kategorije koje želi omogućiti.</li>
    </ul>
    <p>Analitičke tehnologije i vanjski sadržaji prema zadanim postavkama nisu aktivirani.</p>
    <p>Odabrane postavke čuvaju se 180 dana, nakon čega se od korisnika ponovo traži da odabere svoje postavke.</p>

    <h2 id="odjeljak-5">5. Izmjena i povlačenje saglasnosti</h2>
    <p>Korisnik može u bilo kojem trenutku promijeniti svoje postavke ili povući prethodno datu saglasnost putem opcije „Postavke kolačića“, dostupne u podnožju javnih stranica.</p>
    <p>Nakon povlačenja saglasnosti za analitičke tehnologije web stranica zaustavlja slanje novih analitičkih događaja i uklanja kolačiće reunion_ga i reunion_ga_YHJ9B9LCXS ako su joj dostupni u pregledniku.</p>
    <p>Nakon povlačenja saglasnosti za vanjski sadržaj interaktivna mapa Google Maps uklanja se sa stranice.</p>
    <p>Povlačenjem saglasnosti ne brišu se automatski podaci koje su vanjski pružaoci usluga već primili niti kolačići koje pohranjuju na vlastitim domenama.</p>
    <p>Ako preglednik dozvoljava spremanje kolačića, vaš novi izbor čuva se u kolačiću reunion_consent.</p>
    <p>Povlačenje saglasnosti ne utiče na zakonitost obrade izvršene prije njenog povlačenja.</p>

    <h2 id="odjeljak-6">6. Upravljanje kolačićima putem preglednika</h2>
    <p>Korisnici mogu upravljati kolačićima i putem postavki svog internetskog preglednika, uključujući njihovo blokiranje i brisanje.</p>
    <p>Blokiranje neophodnih kolačića može uticati na ispravno funkcionisanje pojedinih dijelova web stranice.</p>
    <p>Brisanjem kolačića u kojem se čuvaju postavke saglasnosti korisniku će se prilikom naredne posjete ponovo prikazati banner.</p>

    <h2 id="odjeljak-7">7. Izmjene Politike kolačića</h2>
    <p>Ovu Politiku kolačića možemo ažurirati u slučaju promjena funkcionalnosti web stranice, korištenih tehnologija ili primjenjivih zakonskih zahtjeva.</p>
    <p>Aktuelna verzija uvijek će biti dostupna na našoj web stranici.</p>

    <h2 id="odjeljak-8">8. Kontakt</h2>
    <p>Za dodatne informacije o korištenju kolačića i obradi ličnih podataka možete nam se obratiti:</p>
    <p>Reunion d.o.o.<br>Blagaj b.b., Bosna i Hercegovina<br>JIB: 4227870630009<br>E-mail: <a href="mailto:info@reunionagencija.com">info@reunionagencija.com</a></p>
    <p>Dodatne informacije o obradi ličnih podataka dostupne su u našoj <a href="{{ route('privacy-policy') }}">Politici privatnosti</a>.</p>
@endsection

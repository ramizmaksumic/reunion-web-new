# SEO Phase 02B — Politike privatnosti i kolačića

Lokalna implementacija. Oba teksta su radni nacrti bez datuma stupanja na snagu. Zadržani su sadržaj i redoslijed odjeljaka. Nema objave, novih zavisnosti, migracija, promjena okruženja ili aktiviranja analitike.

## Javne stranice i SEO

| GET i naziv rute | Naslov | Opis |
| --- | --- | --- |
| /politika-privatnosti (`privacy-policy`) | Politika privatnosti \| Reunion | Saznajte kako Reunion d.o.o. prikuplja, koristi i štiti lične podatke posjetilaca web stranice. |
| /politika-kolacica (`cookie-policy`) | Politika kolačića \| Reunion | Informacije o kolačićima, njihovoj svrsi i upravljanju postavkama privatnosti na Reunion web stranici. |

Javni layout daje index, follow, kanonski URL na https://reunionagencija.com bez parametara i završne kose crte te isti og:url. Open Graph preuzima navedene naslove i opise, tip website i postojeću sliku. Obje rute su u dinamičkom /sitemap.xml.

Blade renderuje sadržaj i obične linkove bez JavaScripta. Kompaktni naslov, jedan H1, numerisani H2, podnaslovi H3 i kolona do približno 856 px prate postojeću tipografiju. Politika privatnosti ima sklopivi sadržaj, a tabela kolačića vlastito područje za horizontalno pomjeranje.

## Integracija

Obje rute uključene su u javnu listu za saglasnost. Footer, banner i dijalog povezuju oba dokumenta. Postavke kolačića ostaju dugme koje uz JavaScript otvara postojeći dijalog. Navigacija ne poziva akcije saglasnosti. Modul 02A, kategorije, rok od 180 dana, sinhronizacija kartica i Maps ostaju neizmijenjeni.

Na /kontakt postoji poziv na upit. Stara komponenta forme nije uključena na toj stranici. Obavijest je dodana uz poziv, u staru formu i na sve korake upita. Linkovi u obavijestima, banneru i dijalogu te u footeru upita otvaraju novu karticu. Upit koristi popunjeni INQUIRY_PRIVACY_URL ili rutu privacy-policy. Oba polja za priloge imaju upozorenje. Ispravljena je veza labela s poljima priloga i opisa stare forme. Nema novih checkboxa ili izmjena validacije, slanja i maila.

## Fajlovi

Novi prikazi u resources/views (svi sa sufiksom .blade.php) uključuju privacy-policy, cookie-policy, layouts/policy, partials/policy-links, partials/privacy-notice i partials/attachment-notice. Novi su i tests/Feature/PolicyPagesTest.php i docs/seo/phase-02b-implementation.md.

Izmijenjeni su routes/web.php, app/Http/Controllers/SitemapController.php, tests/Feature/SitemapTest.php i prikazi u resources/views sa sufiksom .blade.php — layouts/site, components/page-hero-section, partials/footer, partials/cookie-consent, contact, components/form i livewire/project-inquiry.

## Automatizovane provjere

- `php vendor/bin/pest --filter 'PolicyPages|CookieConsent|ProjectInquiry|InquiryIntegration|Seo|Sitemap|RobotsAndAccess|ProjectDocumentationSecurity|Contact' --do-not-cache-result` — prolaze 92 testa i 791 provjera. SQLite `:memory:` uz zaštitu iz tests/TestCase.php. Obuhvaćeni su gostujući GET 200, metapodaci, struktura, sitemap, odsustvo serverskog consent cookieja, linkovi i kontrole, konfiguracija upita te postojeće regresijske provjere.
- `node --test tests/JavaScript/consent.test.js` — prolaze četiri testa uz simulirane browser API-je, uključujući rok, odbijanje, Maps i sinhronizaciju.
- Vite produkcijski build prošao je izvan sandboxa nakon greške pristupa konfiguraciji u sandboxu. Privremeni izlaz nije zamijenio public/build. `git diff --check` prošao je uz upozorenja o završecima redova.

## Ručna provjera u browseru — nije izvršena u ovoj fazi

- [ ] Na telefonu, tabletu i desktopu provjeriti čitljivost, dijakritiku, uvećanje, prelamanje footera, sidra i pomjeranje tabele bez širenja stranice. Ponoviti čitanje i navigaciju bez JS-a.
- [ ] U čistom profilu otvoriti politike iz bannera i dijaloga bez izbora. Provjeriti da nema reunion_consent do izbora. Nakon odbijanja i prihvatanja provjeriti očuvanje vrijednosti i isteka pri navigaciji i osvježavanju.
- [ ] Otvoriti postavke s obje stranice, provjeriti Tab, Shift+Tab, Escape i povratak fokusa. U dvije kartice provjeriti promjenu i povlačenje, uključujući povratak iz browser cachea.
- [ ] Na /kontakt u Network provjeriti blokadu Mapsa prije izbora i nakon odbijanja, učitavanje uz dozvolu te uklanjanje iframea pri povlačenju. Provjeriti odsustvo GA4 i GTM zahtjeva.
- [ ] Pratiti poziv s kontakta, unijeti probne podatke u upit, otvoriti politiku i vratiti se bez gubitka unosa. Provjeriti pomoć uz prilog i slanje samo s testnim mail transportom.

## Otvorena pitanja prije objave

- **GA4 nije aktivan.** Odjeljak 8 privatnosti opisuje planiranu funkciju u sadašnjem vremenu. Prije objave uskladiti odjeljke 2, 3, 7, 8 i 10 te odjeljke 2.2 i 4 politike kolačića sa stvarnim stanjem. Provjeriti događaje, izostanak ličnih podataka, rok čuvanja u GA4 te stvarne nazive i rokove analitičkih kolačića.
- Potvrditi lokacije Leftor servera i obrade, ugovor o obradi, rokove serverskih logova i rezervnih kopija hostinga i e-pošte te zaštitne mjere za međunarodne prijenose.
- Na HTTPS-u potvrditi stvarno ime sesijskog kolačića i rokove sesije i XSRF-TOKEN iz tabele. Popisati Google Maps kolačiće i druge tehnologije pohrane nakon aktivacije.
- Utvrditi način dokazivanja i vođenja evidencije saglasnosti. Trenutni izbor je lokalni. Provjeriti moguću obavezu imenovanja službenika za zaštitu ličnih podataka.
- Potvrditi praksu brisanja upita nakon navedenih 12 mjeseci, privremene priloge i tokove stare forme. Provjeriti razlike između adrese u footeru (Mostar), na kontakt stranici (Blagaj) i potvrđenog sjedišta u politikama.
- Završiti pravni pregled, odobriti verziju i datum stupanja na snagu. Ovaj izvještaj ne potvrđuje pravnu usklađenost.

## Odgođeno i priprema objave

Obnova nacrta i dalje može izgubiti URL postojeće web stranice. Funkcionalnost nije mijenjana.

Nakon pregleda i provjera uključiti još neobjavljenu fazu 02A zajedno s 02B. Provjeriti eventualni produkcijski INQUIRY_PRIVACY_URL. Zbog novih Tailwind klasa pokrenuti `npm run build` za oba ulaza i isporučiti manifest i assete uz PHP i Blade fajlove. Osvježiti cache ruta i prikaza ako se koriste. Provjeriti oba javna odgovora, canonical i sitemap na ciljnom hostu.

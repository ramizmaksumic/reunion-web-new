# SEO Phase 02A — Cookie Consent System

Implementacija slijedi lokalni [tehnički audit](phase-02-technical-audit.md). Na javnim stranicama banner nudi prihvatanje, odbijanje i izbor kategorija. Nužne funkcije su uvijek dostupne. Analitika i vanjski sadržaj su početno isključeni.

## Arhitektura

- Zajednički Vite modul upravlja stanjem, UI-jem i integracijama preko DOM-a. Standardni i inquiry ulaz ga pozivaju, a prisustvo javnog Blade partiala i postojeći globalni API kontrolišu inicijalizaciju. Modul ne zavisi od Alpine-a. Standardni ulaz zadržava vlastiti Alpine, dok ProjectInquiry koristi Alpine koji daje Livewire.
- Javni layout koristi pozitivnu listu imenovanih ruta. Auth, admin, korisnički layout i zaštićena projektna dokumentacija izostavljaju consent UI. Banner je fiksiran dolje lijevo i zadržava interaktivnost okolne stranice. Panel koristi nativni modalni `dialog` s fokusom na dugmetu za zatvaranje, zatvaranjem na Escape i povratkom fokusa.
- Footer otvara postavke i nakon zapamćenog izbora. Poveznice na politiku privatnosti i kolačića imaju mjesta za kasniju objavu u Blade partialu footera. Nema privremenih linkova na politike.
- Kontakt stranica prvo renderuje lokalni placeholder. Google Maps URL je u `data-src` unutar inertnog `template` elementa. Modul dodjeljuje `src` i dodaje iframe tek kad `external` postane aktivan. Iframe se uklanja pri povlačenju. Placeholder i mapa dijele istu visinu. Tekstualni Maps link vodi na pretragu stvarnog poslovnog naziva i adrese iz kontakt stranice. Iframe koristi `no-referrer`.
- Kartice čitaju isti cookie. Promjena šalje signal preko `storage` događaja, a druga kartica ponovo čita cookie. Vidljive kartice imaju rezervnu provjeru svake dvije sekunde. Povratak na karticu i povratak iz browser cachea pokreću provjeru. Signal u `localStorage` sadrži samo vrijeme promjene, dok je cookie izvor međukartičnog stanja.

## JavaScript API

Na javnoj stranici nakon pokretanja Vite modula dostupan je `window.ReunionConsent`.

| Poziv | Ponašanje |
| --- | --- |
| `ReunionConsent.has('analytics')` | Vraća boolean. Poznate kategorije su `necessary`, `analytics` i `external`. Nepoznata kategorija vraća `false`. |
| `ReunionConsent.getSettings()` | Vraća nepromjenjiv snapshot s boolean poljima za tri kategorije i `hasChoice`, koji razlikuje odbijanje od odsustva izbora. |
| `ReunionConsent.openSettings()` | Otvara panel i preuzima stanje iz trenutnog cookieja. |
| `ReunionConsent.subscribe(callback)` | Poziva callback s novim snapshotom nakon promjene i vraća funkciju za odjavu. Početno stanje čita se putem `getSettings()`. |

Promjena se može pratiti i događajem `reunion:consent-change` na `window`. Snapshot je u `event.detail`. Buduće integracije trebaju pročitati početno stanje i zatim reagovati na promjene. Za novu opcionalnu kategoriju dodaje se odgovarajuće polje u modul i panel. Pri promjeni svrha ili strukture podiže se verzija saglasnosti kako bi se tražio novi izbor.

## Cookie

`reunion_consent` sadrži URL-kodirani JSON. Primjer strukture s vremenom izbora u milisekundama od Unix epohe:

```json
{"version":1,"analytics":false,"external":true,"chosenAt":1796860800000}
```

- `Max-Age=15552000` (180 dana), `Path=/`, `SameSite=Lax` i `Secure` na HTTPS-u. Izostavljanje `Domain` daje host-only cookie. Cookie je čitljiv JavaScriptom.
- Zapis se piše pri izboru ili izmjeni, bez obnavljanja pri običnoj posjeti. Provjeravaju se verzija, tipovi opcionalnih kategorija i starost lokalnog zapisa. Nedostajući, nevažeći ili istekao zapis prikazuje banner i isključuje opcionalne kategorije.
- Ako browser odbije zapis, izbor vrijedi u trenutnom dokumentu. UI daje obavijest čitaču ekrana. Takav se izbor ne može prenijeti u drugu karticu ili na sljedeću posjetu.
- Za budući dokaz saglasnosti razmotriti zaseban serverski zapis samo pri korisničkoj akciji, s nasumičnim referentnim brojem potvrde, vremenom, verzijom prikaza i odabranim kategorijama. Odrediti rok čuvanja i omogućiti povezivanje s potvrdom bez IP adrese, session ID-a ili korisničkog računa. Lokalni cookie predstavlja korisničku postavku, a mehanizam evidencije ostaje zasebna funkcionalnost.

## Fajlovi

| Status | Fajl | Svrha |
| --- | --- | --- |
| Novi | `resources/js/consent.js` | Cookie, UI, API, sinhronizacija kartica i Maps adapter |
| Novi | `resources/views/partials/cookie-consent.blade.php` | Banner i panel postavki |
| Novi | `tests/Feature/CookieConsentTest.php` | Laravel provjera javnog HTML-a, Mapsa, inquiry prikaza i izuzetih stranica |
| Novi | `tests/JavaScript/consent.test.js` | Node testovi consent modula uz simulirane browser API-je |
| Novi | `docs/seo/phase-02a-implementation.md` | Izvještaj o implementaciji i provjerama |
| Izmijenjen | `resources/js/app.js` | Pokreće zajednički modul na standardnom Vite ulazu |
| Izmijenjen | `resources/js/inquiry.js` | Pokreće zajednički modul na stranici upita |
| Izmijenjen | `resources/views/layouts/site.blade.php` | Pozitivna lista javnih ruta i uključivanje partiala |
| Izmijenjen | `resources/views/partials/footer.blade.php` | Trajna kontrola postavki i mjesto za buduće politike |
| Izmijenjen | `resources/views/contact.blade.php` | Lokalni placeholder, navigacijski link i inertni Maps predložak |

## Automatizovane provjere

- `php vendor/bin/pest --filter 'CookieConsent|ProjectInquiry|InquiryIntegration|Seo|Sitemap|RobotsAndAccess|ProjectDocumentationSecurity' --do-not-cache-result` — 89 testova prošlo, 743 provjere. Testovi su koristili SQLite `:memory:` uz zaštitu iz `tests/TestCase.php`. Pokriveni su SSR markup, izuzete stranice, inertni Maps template, kompatibilnost upita i serverski restore nacrta, kao i relevantne SEO i sigurnosne regresije.
- `node --test tests/JavaScript/consent.test.js` — četiri testa prošla. Simulirani DOM, cookie i događaji provjeravaju početni prikaz, izbor, refresh bez produženja roka, pojedinačne kategorije, odbijanje, neispravan zapis, verziju, istek, sinhronizaciju kartica te dodavanje i uklanjanje iframea.
- Vite produkcijska kompilacija oba ulaza prošla je s izlazom u privremeni direktorij. `git diff --check` prošao je.

## Provjere u stvarnom browseru

Automatizovani testovi ne mjere stvarni mrežni promet, prikaz, nativni fokus ni način na koji određeni browser ograničava storage. Sljedeće provjere nisu pokrenute.

- U čistom profilu provjeriti položaj, jednak kontrast i dostupnost akcija na širokom i uskom ekranu, pri uvećanju i na mobilnoj tastaturi. Proći Tab i Shift+Tab kroz panel, zatvoriti na Escape i provjeriti povratak fokusa.
- U Network tabu provjeriti da prije izbora i nakon odbijanja nema Google Maps zahtjeva. Odobriti vanjski sadržaj, osvježiti i povući izbor kroz footer. Provjeriti preload ponašanje browsera, jednak prostor, uklanjanje iframea, stvarno odredište Maps linka i normalnu navigaciju u pozadini dok je banner prikazan.
- Otvoriti dvije kartice, promijeniti izbor u jednoj i provjeriti propagaciju te povratak iz back/forward cachea. Provjeriti atribute kolačića na HTTPS-u i ponašanje uz onemogućen storage.
- Na upitu provjeriti da su banner i panel dostupni uz Livewire, da nema upozorenja o dvostrukom Alpine-u i da korisnički uključen nacrt preživi refresh te se uklanja nakon uspješnog slanja. Provjeriti izostanak postavki na auth i zaštićenim stranicama.

## Budući deployment

Potreban je novi Vite build oba ulaza putem `npm run build`. Objaviti manifest i generisane assete zajedno s Blade i JS izmjenama. Ako deployment koristi kompajlirane Blade predloške, osvježiti view cache. Produkcijski build nije zamijenjen tokom lokalne provjere. Nema migracija, novih paketa ili env parametara. GA4, GTM i konverzije pripadaju sljedećoj fazi.

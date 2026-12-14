# Phase 02D step 2 — consent regression suite

## Executive summary

The complete local Chromium run passed 56 cases in 70.77 seconds, including the six original smoke cases. No failures, skips, retries or flaky outcomes. No application defect was reproduced. Application code, policies, production settings, dependencies and the deferred inquiry issue were left untouched. This phase measures browser behavior with analytics disabled. It makes no legal compliance determination.

## Files and isolation

Changed tests/Browser/server.php and tests/Browser/fixtures.js. Added tests/Browser/consent-helpers.js, consent.spec.js, maps-consent.spec.js, consent-sync.spec.js, policy-pages.spec.js, consent-accessibility.spec.js and this report. The existing Playwright configuration, smoke tests, PHP startup/teardown and failure artifacts remain in use.

The loopback PHP router on 127.0.0.1:18762 adds only /kontakt, /login and /register to the previous page list. Read-only methods, local static file restrictions and the process-specific readiness check remain. The synthetic session cookie is named browser-session for deterministic inspection. Empty per-request SQLite memory databases, array sessions, cache and mail, synthetic recipients and a disabled GA4 configuration remain in place. No fixtures, credentials or mail delivery were needed.

All tests import the guarded fixture. Each context starts with an expected Maps count of zero. The only external response stub matches an HTTPS www.google.com/maps/embed GET frame navigation from the local /kontakt page with a single pb parameter beginning with the expected embed marker. The handler records the path separately and fulfills it directly with a synthetic HTML paragraph. No forwarding, fetch or Google connection occurs. Tests scroll lazy frames into view and assert the synthetic text inside them. Teardown compares counts even on otherwise unrelated tests. Other external requests and WebSockets are aborted and fail the test. Service workers remain blocked, with the existing Chromium proxy and DNS restrictions as additional controls. No unexpected external attempts were detected. Consent checks also verify absent analytics metadata and dataLayer.

## Coverage and results

| Group | Desktop | Mobile | Checks |
| --- | ---: | ---: | --- |
| Existing smoke | 3 | 3 | Local homepage, fresh banner, policy pages and headings |
| Consent | 13 | 13 | Fresh navigation, accept/reject, four independent preferences, three invalid records, withdrawal, two guest responses |
| Maps | 3 | 3 | Categories, explicit load with analytics on/off, persistence, removal and navigation |
| Synchronization | 1 | 1 | Shared context, two contact tabs, two mock frames, reverse withdrawal and focus return |
| Policy pages | 7 | 7 | Banner and dialog popups, footer navigation, settings, JavaScript off and table containment |
| Accessibility interactions | 1 | 1 | Desktop keyboard or mobile touch |
| **Total passed** | **28** | **28** | **56 passed, 0 failed, 0 skipped, 0 flaky** |

- Fresh visitors can follow the homepage meeting link. Necessary consent is always true and has no toggle. Optional categories and hasChoice start false. No reunion_consent cookie exists until a choice.
- Browser cookie inspection checks schema v1, both categories, integer chosenAt bounded by browser time, approximately 180 days (three seconds tolerance), root path, SameSite Lax and the HTTP Secure flag being false. Complete cookie equality across reload and navigation checks that expiry is unchanged. Corrupt encoding, a 181-day-old choice inside a still-present cookie and version 2 fall back to no choice.
- Saving and reopening checks all combinations. Unsaved edits are discarded. Withdrawal preserves the exact current session and XSRF cookies before reload, along with unrelated localStorage and sessionStorage values across reload. The isolated server rotates the key per request, so session continuity across requests is outside this test.
- The real contact page keeps the placeholder until external permission. Analytics alone leaves it blocked. External withdrawal restores the placeholder without losing analytics consent. The explicit map action preserves the prior analytics choice and loads once per consented document. Two tabs verify propagation in both directions using browser state and condition-based assertions.
- Banner and dialog links open popups without granting consent. The originating page remains usable. Footer links navigate in place and preserve a saved rejection. Both policies have a visible H1 and section content with JavaScript disabled. The cookie page has no document-wide horizontal overflow. Mobile also checks that the table region itself scrolls horizontally.
- Desktop keyboard checks cover accessible names, initial focus, tab order, forward and reverse wrapping, Space, Enter, Escape without saving and focus restoration. The native modal may traverse browser chrome at the boundary. Mobile uses tap interactions for open, toggle, save, reopen and close. These checks are limited to the specified interactions.
- For /login and /register, Chromium fetches same-origin Laravel responses with redirects rejected. Tests require HTTP 200, the correct path, a password form and no consent markup in an inert template. This avoids activating remote guest fonts. No redirect or router-generated 404 counts as exclusion evidence. Full guest layout rendering and authenticated/private routes remain untested.

## Verification record

The complete run used one worker and a 15-second per-case timeout. The HTML report recorded 70,767.909 ms overall. The earlier focused run passed the same 26 consent cases in 34.3 seconds and is excluded from the total.

| Additional check | Result |
| --- | --- |
| Node JavaScript tests | 9 passed, 0 failed or skipped, 156.52 ms |
| Pest consent and policy tests | 7 passed, 84 assertions, 1.48 s, SQLite in memory |
| Vite production build | Passed, 57 modules, 3.73 s |
| PHP router syntax | Passed |
| git diff --check | Passed with existing line-ending warnings |

## Reproduction

Use the Step 1 prerequisites, stop the Vite development server and keep port 18762 free. All browser commands start and stop the isolated PHP child automatically. The complete suite can also run with npm run test:browser using the default timeout.

```sh
npm run build
npm run test:browser -- --timeout=15000
npm run test:browser -- --project=desktop
npm run test:browser -- --project=mobile
npm run test:browser -- smoke.spec.js
npm run test:browser -- consent.spec.js
npm run test:browser -- consent-sync.spec.js
npm run test:browser -- maps-consent.spec.js
npm run test:browser -- policy-pages.spec.js
npm run test:browser -- consent-accessibility.spec.js
npm run test:browser:report
node --test tests/JavaScript/*.test.js
php vendor/bin/pest tests/Feature/CookieConsentTest.php tests/Feature/PolicyPagesTest.php
git diff --check
```

The consent.spec.js filter can also match maps-consent.spec.js because Playwright interprets file filters as regular expressions. Use the path filter tests/Browser/consent.spec.js to isolate the base consent file. Keep HTML, failure screenshots and traces local.

## Remaining manual verification

Real Chromium exercised the local site. Pixel 7 is an emulation. Verify HTTPS Secure behavior separately in an authorized secure environment. Browser expiry metadata does not establish actual retention over 180 days. Check physical devices, other engines, privacy restrictions, suspended tabs, visual layout, assistive technology and native focus behavior. The mock establishes iframe gating and lifecycle only. Google's service, third-party cookies and production network behavior were never tested. No GA4 or inquiry browser suite was introduced.

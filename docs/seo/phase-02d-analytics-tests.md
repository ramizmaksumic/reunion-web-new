# Phase 02D step 3 — GA4 browser regression tests

## Executive summary

The browser suite now checks application-generated GA4 commands in Chromium, using real Laravel pages, compiled JavaScript and the existing consent controls. A local script stands in for gtag.js. Google services, network payloads and property behavior are outside this verification. No application code, policy, environment file, dependency or property setting changed. No inquiry was submitted and no conversion was simulated.

## Files and server isolation

Added tests/Browser/origins.js, analytics-helpers.js, analytics-consent.spec.js, analytics-events.spec.js, analytics-privacy.spec.js, analytics-resilience.spec.js and this report. Modified playwright.config.js and tests/Browser/{start-server.js,server.php,fixtures.js}. The six previous spec files remain unchanged.

Global setup starts five loopback-only PHP children, checks PID-specific readiness and stops the children at teardown. The router checks the bound server port and exact Host. Ports select a fixed configuration in the PHP test router. Query parameters, cookies and request headers cannot supply configuration values. The four additional servers also require a marker attached by the local Playwright route handler to prevent accidental use from a normal browser. It is a test guard, not an authentication credential.

| 127.0.0.1 port | Enabled | Measurement ID | Use |
| --- | --- | --- | --- |
| 18762 | false | absent | Original 56 tests |
| 18763 | true | G-TEST123456 | Mock-enabled tests |
| 18764 | true | absent | Missing ID |
| 18765 | true | invalid | Invalid ID |
| 18766 | false | G-TEST123456 | Disabled with syntactically valid ID |

GA4_DEBUG_MODE is false everywhere. At boot, testing environment, SQLite memory connection, absent database URL, array mailer and the exact analytics configuration must pass runtime checks. The normal application environment and cached config/routes are bypassed. Only GET and HEAD are allowed. Only port 18763 adds the web design page, one fixed portfolio detail, one team profile, the public inquiry landing page and its minified Livewire runtime. The project request creates a minimal synthetic project, category and empty relation tables in its own SQLite memory connection after the isolation check. No persistent database, migrations, submission routes, mail delivery or authenticated fixtures are needed.

## Network and observation model

- The guarded fixture accepts only the configured loopback origins and continues requests only to the individual test's selected origin. Chromium retains the dead proxy, DNS restrictions and service worker block. WebSockets and unexpected external requests are blocked and fail the test. The existing Maps iframe mock keeps a separate counter.
- Only the enabled profile can fulfill the exact script GET for https://www.googletagmanager.com/gtag/js?id=G-TEST123456. The handler never forwards it. Request counts default to zero and must match each test's expectation. The mock counts executions and snapshots commands at load. It never calls gtag, pushes commands, sets cookies, or generates collection requests.
- Assertions read the application's actual dataLayer arguments. Full ordered comparisons include the Date type, consent defaults/updates, global fields, config, send_to and event parameters. The mock neither interprets consent nor reproduces Google's automatic collection, tag-side processing or reporting. Canonical production origins appear only as expected page-location strings.
- A Promise gate holds the response until the test explicitly releases it. Separate cases simulate browser blocking and HTTP 503. Page exceptions fail analytics tests. Test-only click handlers prevent tel and mailto protocol launches while preserving trusted click propagation. A window listener copies outgoing CTA event commands into test session storage before full navigation.
- All cookie cleanup samples are synthetic. The browser checks both reunion_ga and reunion__ga with and without the TEST123456 suffix at the local root path. It checks preservation of unrelated _ga and reunion_ga_OTHER samples, application cookies, localStorage and sessionStorage. No real GA4 cookie names, lifetimes, Secure attributes or production domain variants were established.

## Coverage

| Group | Cases per project | What is checked |
| --- | ---: | --- |
| Previous smoke, consent, Maps, policy and accessibility | 28 | Disabled baseline |
| Analytics consent | 8 | Three invalid/off configurations, pre-consent inactivity, rejection, external-only Maps, analytics only, accept all, unchanged saves, withdrawal, regrant and two tabs |
| Analytics events | 7 | Document lifecycle, denied CTA, service/project detail, responsive and content CTA, contact clicks and excluded routes |
| Analytics privacy | 3 | Full command comparison with campaign, fragment, referrer and private-value canaries |
| Analytics resilience | 5 | Delayed flush, withdrawal while loading, repeated pending changes, blocked and failed scripts |

The approved initialization order is denied default, granted analytics update, js, global set, config and a single manual page_view. Advertising permissions stay denied, Google Signals and personalization are false and send_page_view is false. A grant in an already configured document resumes events without a second configuration or view. The disable flag, consent update, independent Maps state and suppression of events after observed withdrawal are checked. Delayed clicks before consent or from a withdrawn grant must never be replayed.

The navigation case assigns a test-only marker to each document. It checks the number of script requests against distinct documents and inspects each document's command history after reload, navigation, back and forward. Detail cases check approved service and bound project slugs despite untrusted query overrides. Desktop clicks the header and mobile taps the expanded menu. Both use the content CTA and verify normal navigation to the inquiry landing page. Legal mailto anchors are real. The footer telephone anchor is inserted only in the test DOM because the public phone numbers are text.

Privacy cases assert the actual browser referrer and fragment are present before inspecting the complete command stream. They cover approved UTM source, medium and campaign constants, duplicate sources, unknown or overly long values, email, phone, private query keys, session and token canaries, ad identifiers, unsupported UTMs, allowlisted referrer root reduction and deceptive or unapproved hosts.

A prior grant is active when the browser renders the excluded team page. Login and registration checks use direct same-origin browser fetches with redirects disallowed, require a real HTTP 200 response and inspect HTML without loading external guest fonts. These two checks cover server markup only. No blocked router response or authentication redirect counts as an exclusion.

## Final verification

The complete npm run test:browser run passed **102 of 102** in **140.56 seconds**. The HTML report shows zero failures, skips or flaky outcomes, with no retries. No unexpected external attempts were recorded. No analytics application defect was reproduced after initialization.

| Chromium project | Existing suite | New analytics cases | Total passed |
| --- | ---: | ---: | ---: |
| Desktop | 28 | 23 | 51 |
| Mobile emulation | 28 | 23 | 51 |
| Total | 56 | 46 | 102 |

Both history annotations recorded five distinct documents in five visits. The back and forward actions therefore verified new-document initialization only.

- Node JavaScript tests passed 9/9 in 152.88 ms, zero skipped.
- Isolated PHP analytics, consent and policy tests passed 15/15 with 115 assertions in 1.77 s.
- Vite 5.4.21 production build passed, 57 modules in 3.94 s.
- PHP router syntax and git diff --check passed. Git reported line-ending warnings in existing working files.

## Findings during development

Focused checks exposed test harness issues. The first draft used a non-async interception callback with await, then relied on a UUID API unavailable on the initial blank document. The corrected observer uses an in-memory document marker. The cookie test originally expected an empty cookie list after seeding unrelated analytics-like cookies. It now compares them against the exact preserved fixtures and verifies removal of the scoped samples separately.

The first full run passed 100 cases and timed out on the denied CTA case on both projects (197.78 seconds, zero skips or flaky results). The expected footer dialog did not open. The desktop trace showed the click finishing before the shared Vite module response arrived. URL commitment alone does not signal that the deferred consent handlers are bound. The regression remains in place and now checks inactivity after load and waits for ReunionConsent before using settings. The assertions, timeout and retry policy were retained. No application code was changed. A very early real user click could likewise be missed. If immediate feedback during loading is required, consider disabling the footer settings button until binding. Review this separately on a throttled connection.

## Commands

Use the Step 1 prerequisites with ports 18762–18766 free, Vite dev stopped and a fresh local build.

```sh
npm run build
npm run test:browser
npm run test:browser -- analytics
npm run test:browser -- analytics-consent
npm run test:browser -- analytics-events
npm run test:browser -- analytics-privacy
npm run test:browser -- analytics-resilience
npm run test:browser -- analytics --project=desktop
npm run test:browser -- analytics --project=mobile
npm run test:browser -- --grep-invert analytics-
npm run test:browser:report
node --test tests/JavaScript/*.test.js
php vendor/bin/pest tests/Feature/AnalyticsTest.php tests/Feature/CookieConsentTest.php tests/Feature/PolicyPagesTest.php
git diff --check
```

Keep HTML reports, failure screenshots and traces local. The newest run replaces the previous report.

## Limitations and next steps

- Desktop and Pixel 7 emulation run headless Chromium. Cross-tab assertions wait for observed changes in active pages. Suspended tabs, background throttling, physical devices, additional engines and true back-forward cache restoration still need checks.
- Public pages use full navigation. A real Livewire update requires a POST with stable session and CSRF state, outside the read-only per-request server. Defer Livewire morphs, inquiry steps, submission success/failure, deduplication and delivery to the separately isolated inquiry phase. No inquiry-sent event is fabricated. Authenticated pages are deferred.
- Before any production activation, obtain owner authorization for real tag verification. Review stream destinations, Enhanced Measurement and automatic form/outbound/history events, Signals, advertising, user-provided data, redaction, retention and traffic filters. Inspect actual request URLs, headers and bodies with synthetic canaries, including automatic events, consent withdrawal and in-flight requests. Check real first-party cookie names, expiry, host/path scope, HTTPS and cleanup. Verify DebugView and reporting separately. Debug mode alone does not exclude traffic. Keep production analytics disabled pending those checks and policy review.

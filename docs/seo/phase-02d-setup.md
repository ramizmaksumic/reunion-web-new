# Phase 02D step 1 — local browser testing

## Setup

Windows environment tested with Node 24.20.0, npm 11.19.0, PHP CLI and the existing Vite 5.4.21 build. Added @playwright/test ^1.66.0 as a dev dependency, locked at 1.66.0 with playwright and playwright-core 1.66.0. Installed Chromium Headless Shell 160.0.8195.19 (revision 1259), FFmpeg 1013 and Winldd 1007 in Playwright's local browser cache. No headed Chrome installation is needed for these tests.

The existing laravel-vite-plugin 2.0.1 declares Vite ^7.0.0. Installation used legacy peer resolution to preserve the current frontend stack. The standard browser download encountered repeated TLS transfer failures here. The official headless archive was downloaded in HTTPS ranges, checked against the published storage MD5 and installed via a temporary loopback mirror. No permanent mirror or TLS changes.

Modified package.json, package-lock.json and .gitignore. Added playwright.config.js and tests/Browser/{start-server.js,server.php,fixtures.js,smoke.spec.js} plus this report. Application files, .env, PHPUnit and existing Node tests are unchanged.

## Running locally

Use the repository root with Composer dependencies installed, PHP CLI with SQLite, Node and npm available. On a fresh checkout run the first three commands. Stop any Vite dev server first. No manual environment file or database provisioning is needed.

```sh
npm ci --legacy-peer-deps
npx playwright install --only-shell chromium
npm run build
npm run test:browser
npm run test:browser -- --project=desktop
npm run test:browser -- --project=mobile
npm run test:browser:report
```

Rebuild after frontend changes. The suite rejects public/hot and a missing manifest. The report command serves the latest HTML report on loopback. List and HTML reporters run together. Failure-only screenshots and retained failure traces go under test-results. Generated artifacts and playwright-report are ignored. Keep these local. Traces can include synthetic session cookies, CSRF tokens, markup and headers. Never use real credentials or personal data.

## Isolation

- A single worker runs desktop Chrome and Pixel 7 emulation on Chromium with a fresh browser context per case. Global setup starts a direct PHP child bound to 127.0.0.1:18762, verifies its PID and stops it after the run. An unrelated server is never reused. Direct child teardown resolved a Windows sandbox issue with the default shell-based shutdown.
- The CLI router allows GET/HEAD only for the three smoke pages, readiness and selected local static assets. Other endpoints return 404 or 403. Laravel loads from an unused environment directory with overridden testing settings, separate config/route cache paths, per-request random app key, debug off, array sessions/cache/mail, synthetic example.test recipients, sync queue and GA4 disabled. The normal .env is bypassed.
- SQLite :memory: is empty per request. Runtime checks reject unsafe connection, URL, mail or analytics settings. These pages need no migrations, fixtures, persistence or messages. For future multi-request tests, design a disposable per-run SQLite file, isolated sessions and synthetic seeds before adding routes. For inquiry transport acceptance use a loopback-only SMTP capture service with external relay disabled. The current array transport cannot demonstrate delivery acceptance.
- Import test and expect from ./fixtures.js for every browser spec. Its automatic context guard aborts and counts off-origin requests, blocks WebSockets and fails on any intercepted attempt. Service workers are disabled. Chromium uses a dead loopback proxy and blocked hostname resolution as a backstop. No GA4 or Maps traffic was observed. This is browser isolation, not a system firewall. Separate API clients and future server-side integrations need their own controls. No external production URL is a test target.

## Verified results and limits

Final run of npm run test:browser passed **6/6 in 9.9 seconds**. Both desktop and mobile passed all three cases. Each checked HTTP 200, exact local URL, visible level-one heading and zero unexpected requests. The homepage also checked the fresh consent banner and “Reunion web & marketing”. Legal headings were “Politika privatnosti” and “Politika kolačića”. Direct local probes confirmed /admin and /index.php returned 404. Confirmed HTML report creation, passing result metadata and automatic PHP shutdown.

Desktop and mobile are headless emulations. Physical devices, headed browsers, failure artifact inspection, other browser engines and full consent, inquiry and analytics regressions remain outside this step. Next, extend the guarded fixture with local mocks before adding consent cases. Keep live services blocked.

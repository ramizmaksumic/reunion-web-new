# Phase 02D step 4 — inquiry and conversion browser tests

## Executive summary

The inquiry suite uses Chromium to operate the actual Blade form, submit Livewire requests and exercise Laravel validation, session state, cache and direct SMTP delivery to an in-process loopback receiver. It compares application commands with the approved GA4 event contract. The Google tag is mocked. There is no real analytics reporting, outbound email, inbox verification or production change. No package, migration, application code, privacy policy, .env or production mail configuration was changed.

## Files

Created under tests/Browser

- inquiry-server.php — dedicated restricted PHP entry point and isolation checks
- smtp.js — dependency-free local SMTP receiver
- inquiry-helpers.js — per-case resources, requests, form and assertion helpers
- inquiry-lifecycle.spec.js — validation, progression, consent, drafts and privacy links
- inquiry-conversion.spec.js — acceptance, failures, retries, withdrawal and duplicates
- inquiry-attachments.spec.js — signed uploads, message content and privacy

Modified tests/Browser/origins.js, start-server.js and fixtures.js to register the new origin, reuse direct PHP child management and extend exact mock interception to it. The Playwright configuration already derives its loopback proxy exceptions from the origin list. Existing browser specs and the five Step 3 PHP profiles remain unchanged. This report is docs/seo/phase-02d-inquiry-tests.md.

## Dedicated environment

The suite remains single-worker. Each inquiry case gets a new browser context and a separate PHP CLI process on 127.0.0.1:18767. The existing global setup still starts ports 18762–18766. The inquiry fixture owns its process and creates a unique temporary reunion-e2e-* directory for each case. This gives each case its own SQLite file within the run. A local SQLite pragma initializes the file, and fixture teardown checks it is nonempty. The inquiry workflow has no business database fixture requirement.

A random 32-byte application key remains stable across requests in that case. The application uses a temporary environment directory and storage path. Private uploads, PHP upload scratch space, compiled views, file sessions, file cache, submission locks, rate-limit counters and deduplication markers reside under the temporary root. The synthetic browser-session cookie is isolated by context. No cache flushing against a shared application store occurs.

APP_ENV=browser is intentional. Laravel's testing environment makes runningUnitTests() true, which would bypass the component's normal check of the mail result. Boot fails closed on a testing environment or mismatched critical database, session, upload, cache, mail or analytics settings. The workflow uses Laravel web middleware, a real CSRF token, signed upload URLs, Livewire checksums, locked properties and existing validation, rate limits and locks. A separate tokenless update must return HTTP 419.

The PHP router admits the inquiry and two legal pages, the minified Livewire script and selected static assets by GET. The only permitted POST paths are /livewire/update and /livewire/upload-file. Loopback Host, port and guarded-request marker are checked. The marker is a harness safeguard, not authentication. The process readiness probe uses a PID check.

## Network and SMTP controls

The browser still blocks service workers and WebSockets, restricts local traffic to the selected origin and aborts unexpected external requests. Dead-proxy and DNS restrictions remain. GA4 uses only G-TEST123456 with debug off. Only the exact synthetic script request is fulfilled in memory. Maps retains its existing local mock, with zero expected requests here.

The dedicated PHP process uses a single SQLite connection, local disks, file cache, synchronous queue, disabled broadcasting and null logging. Laravel HTTP stray requests are prevented, PHP URL file wrappers are disabled and the configured mailer list is replaced with one SMTP transport at the receiver's numeric loopback address and ephemeral port. These safeguards target the reviewed paths. They do not constitute a machine-wide firewall. Review any new native HTTP or network integrations before adding routes.

The Node TCP listener binds only to 127.0.0.1. It handles a small SMTP dialogue, admits only sender@example.test to inquiry@example.test and never opens an outbound connection. It captures DATA in memory and replies 250 only in the acceptance path. Rejection returns 550 after DATA. Connection failure closes the socket before the greeting. The hold mode waits on an explicit test-controlled gate before acceptance, allowing deterministic assertions on pending state. No fallback transport is configured. Each case checks the captured count, and the HTML report records only a numerical smtp annotation for the count. Local acceptance proves that the configured transport accepted the message. It does not establish inbox delivery or lead quality.

Teardown uses finally blocks. The fixture destroys receiver sockets, awaits listener closure, clears captured bodies, awaits PHP child exit and deletes only the validated temporary child directory. It asserts directory absence and empty message storage. The existing global teardown stops the other PHP processes. A forcibly killed worker or operating system crash may interrupt teardown. Do not remove unfamiliar paths. Playwright reports and failure artifacts remain local and ignored by Git. They can include synthetic form values, signed requests and session state.

## Coverage

### Lifecycle

- The fresh form exposes seven unselected services. Validation without a selection or with missing required answers displays feedback, leaves the step unchanged and emits no progression. Switching services counts one intentional start.
- A preselected service emits no start on mount. A confirmed forward move counts the first start, and subsequent inputs do not repeat it. The suite checks the full command sequence for the two forward pairs, including integer steps and forward direction. Backward moves and repeated forward moves produce no duplicate funnel events.
- A service selected under denial is never backfilled. Later consent allows newly completed steps. Settings still work after real DOM updates.
- The privacy link opens a separate page with its own permitted page view. The original answers, saved choice and draft remain intact. The real restoreDraft response restores the supported service and answers without generating a start, step or conversion. The next deliberate advance starts a new document's flow.

### Submission and consent

The browser checks HTTP 200 Livewire responses, the server's actual effects.dispatches list, rendered success, disappearance of the submit button, reset contact fields, attachment and answers, and exactly one accepted message on each successful path. No inquiry-sent event is constructed by the tests.

Invalid final email prevents SMTP and conversion. Rejection and pre-greeting disconnect each show failure feedback, keep the email for retry and produce no accepted message or lead. An accepted retry must count once. A denied success produces no analytics and a later grant adds just the current view. Withdrawal at step two suppresses subsequent events while leaving external content permission intact. During held SMTP, withdrawal occurs before the local 250 response. The form still succeeds without a conversion or later replay.

### Duplicate protection

A rapid double click with a held SMTP response exercises the browser loading state. The button must become disabled, with one Livewire submit and no premature success or conversion. A second, unchanged POST of the original accepted request in the same session exercises the server's cached submission ID branch. Its signed snapshot reports sent=true with no new dispatch or SMTP attempt. The replay is inspected directly, outside Livewire's client response handler. Reload renders a fresh form and one new page view. There is no separate persisted success URL.

The existing locked submission ID, 120-second cache lock and one-day marker remain active. A single PHP CLI server serializes requests. This suite does not establish parallel lock contention behavior, cache durability after crashes or exactly-once delivery across arbitrary failures.

### Attachment and privacy

The browser generates a small PDF in memory and uses the actual signed upload and _finishUpload paths. The test compares private temporary bytes, checks that contact data and attachment changes leave the draft unchanged, and verifies the accepted MIME message includes the renamed attachment, encoded bytes and synthetic inquiry details. It checks removal of the temporary file and clearing of the opted-in draft after success. A text attachment reaches temporary storage but fails final validation before SMTP. Its test directory is removed during teardown.

The tests compare complete application dataLayer commands, including the page fields, approved funnel parameters, empty business payload for generate_lead and controlled send_to. A privacy check additionally searches the entire command stream for the synthetic name, email, telephone, company, website URL, description, filename, content marker, temporary filename, submission ID, CSRF token, session cookie and session filenames. The mock never supplies an event. It cannot prove how the real tag would collect or transmit data.

## Final verification

The complete npm run test:browser run passed **130/130 in 245.17 seconds**. The HTML report showed 130 expected results, zero failures, zero skipped, zero flaky and no retries. The previous 102 tests and the new 28 cases all passed.

| Group | Desktop Chromium | Pixel 7 emulation | Total passed |
| --- | ---: | ---: | ---: |
| Existing smoke, consent, policy, Maps and analytics | 51 | 51 | 102 |
| Inquiry lifecycle | 4 | 4 | 8 |
| Submission, conversion and retries | 8 | 8 | 16 |
| Attachment and privacy | 2 | 2 | 4 |
| All | 65 | 65 | 130 |

The final run's SMTP annotations recorded **16 locally accepted messages**, eight per project. Sixteen inquiry cases captured one each, and twelve captured zero. No case captured more than one. In each project five accepted flows produced one generate_lead each (ordinary acceptance, two successful retries, duplicate protection and PDF submission). Three accepted flows per project produced none (denied, withdrawal during completion and withdrawal while waiting for SMTP). The resulting ten conversion commands are application assertions, not GA4 reports. Initial rejected or disconnected attempts, invalid email, invalid attachment, cached success and refresh produced zero new conversions. Earlier focused development runs are excluded from these totals.

Post-run inspection found zero remaining reunion-e2e-* temporary directories and zero PHP processes. All six fixed loopback ports could be rebound. Each inquiry fixture awaited SMTP shutdown and verified the captured message array was empty and the case root gone, including its database and temporary storage. No unexpected external traffic was reported by the browser guard.

| Additional verification | Result |
| --- | --- |
| Node JavaScript | 9 passed, 0 failed or skipped, 226.64 ms |
| Isolated Pest inquiry, navigation, analytics, consent and policy tests | 40 passed, 453 assertions, 5.08 s |
| Vite 5.4.21 production build | 57 modules, passed in 3.46 s |
| PHP syntax | Both browser routers passed |
| git diff --check | Passed with existing CRLF conversion warnings |

Pest supplies the assertion total. The Node and Playwright summaries count test cases. During initial setup a Windows separator difference caused the PHP isolation guard to return 503. The guard now compares resolved paths, and the isolated resources were removed after the failed check. No application defect was reproduced by the final suite.

## Commands

Use the Step 1 prerequisites, the installed Chromium headless shell and PHP CLI with SQLite and Fileinfo. Stop Vite dev, leave ports 18762–18767 free and allow the test worker to bind an ephemeral SMTP port on loopback. No external mail service or configuration file is needed.

```sh
npm run build
npm run test:browser
npm run test:browser -- inquiry
npm run test:browser -- inquiry-lifecycle
npm run test:browser -- inquiry-conversion
npm run test:browser -- inquiry-attachments
npm run test:browser -- inquiry --project=desktop
npm run test:browser -- inquiry --project=mobile
npm run test:browser:report
node --test tests/JavaScript/*.test.js
php vendor/bin/pest tests/Feature/ProjectInquiryTest.php tests/Feature/ProjectInquiryNavigationTest.php tests/Feature/AnalyticsTest.php tests/Feature/CookieConsentTest.php tests/Feature/PolicyPagesTest.php
php -l tests/Browser/inquiry-server.php
php -l tests/Browser/server.php
git diff --check
```

## Deferred and manual verification

The previously reported existing-website URL loss on draft restoration remains deferred. The PDF test exercises a submitted URL without asserting its recovery. The potential early click on footer consent settings before deferred scripts bind remains deferred from Step 3. Check both on real devices and throttled connections. Oversized files, every allowed document type, interrupted uploads, parallel submission races, additional engines and physical devices require separate checks. Mobile here is Chromium Pixel 7 emulation.

Before any production activation obtain explicit authorization for independent real-tag network inspection, property settings and cookie checks. Verify actual consent withdrawal, automatic collection, data redaction and reporting. Review production SMTP, queue, filesystem, cleanup and cache deployment settings separately with controlled recipients. No external verification was performed here.

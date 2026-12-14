# SEO Phase 02 technical report

14 December 2026 · Reunion web & marketing

## 1. Executive summary

**Implementation and local verification are substantially complete. Production release remains pending.** The public site now gates GA4 and Google Maps independently, provides policy pages and measures the inquiry funnel. The owner confirmed real GA4 reception for six events and successful withdrawal in the tested session. The final isolated browser suite passed 130/130 cases. Real lead and contact-click reception remain unverified.

Local GA4 has been disabled again. Both `GA4_ENABLED` and `GA4_DEBUG_MODE` were false in the local environment at review. This says nothing about deployed configuration or cached responses. Policy reconciliation, legal review, deployment and production verification remain open. This report provides neither legal clearance nor production sign-off.

**Evidence conventions.** Sections 2–3 describe expected behavior from source. Section 4 separates recorded automated runs from manual observations supplied by the owner. Section 5 records owner-reported property settings. Later manual results supersede earlier pending items only for the scenarios tested. This documentation review did not rerun suites, access GA4 Admin or change any environment.

## 2. Implemented functionality

### Consent and public information

- Necessary functions remain available. Analytics and external content default to off. Visitors can accept all, reject optional categories, save individual choices or reopen settings from the footer.
- The browser stores a versioned choice in `reunion_consent` for 180 days from selection. Expected attributes are host-only, root path, SameSite=Lax and Secure on HTTPS. Reading does not renew it. Invalid, stale or incompatible choices require a new decision. A failed write leaves the choice effective for the current document with a notice.
- A localStorage timestamp signals other tabs to reread the cookie. Focus, visibility, page restoration and a two-second visible-tab interval provide fallback checks. The contact map stays inert until external content is allowed. Withdrawal removes its iframe.
- Public privacy and cookie pages have dedicated routes, SEO metadata, sitemap entries and links from consent and form surfaces. Inquiry notices cover privacy and attachments. The optional inquiry draft uses separate tab storage.

### Measurement contract

The server supplies approved public page metadata only when enabled with a valid measurement ID. The browser validates it, checks analytics consent and then loads the Google tag directly. Advertising permissions remain denied. Automatic page views are suppressed. The application emits the following events.

| Event | Expected trigger | Event-specific parameters |
| --- | --- | --- |
| `page_view` | First permitted initialization per document | None |
| `view_service` | Service detail view | `service_slug` |
| `view_project` | Project detail view | `project_slug` |
| `quote_cta_click` | Trusted click on a marked inquiry link | `cta_location`, `source_page_type`, plus `service_slug` on service detail |
| `phone_click`, `email_click` | Trusted telephone or email link activation | `link_location` |
| `inquiry_start` | First eligible trusted input or first confirmed forward step | None |
| `inquiry_step` | First confirmed 1 → 2 or 2 → 3 transition per document | `from_step`, `to_step`, `direction=forward` |
| `generate_lead` | Livewire emits `inquiry-sent` after mail transport acceptance | None |

Shared fields use a page type for the title, a canonical public URL with only approved campaign values and an approved referrer origin or blank. Event builders exclude form values, link destinations, attachment details and unrestricted URLs. Review public slugs for sensitive content even when they pass syntax checks.

Denied inquiry actions are consumed without later replay. Withdrawal disables the stream, drops queued events, updates consent for an active tag and expires targeted analytics cookies. The tag may remain in memory. Withdrawal cannot recall earlier transmissions.

## 3. Architecture and modified files

The following paths identify Phase 02 implementation and test surfaces, including existing integration points. The only file added by this review is this report.

| Layer | Files and responsibilities |
| --- | --- |
| Server gate | `config/analytics.php` reads the enable, measurement ID and debug settings. `app/Support/Analytics.php` checks the route, bound models and slugs. `resources/views/layouts/site.blade.php` conditionally renders `reunion-analytics` metadata and the consent UI. |
| Browser runtime | `resources/js/app.js` and `resources/js/inquiry.js` initialize `consent.js` before `analytics.js`. The latter validates event schemas, handles tag loading and listens for trusted clicks and Livewire signals. |
| Policy routing | `routes/web.php` and `app/Http/Controllers/SitemapController.php` expose and list `/politika-privatnosti` and `/politika-kolacica`. |
| Public views | Under `resources/views/`, the Blade templates include `layouts/policy`, `privacy-policy`, `cookie-policy`, `contact`, `partials/cookie-consent`, `partials/policy-links`, `partials/footer` and `partials/nav`. |
| Inquiry and CTA integration | `app/Livewire/ProjectInquiry.php` supplies step and success signals. Blade templates include `livewire/project-inquiry`, `components/form`, `components/page-hero-section`, `components/project-inquiry-cta`, `partials/privacy-notice` and `partials/attachment-notice`. Check the existing `config/inquiry.php` privacy URL override. |
| Regression coverage | `tests/Feature/` includes Analytics, CookieConsent, PolicyPages and ProjectInquiry tests. `tests/JavaScript/` covers both browser modules. `tests/Browser/` contains Playwright specs, fixtures, isolated PHP routers, startup controls and the local SMTP harness. |
| Test configuration | `playwright.config.js`, `package.json`, `package-lock.json` and `.gitignore` cover browser tooling and artifacts. `phpunit.xml` and `tests/TestCase.php` support isolated PHP testing. |

## 4. Automated and manual test results

### Recorded automation

These are historical snapshots with overlapping coverage. Browser totals are cumulative. The local Playwright last-run metadata also reports a pass with no failed IDs.

| Record | Result |
| --- | --- |
| [Technical audit](phase-02-technical-audit.md) | Baseline review of data exposure, inquiry signals and consent boundaries |
| [02A consent](phase-02a-implementation.md) | 89 focused Pest tests passed, 743 assertions. Four Node tests passed. |
| [02B policies](phase-02b-implementation.md) | 92 focused Pest tests passed, 791 assertions. Four Node tests passed. |
| [02C analytics](phase-02c-implementation.md) | 95 focused Pest tests passed, 678 assertions. Node 9/9 and Vite build passed. Full Pest run had 116 passes and **9 failures** across 871 assertions. |
| [02D setup](phase-02d-setup.md) | 6/6 browser smoke cases passed. |
| [02D consent](phase-02d-consent-tests.md) | 56/56 passed including settings, accessibility, tab synchronization, policy pages and Maps. |
| [02D analytics](phase-02d-analytics-tests.md) | 102/102 passed including 46 analytics cases covering gating, events, privacy and resilience. |
| [02D inquiry](phase-02d-inquiry-tests.md) | 130/130 passed in 245.17 seconds, 65 desktop and 65 Pixel 7 emulation. No failures, skips, retries or flaky cases. |

The final inquiry record also reports 40 isolated Pest passes with 453 assertions, Node 9/9, a successful Vite production build, successful PHP syntax checks for both routers and a clean whitespace check with line-ending warnings. The earlier full-suite failures involved four dashboard routing expectations and five unavailable profile endpoints. Later focused runs do not establish resolution.

Playwright used Chromium, loopback servers, intercepted external traffic and synthetic analytics. The 28 inquiry cases covered lifecycle, validation, submission, retries, duplicate protection and attachments. Local SMTP accepted 16 messages. Ten consented flows issued one conversion command each. Six denied or withdrawn flows issued none. No case captured multiple accepted messages. These checks establish application behavior only. Inbox delivery and real GA4 conversion reception require separate evidence.

### Manually verified by the project owner

| Scenario | Observed result |
| --- | --- |
| Fresh visit and optional-cookie rejection | No Google Analytics requests before consent or after rejection. |
| Analytics consent | GA4 activated, communicated with Google and delivered events to DebugView. |
| Event payloads | Verified `page_view`, `view_service`, `view_project`, `quote_cta_click`, `inquiry_start` and `inquiry_step`, including custom event parameters. |
| Inquiry revisits | Revisiting form steps produced no duplicate inquiry events in the tested flow. |
| Analytics cookies | The project owner manually confirmed both cookie names, `reunion_ga` and `reunion_ga_YHJ9B9LCXS`, and a 180-day expiration for each. |
| Withdrawal | Analytics cookies disappeared immediately. No new Google Analytics requests appeared during the subsequent navigation tested. |
| Developer Traffic | No events appeared in standard reports for the tested date range. This supports the reported exclusion. An empty report alone cannot establish that the filter caused the absence. |

## 5. GA4 administrative configuration

The owner reported the following property and stream settings. They were not independently inspected during this review.

| Area | Reported setting |
| --- | --- |
| Collection | Automatic event detection, user-provided data collection and Google Signals disabled |
| Advertising | Advertising personalization disabled |
| Retention | 14 months, reset on new activity disabled. This is separate from the 180-day browser cookie lifetime. |
| Filtering | Developer Traffic exclusion filter active |
| Redaction | Email and sensitive URL parameter redaction configured |
| Definitions | Legacy MonsterInsights custom dimensions archived. Seven new event-scoped custom dimensions created. |
| Key event | `generate_lead` configured as a key event. Real reception remains deferred. |

The expected seven parameter mappings from 02C are `service_slug`, `project_slug`, `cta_location`, `source_page_type`, `link_location`, `from_step` and `to_step`. Verify exact mappings against Admin. The constant `direction` is sent with steps.

## 6. Known limitations and outstanding risks

- **Owner-deferred test.** Real `generate_lead` verification awaits owner approval for a controlled submission. Real `phone_click` and `email_click` checks are also outstanding.
- **Privacy review.** Reconcile privacy sections 2, 3, 7, 8 and 10 and cookie sections 2.2 and 4 with actual activation, identifiers, click and funnel measurement, recipients, transfers, retention, withdrawal limits and effective dates. The cookie disclosure currently describes analytics generically. Legal review remains pending.
- **Production differences.** HTTPS cookie attributes, actual host scope, cached HTML, other scripts and live mail infrastructure remain unverified. Cleanup targets known prefix variants and the configured stream at the root path. It cannot guarantee removal of unrelated, legacy or inaccessible cookies.
- **Coverage limits.** Chromium emulation leaves other engines and physical devices untested. An early footer settings click may precede script binding. The passing regression waits for initialization. Previously reported loss of the existing-website URL on draft restoration remains deferred.
- **Measurement limits.** Blockers, autofill, navigation, retries and storage restrictions can affect counts. Per-document deduplication cannot guarantee exactly-once delivery across sessions. Recheck Livewire signal handling after upgrades. Review the nine earlier Pest failures before release.

## 7. Production deployment checklist

- [ ] Complete policy reconciliation and legal review. Record approval, outstanding test decisions and release owner.
- [ ] Confirm target host, stream ID, Admin mappings, redaction and filter settings. Check for legacy tags or duplicate injection. Validate `INQUIRY_PRIVACY_URL` or use the internal fallback.
- [ ] Review production SMTP, cache locks, upload storage and cleanup. Arrange a controlled recipient before any approved submission test.
- [ ] Save the previous release, manifest, assets and configuration. Run release-candidate PHP, Node and browser checks in isolation and assess any failures.
- [ ] Run `npm run build`. Ship 02A–02C together with matching Blade, PHP, both JavaScript bundles and manifest. Exclude test servers, traces and reports. No Phase 02 database migration is required.
- [ ] Start with `GA4_ENABLED=false` and `GA4_DEBUG_MODE=false`. Refresh Laravel configuration and views with `php artisan config:cache` and `php artisan view:cache`. Refresh route cache if used, restart persistent processes and purge cached HTML.
- [ ] Smoke-test ordinary and inquiry pages with analytics off. Verify consent, Maps, policies, sitemap and absence of analytics metadata and requests. Check private and error responses separately.
- [ ] After authorization, set the intended `GA4_MEASUREMENT_ID` and enable GA4. Keep global debug off. Repeat cache refresh, process restart and HTML purge. Begin the checks below immediately.

## 8. Rollback procedure

1. If consent gating fails, sensitive data appears, tags duplicate or inquiry behavior regresses, set `GA4_ENABLED=false` and leave debug off. Refresh configuration and view caches, restart persistent processes and purge cached HTML.
2. Open fresh ordinary and inquiry documents with a previously granted choice. Confirm that `reunion-analytics` metadata, tag loads and collection requests are absent. Investigate any remaining injection or stale responses.
3. If the fault persists or affects the site beyond analytics, restore the previous matched application, templates, manifest and assets. Keep analytics disabled. Refresh all applicable caches and processes again. No database rollback is expected.
4. Retest navigation, consent controls, Maps, policy links and inquiry functionality. Record the incident and evidence before reactivation. Review any suspected disclosure with the responsible owner.

The switch affects newly rendered pages. Existing tabs can retain loaded code. Disabling metadata alone does not erase cookies or historical GA4 data.

## 9. Post-deployment verification checklist

- [ ] Record release, host, browser, time range and consent state. Use clean profiles and sanitized evidence. Check both entry points on desktop and physical mobile devices.
- [ ] Confirm policy responses, canonical URLs, sitemap entries, footer keyboard access and settings under slow loading. Verify Maps remains blocked until external consent and disappears on withdrawal.
- [ ] Inspect network and storage before choice and after rejection, refresh and navigation. Expect no GA tag or collection traffic. Test analytics-only and external-only choices independently.
- [ ] On HTTPS, record exact consent and analytics cookie names, host/domain, path, Secure, SameSite and expiry. Compare against the 180-day configuration and check that ordinary navigation does not renew the lifetime.
- [ ] With consent, inspect actual requests and controlled DebugView reception for all six previously verified events. Check parameters, one view per document, forward-only steps and absence of sensitive URLs, form data and attachment details.
- [ ] Verify real `phone_click` and `email_click` with `link_location` and no contact destination in event parameters.
- [ ] When authorized, confirm a controlled successful inquiry produces one real `generate_lead` and verify key-event reporting with filter context recorded. Check invalid, failed, repeated and withdrawn flows for unintended conversions. Track this as deferred until completed.
- [ ] Withdraw consent across tabs. Confirm immediate targeted cookie removal, preservation of necessary cookies and drafts, and no new GA requests during navigation, reload and history restoration.
- [ ] Recheck Developer Traffic exclusion with a documented date range and comparison traffic after processing. Confirm normal reporting separately, keep global debug off and record any unresolved exceptions.

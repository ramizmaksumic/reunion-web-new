# Phase 02C — GA4 and inquiry measurement

## Executive summary

Implemented locally, off by default. The primary outcome is a server-confirmed inquiry accepted by the configured transport. It says nothing about inbox delivery or lead quality. No environment, property, consent evidence database, production traffic, policy text or deployment changes. No packages, GTM container, ads integration or new stream.

Use Reunion d.o.o. property 424547807, web stream 6670188862. The audit omitted the final S from G-YHJ9B9LCXS. The owner's corrected value is used in the instructions below.

## Configuration and release

Laravel reads config/analytics.php via the config cache. Keep these defaults locally and during initial rollout.

```dotenv
GA4_ENABLED=false
GA4_MEASUREMENT_ID=
GA4_DEBUG_MODE=false
```

Node tests use synthetic configuration with a mock DOM. For a browser simulation first intercept all external traffic in an isolated browser, stub the Google script locally and block collection endpoints. Use true, G-TEST123456 and false respectively in an isolated process. A synthetic ID alone still requests Google without interception. Restart the server and clear local config cache if necessary. Never use production recipients.

Only after the owner authorizes real verification and the checks below pass, use the following for production.

```dotenv
GA4_ENABLED=true
GA4_MEASUREMENT_ID=G-YHJ9B9LCXS
GA4_DEBUG_MODE=false
```

Optional owner-approved DebugView testing uses these same values with GA4_DEBUG_MODE=true. Confirm developer/internal filters first. Debug mode alone does not exclude visits from normal reports. Check DebugView against Network, then restore local defaults. Production should omit the debug flag from tag configuration.

Release 02A, 02B and 02C together after policy review. Run npm run build, ship manifest and matching assets atomically, refresh Laravel config and view caches (php artisan config:cache and php artisan view:cache), restart persistent workers and purge cached HTML. Check both entry points with the feature off before activation. Never cache public metadata into private/error responses.

Emergency stop — set GA4_ENABLED=false, rebuild config cache, restart persistent processes and purge HTML caches. Verify fresh pages lack reunion-analytics and tag requests. Existing tabs retain their code until navigation or withdrawal. For rollback restore the previous matching code and asset bundle with analytics disabled. No migration rollback. Disabling the feature alone does not erase cookies or historical data.

## Files and architecture

New files include config/analytics.php, app/Support/Analytics.php, resources/js/analytics.js, tests/Feature/AnalyticsTest.php, tests/JavaScript/analytics.test.js and this report.

Changed resources/js/app.js and inquiry.js call the same document-guarded initializer after initializeConsent. Under resources/views, layouts/site.blade.php emits escaped public metadata, partials/nav.blade.php and components/project-inquiry-cta.blade.php mark direct quote links, and livewire/project-inquiry.blade.php marks the component root. app/Livewire/ProjectInquiry.php adds from_step and to_step to the existing focus event. tests/Feature/ProjectInquiryTest.php checks server dispatch and failure cases.

The server requires true and a G- identifier with ten uppercase alphanumerics. Syntax cannot verify stream ownership. Metadata contains ID, debug boolean, type and canonical public location. The analytics route map is a stricter subset of the consent list. It accepts home, services and nine service routes, portfolio and single-portfolio, post and single-post, o-nama, contact, project-inquiry, privacy-policy and cookie-policy. Team paths contain names and are excluded. All other routes including auth, dashboard, admin, profile, documentation, APIs, Livewire requests and error views lack the integration. Dynamic details require persisted bound records and conservative lowercase slugs up to 80 characters with no run of six digits. Audit published slugs for names, tokens and other sensitive content before launch and on publication. Syntax alone cannot classify semantic content.

Public navigation uses full documents. No wire:navigate links were found. Livewire morphs and pagination do not count as page views. Revisit eligibility and teardown before introducing SPA navigation. SEO canonicals remain unchanged.

## Consent and privacy

The existing 180-day ReunionConsent choice and independent Maps category remain unchanged. No tag, GA prefetch, dataLayer commands or interaction queue before analytics consent. A grant dynamically requests direct gtag.js from Google's tag host with no script referrer. Default storage is denied, analytics_storage alone updates to granted. All three advertising permissions remain denied. Signals and ad personalization are disabled in config. No consent record is sent as an event. Consent state is communicated through the consent commands.

A single subscriber handles local changes and existing storage, focus, pageshow and polling synchronization. On denial the module sets window['ga-disable-' + id], drops pending interactions, updates previously active consent to denied and expires only dedicated cookie names. A late load cannot configure while denied. Up to 32 post-grant interactions can wait in memory for script load. Errors discard them. Blocking, navigation and rapid clicks can lose events. Regrant resumes measurement without another config or duplicate page view in the document.

Withdrawal stops application events when observed. Cross-tab notifications may lag, especially in suspended tabs. It cannot recall in-flight requests, remove already executed JS, guarantee silence from third-party code or delete historical data. A fresh full document with denied consent never loads the tag. For immediate isolation after withdrawal, finish or preserve unsaved work and close/reload open site tabs. No forced navigation because contact fields and files are outside drafts and website URL restoration is known to fail. Draft recovery remains untouched.

The module supplies controlled page fields globally, on config and on events. send_page_view is false. Page title is the route type. Locations use SeoUrl::ORIGIN and route paths, collapsing pagination and stripping fragments, service selections, arbitrary parameters and ad identifiers. Only one occurrence per allowed UTM key is considered, with a 24-character cap and exact case-sensitive vocabulary.

- utm_source — google, bing, facebook, instagram, linkedin, newsletter
- utm_medium — organic, social, email, referral, cpc
- utm_campaign — branding, web-design, digitalni-marketing, portfolio

Drop utm_id, utm_term, utm_content and unknown values. Only Google (.com and .ba), Bing, Facebook, Instagram and LinkedIn host roots, including www variants, survive as referrers. Other referrals can look direct, and unlisted campaigns can lose attribution. Extend only with reviewed campaign constants.

No analytics code reads form values, attachments, draft storage, Livewire snapshots or DOM text. No user ID, application session ID, hashed personal data or enhanced conversions. Google still receives network metadata and can assign client and session identifiers. A third-party tag runs in the page and can access the original URL and DOM. Controlled parameters alone cannot guarantee what automatic events, remote settings or future tag versions transmit. **Keep disabled until the actual stream settings and all network payloads are verified.** Stop rollout on any leakage, unexpected destinations or automatic interaction collection.

## Event contract

Every event gets controlled page fields and explicit send_to routing. Internal schema validation rejects extra fields and unknown events.

| Event | Trigger | Additional business parameters |
| --- | --- | --- |
| page_view | First permitted initialization per document | none |
| view_service | Same view on service detail | service_slug from fixed public path |
| view_project | Same view on project detail | project_slug from bound project |
| quote_cta_click | Trusted direct inquiry link click | cta_location (header, mobile_menu, content), source_page_type, service_slug on service details |
| inquiry_start | First trusted form input excluding honeypot and hidden inputs, or first confirmed forward transition | none |
| inquiry_step | First confirmed 1 to 2 or 2 to 3 in this flow | from_step, to_step, direction=forward |
| generate_lead | Livewire inquiry-sent after transport acceptance | none |
| phone_click / email_click | Trusted tel or mailto anchor activation | link_location (header, footer, content) |

The blog CTA to /kontakt is indirect and excluded. Contact uses the quote CTA and no legacy form. Phone text is currently plain text. Existing mailto links include legal pages. Clicks are intent only. Navigation is never delayed.

The inquiry root and Livewire event marker scope server signals. Recheck this implementation detail after Livewire upgrades. Draft restoration, preselection and hydration emit neither trusted input nor confirmed steps. Browser autofill can produce trusted input and requires manual review. Backward movement retains focus behavior and is omitted from the funnel. Failed validation produces no progression. Per-document flags consume starts, forward pairs and completion even when denied, preventing later replay. Only the existing server success dispatch counts. Cached success, error, repeated submit, refresh and success markup do not initiate conversions. Mail fakes exercise the success branch during tests. Client events are not fraud-proof, and delivery cannot be exactly once across reloads, retries, cache failures or blocked requests.

## Property review before enabling

The supplied prior review reported no traffic in its period, Enhanced Measurement off, purchase and legacy dimensions. No live inspection was performed here. Legacy labels alone do not establish prior transmission.

- Verify the correct destination and no linked advertising or extra tag destinations. Keep Enhanced Measurement off including history page views, form interactions, outbound clicks, search, downloads, video and scroll. Check Google tag automatic event detection, cross-domain linker and user-provided data collection separately. Disable automatic PII collection, Signals, advertising personalization and enhanced conversions.
- Review URL and email redaction as additional protection, internal/developer traffic filters, retention and reset settings, legacy definitions and purchase with the owner. Do not reuse sensitive dimensions.
- Recommend generate_lead as primary key event. Keep phone_click and email_click secondary. Suggested event-scoped dimensions are service_slug, project_slug (monitor cardinality), cta_location, source_page_type, link_location, from_step and to_step. Constant direction needs no dimension.
- Reference [Google configuration fields](https://developers.google.com/analytics/devguides/collection/ga4/reference/config), [consent controls](https://developers.google.com/tag-platform/security/guides/consent) and [measurement disable flag](https://developers.google.com/tag-platform/security/guides/privacy).

## Cookies, policies and evidence

Expected only, with **no real browser observations**. Dedicated prefix reunion, host scope (cookie_domain none), path /, requested expiry 15,552,000 seconds (180 days), cookie_update false. Verify actual names, scope, renewal and expiry in each supported browser. Browser restrictions and tag behavior can shorten or change these values.

| Expected candidate | Purpose |
| --- | --- |
| reunion_ga | Analytics client recognition |
| reunion_ga_YHJ9B9LCXS | Stream session state |

Cleanup covers single and double underscore prefix variants on the configured root path, host and applicable Reunion parent domain. Do not delete shared unprefixed _ga cookies. Confirm the actual tag honors the prefix and cleanup before release. No other path is configured. Check that reunion_consent, XSRF-TOKEN, Laravel session, unrelated cookies and inquiry draft survive. GA4 server retention is separate and unverified.

Draft privacy sections 2, 3, 7, 8 and 10 and cookie sections 2.2 and 4 need final reconciliation. Prior consent, optional analytics, traffic, engagement, successful quote requests, withdrawal and exclusion of form content match the intent. Align present-tense language with activation, describe click and funnel measurement, identifiers, network processing, withdrawal limits and verified cookie inventory. Confirm retention, recipient and transfer disclosures with legal review. No final effective date or compliance conclusion.

The browser choice alone is limited evidence. Separately consider a first-party receipt with random reference, policy and banner versions, category decisions, timestamp and withdrawal history. Review minimization, retention, access control and deletion before implementing. Avoid IP, user agent, inquiry linkage and analytics transmission.

## Verification record

- Automated — 95 focused Pest tests passed (678 assertions), covering analytics, inquiry, consent, policies, public SEO, sitemap and access. SQLite in memory, isolated mail. Full suite 116 passed and 9 failed (871 assertions). Four auth tests expect dashboard routing and five profile tests expect unavailable profile endpoints. No auth or profile changes.
- Automated — node --test tests/JavaScript/*.test.js passed 9/9. Simulated DOM, consent subscribers, Livewire events, cookie writes and tag commands only. No real Google script, browser or production mail.
- Build — npm run build passed (Vite 5.4.21, 57 modules) after sandbox access retry. git diff --check passed with line-ending warnings.
- Manual — source and generated build output reviewed. Browser behavior, Google requests, actual cookies, delivery, DebugView, property settings and legal sign-off remain pending.

## Pending browser checklist

Use a clean disposable profile, synthetic inputs, preserved Network logs, storage inspector and local interception first. For success use a local SMTP capture server with external relay disabled and a test-only recipient. The application rejects log and array transports outside unit tests.

1. Fresh load with enabled mock configuration and no choice. Inspect head, Network and cookies for zero GA activity including preconnects.
2. Reject optional categories, reload, interact and confirm the same.
3. Enable external only. Maps may load, analytics stays absent.
4. Enable analytics only. Expect one script, denied advertising, one current view and no Maps.
5. Accept all, reopen and resave. Confirm no duplicate listeners or config.
6. Navigate home, listings, article, about, contact, inquiry and both policies. Check controlled titles and paths.
7. Count page_view per document across late grant, regrant, reload, browser history, pagination and Livewire updates.
8. Visit service and project details. Match each slug and single detail event against the published record.
9. Click desktop header, mobile menu and content quote CTAs. Check source, normal navigation and exclusion of the indirect blog link.
10. Try preselection, restore a draft, edit an answer, fail validation, advance, go back and advance again. Check focus, one start and unique forward pairs.
11. Test invalid input, disconnected SMTP, accepted local SMTP, double submit, refresh and denied submission followed by consent. Only the granted accepted event counts once.
12. Test legal mailto and a local fixture tel link. Cancel external handlers and inspect location-only payloads.
13. Inspect every request including automatic events, headers, batched bodies, landing and exit. Seed synthetic canaries in referrer, query, fragment, fields and attachment names. Confirm only listed campaigns survive and no original private data appears.
14. Withdraw while loading and after configuration. Verify disable flag, denied state, discarded events and no new measurement. Retest on fresh navigation.
15. Repeat across two tabs including a background tab and focus return. Check polling with storage notifications unavailable.
16. Record actual cookie names, domains, paths, expiry and renewal. Verify scoped deletion and preservation of necessary storage.
17. With prior consent visit auth, admin, documentation, private, API and missing routes. Check redirect destinations separately.
18. Repeat on mobile browsers including menu, touch input, autofill, keyboard and consent dialog.
19. Block or delay the script. Verify no errors affecting forms, navigation, draft or preferences.
20. Toggle Maps independently before and after analytics withdrawal. Confirm iframe removal follows external consent alone.

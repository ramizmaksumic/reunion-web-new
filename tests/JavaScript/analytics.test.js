import test from 'node:test';
import assert from 'node:assert/strict';
import { initializeAnalytics, validEvent } from '../../resources/js/analytics.js';

function browser(type = 'inquiry', path = '/zatrazi-ponudu', initial = false) {
    let allowed = initial;
    const listeners = {};
    const scripts = [], deletions = [];
    function addEventListener(name, fn) {
        (listeners[name] ??= []).push(fn);
    }
    const page = { type, location: 'https://reunionagencija.com' + path, id: 'G-TEST123456' };
    global.document = {
        addEventListener, querySelector: () => ({ content: JSON.stringify(page) }),
        get cookie() { return 'reunion_ga=a; reunion_ga_TEST123456=b; _ga=x; reunion_consent=y; XSRF-TOKEN=z; laravel_session=v'; },
        set cookie(value) { deletions.push(value); },
        referrer: 'https://www.google.ba/private?name=secret',
        createElement: () => ({}), head: { append: script => scripts.push(script) },
    };
    global.window = {
        addEventListener,
        location: { hostname: 'localhost', search: '?utm_source=google&utm_medium=a%40b.com&utm_campaign=12345678&gclid=secret&service=secret#secret' },
        ReunionConsent: { has: key => key === 'analytics' && allowed, subscribe: fn => addEventListener('sync', fn) },
    };
    function fire(type, detail = {}, target = { matches: () => true }, isTrusted = true) {
        for (const fn of listeners[type] ?? []) fn({ type, detail, target, isTrusted, __livewire: { name: type } });
    }
    initializeAnalytics();
    initializeAnalytics();
    const events = () => (window.dataLayer ?? []).filter(args => args[0] === 'event');
    return {
        scripts, deletions, fire, events, names: () => events().map(args => args[1]),
        sync(analytics, external = false) { allowed = analytics; fire('sync', { analytics, external }); },
        click(protocol, quote) {
            fire('click', {}, { closest: () => ({ protocol, dataset: { quote }, href: 'secret', closest: () => null }) });
        },
    };
}

test('reject, external only, accept, cross-tab subscriber withdrawal and regrant', () => {
    const b = browser();
    b.sync(false);
    b.sync(false, true);
    b.click('tel:');
    b.fire('inquiry-sent');
    assert.equal(window.dataLayer, undefined);
    assert.equal(b.scripts.length, 0);
    b.sync(true, true);
    b.sync(true);
    assert.equal(b.scripts.length, 1);
    b.scripts[0].onload();
    b.fire('inquiry-sent');
    b.sync(false);
    assert.equal(window['ga-disable-G-TEST123456'], true);
    b.click('mailto:');
    b.sync(true);
    b.click('tel:');
    b.click('mailto:');
    assert.deepEqual(b.names(), ['page_view', 'phone_click', 'email_click']);
    assert.ok(b.deletions.length && b.deletions.every(v => /^reunion_ga(_TEST123456)?=; Max-Age=0; Path=\//.test(v)));
    assert.ok(!JSON.stringify(window.dataLayer).includes('secret'));
    assert.equal(window.dataLayer.filter(a => a[0] === 'config').length, 1);
    assert.equal(window.dataLayer.find(a => a[0] === 'config')[2].send_page_view, false);
    for (const a of window.dataLayer.filter(a => a[0] === 'consent')) {
        for (const key of ['ad_storage', 'ad_user_data', 'ad_personalization']) assert.equal(a[2][key], 'denied');
    }
});

test('withdraw during load discards pending events, blocked script stays inert', () => {
    const b = browser();
    b.sync(true);
    b.fire('inquiry-sent');
    b.sync(false);
    b.scripts[0].onload();
    assert.ok(!window.dataLayer.some(a => a[0] === 'config'));
    b.sync(true);
    assert.deepEqual(b.names(), ['page_view']);
    const blocked = browser();
    blocked.sync(true);
    blocked.scripts[0].onerror();
    blocked.click('tel:');
    assert.deepEqual(blocked.names(), []);
});

test('social media management and digital marketing keep distinct service slugs', () => {
    for (const slug of ['vodjenje-drustvenih-mreza', 'digitalni-marketing']) {
        const b = browser('service_detail', '/' + slug, false);
        b.sync(true);
        b.scripts[0].onload();
        b.sync(true);
        b.click('https:', 'content');
        b.sync(false);
        b.click('https:', 'content');
        assert.deepEqual(b.names(), ['page_view', 'view_service', 'quote_cta_click']);
        assert.equal(b.events()[1][2].service_slug, slug);
        assert.equal(b.events()[2][2].service_slug, slug);
    }
});

test('maintenance sends the approved slug once per view and on the generic CTA', () => {
    const b = browser('service_detail', '/odrzavanje-web-stranica', false);
    assert.equal(b.scripts.length, 0);
    b.sync(true);
    b.scripts[0].onload();
    b.sync(true);
    b.click('https:', 'content');
    assert.deepEqual(b.names(), ['page_view', 'view_service', 'quote_cta_click']);
    assert.equal(b.events()[1][2].service_slug, 'odrzavanje-web-stranica');
    assert.equal(b.events()[2][2].service_slug, 'odrzavanje-web-stranica');
    assert.equal(b.events()[2][2].source_page_type, 'service_detail');
});

test('SEO uses the approved path after consent and stops tracking on withdrawal', () => {
    const b = browser('service_detail', '/seo-optimizacija', false);
    b.sync(true);
    b.scripts[0].onload();
    b.sync(true);
    b.click('https:', 'content');
    b.sync(false);
    b.click('https:', 'content');
    assert.deepEqual(b.names(), ['page_view', 'view_service', 'quote_cta_click']);
    assert.equal(b.events()[1][2].service_slug, 'seo-optimizacija');
    assert.equal(b.events()[2][2].service_slug, 'seo-optimizacija');
});

test('web shop uses the approved path slug and a single consented view', () => {
    const b = browser('service_detail', '/izrada-web-shopa', false);
    assert.equal(b.scripts.length, 0);
    b.sync(true);
    b.scripts[0].onload();
    b.sync(true);
    b.click('https:', 'content');
    assert.deepEqual(b.names(), ['page_view', 'view_service', 'quote_cta_click']);
    assert.equal(b.events()[1][2].service_slug, 'izrada-web-shopa');
    assert.equal(b.events()[2][2].service_slug, 'izrada-web-shopa');
    assert.equal(b.events()[2][2].source_page_type, 'service_detail');
});

test('trusted details, fixed campaign vocabulary, controlled CTA and sanitized page fields', () => {
    const b = browser('service_detail', '/izrada-web-stranica', true);
    b.scripts[0].onload();
    b.click('https:', 'secret');
    b.click('https:', 'mobile_menu');
    assert.deepEqual(b.names(), ['page_view', 'view_service', 'quote_cta_click']);
    const params = b.events()[2][2];
    assert.equal(params.page_location, 'https://reunionagencija.com/izrada-web-stranica?utm_source=google');
    assert.equal(params.page_referrer, 'https://google.ba/');
    assert.equal(params.service_slug, 'izrada-web-stranica');
    const p = browser('project_detail', '/portfolio/single/public-project', true);
    p.scripts[0].onload();
    assert.deepEqual(p.names(), ['page_view', 'view_project']);
    assert.equal(p.events()[1][2].project_slug, 'public-project');
});

test('synthetic restoration ignored, trusted input starts once, only unique forward transitions and one success', () => {
    const b = browser();
    b.sync(true);
    b.scripts[0].onload();
    const field = { matches: () => true, closest: () => true, value: 'secret' };
    b.fire('input', {}, field, false);
    b.fire('inquiry-step', {});
    assert.deepEqual(b.names(), ['page_view']);
    b.fire('input', {}, field);
    b.fire('input', {}, field);
    for (const [from_step, to_step] of [[1,2],[2,1],[1,2],[2,3]]) b.fire('inquiry-step', { from_step, to_step });
    assert.deepEqual(b.names(), ['page_view', 'inquiry_start', 'inquiry_step', 'inquiry_step']);
    assert.equal(b.events()[2][2].to_step, 2);
    b.fire('inquiry-sent', { email: 'secret' });
    b.fire('inquiry-sent');
    assert.equal(b.names().filter(n => n === 'generate_lead').length, 1);
    assert.ok(!JSON.stringify(window.dataLayer).includes('secret'));
});

test('preselected service starts on successful progression and invalid payloads fail closed', () => {
    const b = browser();
    b.sync(true);
    b.scripts[0].onload();
    b.fire('inquiry-step', { from_step: 1, to_step: 2 });
    assert.deepEqual(b.names(), ['page_view', 'inquiry_start', 'inquiry_step']);
    assert.equal(validEvent('purchase', {}, 'inquiry'), false);
    assert.equal(validEvent('generate_lead', { name: 'secret' }, 'inquiry'), false);
    assert.equal(validEvent('email_click', { link_location: 'a@b.com' }, 'legal'), false);
});

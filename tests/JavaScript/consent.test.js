import assert from 'node:assert/strict';
import { test } from 'node:test';
import { initializeConsent } from '../../resources/js/consent.js';

const day = 86_400_000;
const signalKey = 'reunion:consent-changed';

function element(properties = {}) {
    return Object.defineProperties(new EventTarget(), Object.getOwnPropertyDescriptors(properties));
}

function fixture(shared = {}, protocol = 'https:') {
    const banner = element({ hidden: true });
    const form = element();
    const close = element();
    const footer = element({ isConnected: true, closest: () => null, focus() { this.focused = true; } });
    const customize = element({ isConnected: true, closest: () => banner.hidden ? banner : null, focus() {} });
    const all = element({ dataset: { consentChoice: 'all' }, closest: () => null });
    const none = element({ dataset: { consentChoice: 'none' }, closest: () => null });
    const analytics = element({ name: 'analytics' });
    const external = element({ name: 'external' });
    const notice = element();
    const dialog = element({
        open: false,
        showModal() { this.open = true; },
        close() { this.open = false; this.dispatchEvent(new Event('close')); },
        querySelector(selector) {
            return { '[data-consent-save]': form, '[data-consent-close]': close, '[name="analytics"]': analytics, '[name="external"]': external }[selector];
        },
    });
    const placeholder = element();
    const allowMap = element();
    const mount = element({
        focus() {},
        querySelector() { return this.frame; },
        append(frame) { this.frame = frame; },
    });
    const template = { content: { querySelector: () => ({
        cloneNode: () => ({ dataset: { src: 'https://www.google.com/maps/embed?test' }, remove() { mount.frame = null; } }),
    }) } };
    const map = {
        querySelector: selector => ({
            '[data-map-placeholder]': placeholder, '[data-map-mount]': mount, '[data-map-allow]': allowMap, template,
        })[selector],
    };
    const root = {
        querySelector: selector => ({ '[data-consent-banner]': banner, dialog, '[data-consent-notice]': notice })[selector],
        querySelectorAll: () => [all, none],
    };
    const doc = element({
        get cookie() { return shared.cookie ?? ''; },
        set cookie(value) {
            shared.lastWrite = value;
            shared.cookie = value.split(';')[0];
        },
        activeElement: customize,
        querySelector: selector => ({
            '[data-cookie-consent]': root, '[data-consent-map]': map, 'footer [data-consent-open]': footer,
        })[selector],
        querySelectorAll: () => [footer, customize],
    });
    const win = element({ setInterval(callback) { this.tick = callback; } });
    function run(callback) {
        globalThis.document = doc;
        globalThis.window = win;
        globalThis.location = { protocol };
        Object.defineProperty(globalThis, 'localStorage', {
            configurable: true,
            value: { setItem(key, value) { shared.signal = { key, value }; } },
        });
        return callback();
    }
    run(initializeConsent);
    const fire = (target, type) => run(() => target.dispatchEvent(new Event(type, { cancelable: true })));
    return { api: win.ReunionConsent, win, doc, banner, dialog, footer, form, close, all, none, analytics, external, mount, placeholder, allowMap, fire, run };
}

const denied = { necessary: true, analytics: false, external: false, hasChoice: true };

test('first visit, accept all, reload, refuse, and reload without renewal', () => {
    const shared = {};
    const tab = fixture(shared);
    assert.equal(tab.banner.hidden, false);
    assert.deepEqual(tab.api.getSettings(), { ...denied, hasChoice: false });
    assert.equal(tab.api.has('unknown'), false);
    assert.equal(tab.mount.frame, undefined);
    tab.run(initializeConsent);
    assert.equal(tab.win.ReunionConsent, tab.api);

    tab.fire(tab.all, 'click');
    assert.deepEqual(tab.api.getSettings(), { ...denied, analytics: true, external: true });
    assert.equal(tab.mount.frame.src, 'https://www.google.com/maps/embed?test');
    assert.match(shared.lastWrite, /; Max-Age=15552000; Path=\/; SameSite=Lax; Secure$/);
    const original = shared.lastWrite;
    const reload = fixture(shared);
    assert.equal(reload.banner.hidden, true);
    assert.equal(reload.api.has('external'), true);
    assert.equal(shared.lastWrite, original);

    reload.run(() => reload.api.openSettings());
    reload.fire(reload.none, 'click');
    assert.deepEqual(reload.api.getSettings(), denied);
    assert.equal(reload.mount.frame, null);
    assert.equal(fixture(shared).banner.hidden, true);
});

test('individual settings, dismiss without saving, and map opt-in preserve analytics', () => {
    const shared = {};
    const tab = fixture(shared, 'http:');
    const changes = [];
    const unsubscribe = tab.api.subscribe(settings => changes.push(settings));
    tab.fire(tab.footer, 'click');
    tab.analytics.checked = true;
    tab.fire(tab.close, 'click');
    assert.equal(tab.api.has('analytics'), false);

    tab.fire(tab.footer, 'click');
    tab.analytics.checked = true;
    tab.fire(tab.form, 'click');
    assert.deepEqual(tab.api.getSettings(), { ...denied, analytics: true });
    assert.doesNotMatch(shared.lastWrite, /; Secure/);
    tab.fire(tab.allowMap, 'click');
    assert.equal(tab.api.has('analytics'), true);
    assert.equal(tab.api.has('external'), true);
    assert.equal(tab.placeholder.hidden, true);
    assert.equal(changes.length, 2);
    unsubscribe();
    tab.fire(tab.none, 'click');
    assert.equal(changes.length, 2);
});

test('rejects malformed, expired, future and mismatched consent records', () => {
    const valid = { version: 1, chosenAt: Date.now(), analytics: true, external: true };
    const invalid = [
        '%', JSON.stringify(null),
        ...[
            { ...valid, chosenAt: Date.now() - 180 * day },
            { ...valid, chosenAt: Date.now() + day },
            { ...valid, version: 2 },
            { ...valid, external: 'true' },
        ].map(value => encodeURIComponent(JSON.stringify(value))),
    ];
    for (const value of invalid) {
        const tab = fixture({ cookie: 'reunion_consent=' + value });
        assert.equal(tab.banner.hidden, false);
        assert.equal(tab.api.has('external'), false);
        assert.equal(tab.mount.frame, undefined);
    }
});

test('syncs other tabs through the storage signal and cookie polling fallback', () => {
    const shared = {};
    const first = fixture(shared);
    const second = fixture(shared);
    first.fire(first.allowMap, 'click');
    assert.equal(shared.signal.key, signalKey);
    const signal = new Event('storage');
    Object.defineProperty(signal, 'key', { value: signalKey });
    second.run(() => second.win.dispatchEvent(signal));
    assert.equal(second.api.has('external'), true);
    assert.ok(second.mount.frame);

    first.fire(first.none, 'click');
    second.run(() => second.win.tick());
    assert.equal(second.api.has('external'), false);
    assert.equal(second.mount.frame, null);
    assert.equal(second.placeholder.hidden, false);
});

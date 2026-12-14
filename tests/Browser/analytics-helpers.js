import { test as guarded, expect, tagURL } from './fixtures.js';
import { origins } from './origins.js';
import { analyticsBox, banner, button, customize, dialog, externalBox, settings } from './consent-helpers.js';

export const id = 'G-TEST123456';
export const meta = 'meta[name="reunion-analytics"]';
export const test = guarded.extend({
    baseURL: origins.enabled,
    observe: [async ({ context }, use) => {
        const errors = [];
        context.on('weberror', error => errors.push(error.error().name));
        await context.addInitScript(() => {
            window.__doc = performance.timeOrigin + ':' + Math.random();
            window.__tagErrors = 0;
            window.addEventListener('error', e => {
                if (e.target?.src === 'https://www.googletagmanager.com/gtag/js?id=G-TEST123456') window.__tagErrors++;
            }, true);
            // Preserve trusted propagation for the application's delegated listener.
            document.addEventListener('click', e => {
                const anchor = e.target.closest('a');
                if (anchor && ['tel:', 'mailto:'].includes(anchor.protocol)) e.preventDefault();
            }, true);
        });
        await use();
        expect(errors, 'Uncaught page errors').toEqual([]);
    }, { auto: true }],
});
export { expect };

export const accept = page => button(banner(page), 'Prihvati sve').click();
export const reject = page => button(banner(page), 'Odbij neobavezne').click();
export const disabled = page => page.evaluate(() => window['ga-disable-G-TEST123456']);
export const email = page => page.getByRole('article').getByRole('link', { name: 'info@reunionagencija.com' }).first().click();

export async function choose(page, analytics, external = false) {
    // A navigation can commit before the deferred Vite module binds the footer.
    await page.waitForFunction(() => Boolean(window.ReunionConsent));
    await (await banner(page).isVisible() ? customize(page) : settings(page)).click();
    await analyticsBox(page).setChecked(analytics);
    await externalBox(page).setChecked(external);
    await button(dialog(page), 'Sačuvaj postavke').click();
    await expect(dialog(page)).toBeHidden();
    await expect.poll(() => page.evaluate(() => window.ReunionConsent.getSettings()))
        .toEqual({ necessary: true, analytics, external, hasChoice: true });
}

export async function inactive(page, tag, count = 0, preserved = []) {
    await page.waitForLoadState('load');
    await page.waitForFunction(() => Boolean(window.ReunionConsent));
    await expect(page.locator('script[src*="googletagmanager"]')).toHaveCount(0);
    expect(await page.evaluate(() => [typeof window.dataLayer, typeof window.__mockLoads])).toEqual(['undefined', 'undefined']);
    expect(tag.requests).toHaveLength(count);
    const cookies = await page.context().cookies();
    const analyticsCookies = list => list.filter(c => /^(reunion_)?_?ga(?:_|$)/.test(c.name));
    expect(analyticsCookies(cookies)).toEqual(analyticsCookies(preserved));
}

export const consent = (granted, action = 'update') => ['consent', action, {
    analytics_storage: granted ? 'granted' : 'denied',
    ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied',
}];
export const fields = (type, path, referrer = '') => ({
    page_title: type, page_location: 'https://reunionagencija.com' + path, page_referrer: referrer,
});
export const event = (pageFields, name, params = {}) =>
    ['event', name, { ...pageFields, ...params, send_to: id }];

export function initial(f) {
    return [
        consent(false, 'default'), consent(true), ['js', expect.any(Date)], ['set', f],
        ['config', id, {
            ...f, send_page_view: false, allow_google_signals: false, allow_ad_personalization_signals: false,
            cookie_prefix: 'reunion', cookie_domain: 'none', cookie_path: '/', cookie_expires: 15552000, cookie_update: false,
        }],
        event(f, 'page_view'),
    ];
}

export const commands = page => page.evaluate(() => window.dataLayer?.map(args => Array.from(args)) ?? []);

export async function initialized(page, expected) {
    await expect.poll(() => commands(page)).toEqual(expected);
    await expect(page.locator('script[src*="googletagmanager"]')).toHaveCount(1);
    await expect(page.locator('script[src*="googletagmanager"]')).toHaveAttribute('src', tagURL);
    expect(await page.evaluate(() => window.__mockLoads)).toBe(1);
    expect(await disabled(page)).toBe(false);
}

import { test, expect, reject, choose, inactive, fields, initial, initialized, commands, event } from './analytics-helpers.js';
import { footer, dialog, settings } from './consent-helpers.js';

const services = [
    'izrada-web-stranica', 'izrada-web-shopa', 'izrada-web-aplikacija', 'odrzavanje-web-stranica',
    'digitalni-marketing', 'seo-optimizacija', 'google-ads', 'vodjenje-drustvenih-mreza',
    'branding', 'pr-komunikacija', 'foto-video', 'team-building',
];

async function checkLinks(page) {
    const links = selector => footer(page).locator(selector).evaluateAll(nodes => nodes.map(a => a.getAttribute('href')));
    expect(await links('.footer-columns nav a')).toEqual(services.map(slug => new URL('/' + slug, page.url()).href));
    expect(await links('address a')).toEqual(['tel:+38761091118', 'tel:+38761910161', 'mailto:info@reunionagencija.com']);
    expect(await links('.footer-social nav a')).toEqual([
        'https://www.facebook.com/Reunionmarketingagencija',
        'https://www.instagram.com/reunion_agencija/',
        'https://www.linkedin.com/company/reunion-marketing-agencija/',
    ]);
    expect(await links('.footer-legal a')).toEqual(['/politika-privatnosti', '/politika-kolacica'].map(path => new URL(path, page.url()).href));
    await expect(footer(page).locator('h1')).toHaveCount(0);
    await expect(footer(page).locator('.footer-brand svg')).toHaveCount(0);
    await expect(footer(page).locator('.footer-tagline')).toHaveCSS('color', 'rgb(169, 154, 255)');
    await expect(footer(page).locator('.footer-legal')).toContainText('© ' + new Date().getFullYear());
}

test('footer links and column layout across public pages', async ({ page }) => {
    test.setTimeout(90000);
    await page.route('**/storage/fixture.jpg', route => route.fulfill({ path: 'public/images/logo.png' }));
    for (const path of ['/', '/usluge', '/izrada-web-stranica', '/portfolio/single/browser-project',
        '/novosti/browser-post', '/kontakt', '/zatrazi-ponudu', '/politika-privatnosti']) {
        expect((await page.goto(path)).status(), path).toBe(200);
        await page.waitForFunction(() => Boolean(window.ReunionConsent));
        if (path === '/') await reject(page);
        await checkLinks(page);
        await page.evaluate(() => document.fonts.ready);
        for (const width of [320, 360, 390, 430, 768, 1024, 1280, 1440, 1920]) {
            await page.setViewportSize({ width, height: 900 });
            const layout = await footer(page).evaluate(root => {
                const columns = [...root.querySelector('.footer-columns').children];
                const outside = [...root.querySelectorAll('*:not(.sr-only)')].filter(node => {
                    const box = node.getBoundingClientRect();
                    return box.width && (box.left < -1 || box.right > innerWidth + 1 || node.scrollWidth > node.clientWidth + 1);
                });
                return {
                    count: new Set(columns.map(node => node.offsetLeft)).size,
                    overflow: outside.map(node => node.tagName),
                };
            });
            expect(layout, path + ' at ' + width).toEqual({ count: width >= 1280 ? 4 : width >= 640 ? 2 : 1, overflow: [] });
        }
        await settings(page).click();
        await expect(dialog(page)).toBeVisible();
        await page.keyboard.press('Escape');
        await expect(settings(page)).toBeFocused();
        const top = footer(page).locator('[href="#site-top"]');
        await top.focus();
        await page.keyboard.press('Tab');
        await page.keyboard.press('Shift+Tab');
        await expect(top).toBeFocused();
        await expect(top).not.toHaveCSS('outline-style', 'none');
        await page.keyboard.press('Enter');
        await expect.poll(() => page.evaluate(() => scrollY)).toBe(0);
    }
});

test('footer contact links report one event per click only with consent', async ({ page, tag }) => {
    await page.goto('/');
    await page.waitForFunction(() => Boolean(window.ReunionConsent));
    const contact = footer(page).locator('address a');
    await reject(page);
    for (const link of await contact.all()) await link.click();
    await inactive(page, tag);
    tag.expected = 1;
    await choose(page, true);
    const home = fields('home', '/');
    await initialized(page, initial(home));
    for (const link of await contact.all()) await link.click();
    expect(await commands(page)).toEqual([...initial(home),
        ...['phone_click', 'phone_click', 'email_click'].map(name => event(home, name, { link_location: 'footer' })),
    ]);
});

test.describe('without JavaScript', () => {
    test.use({ javaScriptEnabled: false });
    test('footer stays expanded and native top link works', async ({ page }) => {
        await page.goto('/');
        await checkLinks(page);
        for (const link of await footer(page).locator('a').all()) await expect(link).toBeVisible();
        await footer(page).locator('[href="#site-top"]').click();
        await expect.poll(() => page.evaluate(() => scrollY)).toBe(0);
    });
});

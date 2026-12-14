import { test, expect } from './fixtures.js';
import { banner, button, checkDialog, cookie, customize, dialog, footer, fresh, settings, state } from './consent-helpers.js';

const policies = [
    ['/politika-privatnosti', 'Politika privatnosti'],
    ['/politika-kolacica', 'Politika kolačića'],
];

async function verifyPolicy(page, path, name) {
    await expect(page).toHaveURL(path);
    await expect(page.getByRole('heading', { level: 1, name, exact: true })).toBeVisible();
    await expect(page.getByRole('article').getByRole('heading', { level: 2 }).first()).toBeVisible();
}

for (const [path, name] of policies) {
    test(name + ' opens in a new tab from banner and preferences without consent', async ({ page }) => {
        await page.goto('/');
        for (const source of [banner, dialog]) {
            if (source === dialog) await customize(page).click();
            const popup = page.waitForEvent('popup');
            await source(page).getByRole('link', { name: name + ' (nova kartica)' }).click();
            const tab = await popup;
            await verifyPolicy(tab, path, name);
            await fresh(tab);
            await tab.close();
            await page.bringToFront();
            await expect(page).toHaveURL('/');
            await expect(source(page)).toBeVisible();
            expect(await cookie(page)).toBeUndefined();
        }
    });

    test(name + ' footer navigation keeps saved rejection and settings available', async ({ page }) => {
        await page.goto('/');
        await button(banner(page), 'Odbij neobavezne').click();
        const saved = await cookie(page);
        await footer(page).getByRole('link', { name, exact: true }).click();
        await verifyPolicy(page, path, name);
        await state(page);
        expect(await cookie(page)).toEqual(saved);
        await settings(page).click();
        await checkDialog(page, false, false);
    });
}

test.describe('server-rendered legal content', () => {
    test.use({ javaScriptEnabled: false });
    for (const [path, name] of policies) {
        test(name + ' works without JavaScript', async ({ page }) => {
            const response = await page.goto(path);
            expect(response.status()).toBe(200);
            await verifyPolicy(page, path, name);
            expect(await cookie(page)).toBeUndefined();
        });
    }
});

test('cookie table scroll stays inside its region', async ({ page, isMobile }) => {
    await page.goto('/politika-kolacica');
    await fresh(page);
    const region = page.getByRole('region', { name: 'Neophodni kolačići' });
    await expect(region.getByRole('table')).toBeVisible();
    await page.evaluate(() => document.fonts.ready);
    const sizes = await region.evaluate(el => {
        el.scrollLeft = el.scrollWidth;
        const root = document.documentElement;
        return { overflow: root.scrollWidth - root.clientWidth, scrolled: el.scrollLeft };
    });
    expect(sizes.overflow).toBe(0);
    if (isMobile) expect(sizes.scrolled).toBeGreaterThan(0);
});

import { test, expect } from './fixtures.js';
import { analyticsBox, banner, blockedMap, button, checkDialog, cookie, customize, decode,
    dialog, externalBox, fresh, save, settings, state } from './consent-helpers.js';

test('fresh visitor can navigate without choosing', async ({ page }) => {
    await page.goto('/');
    await fresh(page);
    const menu = page.getByRole('button', { name: 'Glavni meni' });
    if (await menu.isVisible()) await menu.click();
    const contact = page.getByRole('banner').getByRole('link', { name: 'Kontakt', exact: true });
    await contact.evaluate(link => link.scrollIntoView({ block: 'start' }));
    await contact.click();
    await expect(page).toHaveURL('/kontakt');
    await fresh(page);
    await blockedMap(page);
});

for (const enabled of [false, true]) {
    const action = enabled ? 'Prihvati sve' : 'Odbij neobavezne';
    test(action + ' persists for 180 days without renewal', async ({ page }) => {
        await page.goto('/');
        await fresh(page);
        const before = await page.evaluate(() => Date.now());
        await button(banner(page), action).click();
        await state(page, enabled, enabled);
        const saved = await cookie(page);
        expect(saved).toMatchObject({ name: 'reunion_consent', path: '/', sameSite: 'Lax', secure: false });
        const { chosenAt } = decode(saved);
        expect(Number.isSafeInteger(chosenAt)).toBe(true);
        expect(chosenAt).toBeGreaterThanOrEqual(before);
        expect(chosenAt).toBeLessThanOrEqual(await page.evaluate(() => Date.now()));
        expect(Math.abs(saved.expires - chosenAt / 1000 - 180 * 86400)).toBeLessThan(3);
        await page.reload();
        await state(page, enabled, enabled);
        expect(await cookie(page)).toEqual(saved);
        await page.goto(enabled ? '/politika-privatnosti' : '/kontakt');
        await state(page, enabled, enabled);
        expect(await cookie(page)).toEqual(saved);
        if (!enabled) await blockedMap(page);
    });
}

for (const analytics of [false, true]) {
    for (const external of [false, true]) {
        test('save and discard changes — analytics=' + analytics + ', external=' + external, async ({ page }) => {
            await page.goto('/');
            await customize(page).click();
            await checkDialog(page, false, false);
            await save(page, analytics, external);
            const saved = await cookie(page);
            await settings(page).click();
            await checkDialog(page, analytics, external);
            await analyticsBox(page).setChecked(!analytics);
            await externalBox(page).setChecked(!external);
            await button(dialog(page), 'Zatvori').click();
            await state(page, analytics, external);
            expect(await cookie(page)).toEqual(saved);
            await settings(page).click();
            await checkDialog(page, analytics, external);
        });
    }
}

for (const invalid of ['malformed', 'expired', 'unsupported version']) {
    test('ignores ' + invalid + ' consent', async ({ context, page, baseURL }) => {
        const value = invalid === 'malformed' ? '%broken' : encodeURIComponent(JSON.stringify({
            version: invalid === 'unsupported version' ? 2 : 1, analytics: true, external: true,
            chosenAt: Date.now() - (invalid === 'expired' ? 181 * 86400000 : 0),
        }));
        await context.addCookies([{ url: baseURL, name: 'reunion_consent', value }]);
        expect((await cookie(page)).value).toBe(value);
        await page.goto('/kontakt');
        await state(page, false, false, false);
        await blockedMap(page);
    });
}

test('withdrawal preserves necessary cookies and unrelated storage', async ({ page, context }) => {
    await page.goto('/');
    await button(banner(page), 'Prihvati sve').click();
    await state(page, true, true);
    const necessary = async () => (await context.cookies()).filter(c => c.name !== 'reunion_consent');
    const original = await necessary();
    expect(original.map(c => c.name)).toEqual(expect.arrayContaining(['XSRF-TOKEN', 'browser-session']));
    await page.evaluate(() => {
        localStorage.setItem('unrelated', 'local');
        sessionStorage.setItem('unrelated', 'session');
    });
    await settings(page).click();
    await save(page, false, false);
    expect(await necessary()).toEqual(original);
    await page.reload();
    await state(page, false, false);
    expect(await page.evaluate(() => [localStorage.unrelated, sessionStorage.unrelated])).toEqual(['local', 'session']);
});

for (const path of ['/login', '/register']) {
    test('guest response omits consent UI on ' + path, async ({ page }) => {
        await page.goto('/');
        // Inspect inert HTML without activating the guest layout's remote fonts.
        const result = await page.evaluate(async path => {
            const response = await fetch(path, { redirect: 'error' });
            const template = document.createElement('template');
            template.innerHTML = await response.text();
            return {
                status: response.status, path: new URL(response.url).pathname,
                form: !!template.content.querySelector('form input[type=password]'),
                consent: !!template.content.querySelector('[data-cookie-consent], [data-consent-open], [data-consent-banner]'),
            };
        }, path);
        expect(result).toEqual({ status: 200, path, form: true, consent: false });
    });
}

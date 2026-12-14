import { test, expect, meta, accept, reject, choose, inactive, initialized, fields, initial,
    commands, consent, disabled, email, event, id } from './analytics-helpers.js';
import { blockedMap, loadedMap } from './consent-helpers.js';
import { origins } from './origins.js';

for (const profile of ['disabled', 'missing', 'invalid']) {
    test.describe(profile, () => {
        test.use({ baseURL: origins[profile] });
        test('no metadata or queue even after grant and reload', async ({ page, tag }) => {
            await page.goto('/politika-privatnosti');
            await expect(page.locator(meta)).toHaveCount(0);
            await inactive(page, tag);
            await accept(page);
            await email(page);
            await inactive(page, tag);
            await page.reload();
            await expect(page.locator(meta)).toHaveCount(0);
            await inactive(page, tag);
        });
    });
}

test('fresh, rejected and external-only choices never activate analytics', async ({ page, tag, maps }) => {
    await page.goto('/kontakt');
    expect(JSON.parse(await page.locator(meta).getAttribute('content'))).toEqual({
        id, type: 'contact', debug: false, location: 'https://reunionagencija.com/kontakt',
    });
    await inactive(page, tag);
    await reject(page);
    await inactive(page, tag);
    maps.expected = 1;
    await choose(page, false, true);
    await loadedMap(page, maps);
    await inactive(page, tag);
});

for (const all of [false, true]) {
    test('one initialization and manual view with ' + (all ? 'all' : 'analytics only'), async ({ page, tag, maps }) => {
        await page.goto('/kontakt');
        tag.expected = 1;
        maps.expected = all ? 1 : 0;
        if (all) await accept(page);
        else await choose(page, true);
        const expected = initial(fields('contact', '/kontakt'));
        await initialized(page, expected);
        expect(await page.evaluate(() => window.__atLoad)).toEqual([consent(false, 'default')]);
        await choose(page, true, all);
        await initialized(page, expected);
        if (all) {
            await loadedMap(page, maps);
            await choose(page, false, true);
            await loadedMap(page, maps);
            expect(await disabled(page)).toBe(true);
        } else await blockedMap(page);
    });
}

test('withdrawal cleans only dedicated synthetic cookies and regrant resumes once', async ({ page, context, baseURL, tag }) => {
    await page.goto('/politika-privatnosti');
    await reject(page);
    await email(page);
    await inactive(page, tag);
    tag.expected = 1;
    await choose(page, true);
    const f = fields('legal', '/politika-privatnosti');
    const expected = initial(f);
    await initialized(page, expected);
    const scoped = ['reunion_ga', 'reunion__ga', 'reunion_ga_TEST123456', 'reunion__ga_TEST123456'];
    const unrelated = ['_ga', 'reunion_ga_OTHER', 'unrelated'];
    await context.addCookies([...scoped, ...unrelated].map(name => ({ name, value: 'fixture', url: baseURL })));
    const before = await context.cookies();
    expect(before.map(c => c.name)).toEqual(expect.arrayContaining([...scoped, ...unrelated, 'XSRF-TOKEN', 'browser-session']));
    await page.evaluate(() => { localStorage.keep = 'local'; sessionStorage.keep = 'session'; });
    await choose(page, false);
    expect(await disabled(page)).toBe(true);
    const after = await context.cookies();
    expect(after.map(c => c.name).filter(name => scoped.includes(name))).toEqual([]);
    for (const c of before) {
        if (!scoped.includes(c.name) && c.name !== 'reunion_consent') expect(after).toContainEqual(c);
    }
    expect(await page.evaluate(() => [localStorage.keep, sessionStorage.keep])).toEqual(['local', 'session']);
    await email(page);
    expected.push(consent(false));
    expect(await commands(page)).toEqual(expected);
    await choose(page, true);
    await email(page);
    expected.push(consent(true), event(f, 'email_click', { link_location: 'content' }));
    await initialized(page, expected);
    await choose(page, false);
    await page.goto('/');
    await inactive(page, tag, 1, after);
});

test('grant, withdrawal and regrant propagate across two documents', async ({ page: a, context, tag }) => {
    const b = await context.newPage();
    const f = fields('legal', '/politika-privatnosti');
    for (const tab of [a, b]) await tab.goto('/politika-privatnosti');
    tag.expected = 2;
    await choose(a, true, true);
    for (const tab of [a, b]) await initialized(tab, initial(f));
    await choose(b, false, true);
    for (const tab of [a, b]) {
        await expect.poll(() => disabled(tab)).toBe(true);
        expect(await tab.evaluate(() => window.ReunionConsent.has('external'))).toBe(true);
        await email(tab);
        expect(await commands(tab)).toEqual([...initial(f), consent(false)]);
    }
    await choose(a, true, true);
    for (const tab of [a, b]) {
        await initialized(tab, [...initial(f), consent(false), consent(true)]);
        await email(tab);
        expect(await commands(tab)).toEqual([...initial(f), consent(false), consent(true),
            event(f, 'email_click', { link_location: 'content' })]);
    }
});

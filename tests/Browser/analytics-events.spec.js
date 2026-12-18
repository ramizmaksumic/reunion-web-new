import { test, expect, accept, choose, commands, email, event, fields, inactive, initial, initialized, meta, reject } from './analytics-helpers.js';
import { footer } from './consent-helpers.js';

test('one view per document on navigation, reload, back and forward', async ({ page, tag }) => {
    const home = fields('home', '/');
    const legal = fields('legal', '/politika-kolacica');
    const docs = new Set();
    async function check(f, mustBeNew) {
        const key = await page.evaluate(() => window.__doc);
        if (mustBeNew) expect(docs.has(key)).toBe(false);
        docs.add(key);
        tag.expected = docs.size;
        await initialized(page, initial(f));
        expect(tag.requests).toHaveLength(docs.size);
    }
    await page.goto('/');
    await accept(page);
    await check(home, true);
    await page.reload();
    await check(home, true);
    await footer(page).getByRole('link', { name: 'Politika kolačića' }).click();
    await expect(page).toHaveURL('/politika-kolacica');
    await check(legal, true);
    await page.goBack();
    await expect(page).toHaveURL('/');
    await check(home, false);
    await page.goForward();
    await expect(page).toHaveURL('/politika-kolacica');
    await check(legal, false);
    test.info().annotations.push({ type: 'history', description: docs.size + ' documents in 5 visits' });
});

const service = fields('service_detail', '/izrada-web-stranica');
const serviceParams = { service_slug: 'izrada-web-stranica' };
const serviceView = () => [...initial(service), event(service, 'view_service', serviceParams)];

test('denied quote click navigates without replaying the previous document', async ({ page, tag }) => {
    await page.goto('/izrada-web-stranica');
    await reject(page);
    await inactive(page, tag);
    await page.evaluate(() => {
        window.addEventListener('click', e => {
            if (e.target.closest('a[data-quote]')) sessionStorage.setItem('layer-type', typeof window.dataLayer);
        });
    });
    await page.getByRole('main').getByRole('link', { name: /Zatraži ponudu/ }).click();
    await expect(page).toHaveURL('/zatrazi-ponudu');
    expect(await page.evaluate(() => sessionStorage.getItem('layer-type'))).toBe('undefined');
    await inactive(page, tag);
    tag.expected = 1;
    await choose(page, true);
    await initialized(page, initial(fields('inquiry', '/zatrazi-ponudu')));
});

test('bound project and approved service slugs ignore query overrides', async ({ page, tag }) => {
    tag.expected = 2;
    await page.goto('/izrada-web-stranica?service_slug=untrusted');
    await choose(page, true);
    await initialized(page, serviceView());
    await choose(page, true);
    await initialized(page, serviceView());
    const path = '/portfolio/single/browser-project';
    const response = await page.goto(path + '?project_slug=untrusted');
    expect(response.status()).toBe(200);
    await expect(page.getByRole('heading', { level: 1, name: 'Synthetic project' })).toBeVisible();
    const f = fields('project_detail', path);
    const expected = [...initial(f), event(f, 'view_project', { project_slug: 'browser-project' })];
    await initialized(page, expected);
    await choose(page, true);
    await initialized(page, expected);
});

for (const content of [false, true]) {
    test((content ? 'content' : 'responsive navigation') + ' quote click reaches inquiry once', async ({ page, tag, isMobile }) => {
        tag.expected = 2;
        await page.goto('/izrada-web-stranica');
        await choose(page, true);
        await initialized(page, serviceView());
        await choose(page, true);
        // The window listener runs after the app's document handler and before navigation.
        await page.evaluate(() => {
            window.addEventListener('click', e => {
                if (e.target.closest('a[data-quote]')) {
                    sessionStorage.setItem('test-events', JSON.stringify(window.dataLayer
                        .filter(args => args[0] === 'event').map(args => Array.from(args))));
                }
            });
        });
        if (!content && isMobile) await page.getByRole('button', { name: 'Glavni meni' }).tap();
        const root = page.getByRole(content ? 'main' : 'banner');
        const link = root.getByRole('link', { name: /Zatraži ponudu/ });
        if (isMobile) await link.tap();
        else await link.click();
        await expect(page).toHaveURL('/zatrazi-ponudu');
        await initialized(page, initial(fields('inquiry', '/zatrazi-ponudu')));
        expect(await page.evaluate(() => JSON.parse(sessionStorage.getItem('test-events')))).toEqual([
            event(service, 'page_view'), event(service, 'view_service', serviceParams),
            event(service, 'quote_cta_click', {
                cta_location: content ? 'content' : isMobile ? 'mobile_menu' : 'header',
                source_page_type: 'service_detail', ...serviceParams,
            }),
        ]);
    });
}

test('trusted contact clicks omit destinations and never replay pre-consent input', async ({ page, tag }) => {
    await page.goto('/politika-privatnosti');
    const phone = page.locator('footer address a[href="tel:+38761091118"]');
    await expect(phone).toBeVisible();
    await email(page);
    await inactive(page, tag);
    tag.expected = 1;
    await choose(page, true);
    const f = fields('legal', '/politika-privatnosti');
    await initialized(page, initial(f));
    await choose(page, true);
    await email(page);
    await phone.click();
    expect(await commands(page)).toEqual([...initial(f),
        event(f, 'email_click', { link_location: 'content' }),
        event(f, 'phone_click', { link_location: 'footer' }),
    ]);
});

test('public team exclusion and direct guest responses omit metadata with prior consent', async ({ page, tag }) => {
    await page.goto('/');
    tag.expected = 1;
    await accept(page);
    await initialized(page, initial(fields('home', '/')));
    const response = await page.goto('/team/irma-kajan');
    expect(response.status()).toBe(200);
    await expect(page).toHaveURL('/team/irma-kajan');
    await expect(page.locator(meta)).toHaveCount(0);
    expect(await page.evaluate(() => window.ReunionConsent.has('analytics'))).toBe(true);
    await inactive(page, tag, 1);
    for (const path of ['/login', '/register']) {
        const result = await page.evaluate(async path => {
            const res = await fetch(path, { redirect: 'error' });
            const html = await res.text();
            return [res.status, new URL(res.url).pathname, html.includes('reunion-analytics'), html.includes('gtag/js')];
        }, path);
        expect(result).toEqual([200, path, false, false]);
    }
});

for (const section of ['hero', 'final']) {
    for (const granted of [false, true]) {
        test('home ' + section + ' quote with analytics consent ' + granted, async ({ page, tag }) => {
            tag.expected = granted ? 2 : 0;
            await page.goto('/');
            const home = fields('home', '/');
            await choose(page, granted);
            if (granted) await initialized(page, initial(home));
            else await inactive(page, tag);
            await page.evaluate(() => window.addEventListener('click', () => {
                sessionStorage.setItem('home-quote-events', JSON.stringify((window.dataLayer || [])
                    .filter(args => args[0] === 'event').map(args => Array.from(args))));
            }, { once: true }));
            await page.locator('.home-' + section + ' [data-quote="content"]').click();
            await expect(page).toHaveURL('/zatrazi-ponudu');
            if (granted) await initialized(page, initial(fields('inquiry', '/zatrazi-ponudu')));
            else await inactive(page, tag);
            expect(await page.evaluate(() => JSON.parse(sessionStorage.getItem('home-quote-events')))).toEqual(granted ? [
                event(home, 'page_view'),
                event(home, 'quote_cta_click', { cta_location: 'content', source_page_type: 'home' }),
            ] : []);
        });
    }
}

import { test, expect, inactive, initialized, initial, event, fields, choose, meta, reject, disabled, commands } from './analytics-helpers.js';
import { origins } from './origins.js';

const path = '/odrzavanje-web-stranica';

test('maintenance consent and trusted CTA use one clean service view', async ({ page, tag }) => {
    const service = fields('service_detail', path);
    const params = { service_slug: 'odrzavanje-web-stranica' };
    await page.goto(path + '?service_slug=untrusted');
    await inactive(page, tag);
    await reject(page);
    await inactive(page, tag);
    tag.expected = 1;
    await choose(page, true);
    const views = [...initial(service), event(service, 'view_service', params)];
    await initialized(page, views);
    await choose(page, true);
    const link = page.locator('main a[data-quote="content"]');
    await expect(link).toHaveAttribute('href', new URL('/zatrazi-ponudu', page.url()).href);
    // Observe the delegated click handler before the browser leaves the service.
    await page.evaluate(() => window.addEventListener('click', () => {
        sessionStorage.setItem('shop-events', JSON.stringify(window.dataLayer
            .filter(args => args[0] === 'event').map(args => Array.from(args))));
    }, { once: true }));
    tag.expected = 2;
    await link.click();
    await expect(page).toHaveURL('/zatrazi-ponudu');
    await initialized(page, initial(fields('inquiry', '/zatrazi-ponudu')));
    expect(await page.evaluate(() => JSON.parse(sessionStorage.getItem('shop-events')))).toEqual([
        event(service, 'page_view'), event(service, 'view_service', params),
        event(service, 'quote_cta_click', {
            cta_location: 'content', source_page_type: 'service_detail', ...params,
        }),
    ]);
});

test('maintenance withdrawal stops tracking across reload', async ({ page, tag }) => {
    await page.goto(path);
    tag.expected = 1;
    await choose(page, true);
    const f = fields('service_detail', path);
    await initialized(page, [...initial(f), event(f, 'view_service', { service_slug: 'odrzavanje-web-stranica' })]);
    await choose(page, false);
    expect(await disabled(page)).toBe(true);
    const before = await commands(page);
    await page.locator('main details summary').first().click();
    expect(await commands(page)).toEqual(before);
    await page.reload();
    await inactive(page, tag, 1);
});

test.describe('maintenance without GA4', () => {
    test.use({ baseURL: origins.disabled });

    test('consent, responsive layout and native FAQ keyboard controls', async ({ page, tag }, info) => {
        expect((await page.goto(path)).status()).toBe(200);
        const og = await page.locator('meta[property="og:image"]').getAttribute('content');
        expect(og).toBe(new URL('/images/services/maintenance-og.jpg', page.url()).href);
        expect(await page.evaluate(async url => (await fetch(url)).status, og)).toBe(200);
        await expect(page.locator(meta)).toHaveCount(0);
        await choose(page, true);
        await inactive(page, tag);
        await page.evaluate(() => document.fonts.ready);
        const faq = page.locator('main details');
        await expect(faq).toHaveCount(8);
        await expect(page.locator('main details[open]')).toHaveCount(0);
        for (const item of await faq.all()) {
            const summary = item.locator('summary');
            await summary.focus();
            await expect(summary).toBeFocused();
            await page.keyboard.press('Enter');
            await expect(item.locator('p')).toBeVisible();
            await page.keyboard.press('Space');
            await expect(item.locator('p')).toBeHidden();
        }
        for (const image of await page.locator('main img').all()) {
            await image.scrollIntoViewIfNeeded();
            await expect.poll(() => image.evaluate(img => img.naturalWidth)).toBeGreaterThan(0);
        }
        for (const file of ['maintenance-intro.webp', 'maintenance-og.jpg']) {
            const response = await page.evaluate(async name => {
                const res = await fetch('/images/services/' + name);
                return [res.status, res.headers.get('content-type')];
            }, file);
            expect(response).toEqual([200, file.endsWith('.jpg') ? 'image/jpeg' : 'image/webp']);
        }
        await page.evaluate(() => window.scrollTo(0, 0));
        await page.screenshot({ path: info.outputPath('maintenance.png'), fullPage: true, scale: 'css' });
        const packages = page.locator('main article');
        await expect(packages).toHaveCount(3);
        for (const width of [320, 390, 768, 1024, 1280, 1440]) {
            await page.setViewportSize({ width, height: 850 });
            const rows = await packages.evaluateAll(nodes => new Set(nodes.map(n => n.offsetTop)).size);
            expect(rows).toBe(width >= 1024 ? 1 : 3);
            const prices = packages.locator('strong');
            await expect(prices).toHaveText(['50 KM', '100 KM', '300 KM']);
            expect(await prices.evaluateAll(nodes => nodes.every(node => {
                const price = node.getBoundingClientRect();
                const card = node.closest('article').getBoundingClientRect();
                return node.getClientRects().length === 1 && price.left >= card.left && price.right <= card.right;
            }))).toBe(true);
            const terms = page.locator('section').filter({ has: page.getByRole('heading', { name: 'Uslovi saradnje' }) });
            await expect(terms.locator('li')).toHaveCount(8);
            if (info.project.name === 'desktop' && [320, 1024, 1440].includes(width)) {
                await packages.first().locator('..').screenshot({ path: info.outputPath('packages-' + width + '.png') });
            }
            expect(await page.locator('main img[src$=".webp"]').evaluateAll(images => images.every(img =>
                Math.abs(img.height - img.width * img.naturalHeight / img.naturalWidth) <= 1
            ))).toBe(true);
            if (width === 768) {
                const menu = page.getByRole('button', { name: 'Glavni meni' });
                await menu.click();
                await expect(page.locator('[data-quote="mobile_menu"]')).toBeVisible();
                await menu.click();
                await expect(page.locator('[data-quote="mobile_menu"]')).toBeHidden();
            }
            if (width === 1280) await expect(page.locator('[data-quote="header"]')).toBeVisible();
            expect(await page.evaluate(() => document.documentElement.scrollWidth - document.documentElement.clientWidth),
                'document overflow at ' + width).toBeLessThanOrEqual(1);
            expect(await page.evaluate(() => {
                const limit = document.documentElement.clientWidth;
                return [...document.querySelectorAll('main, main *')].filter(el => {
                    const rect = el.getBoundingClientRect();
                    return rect.left < -1 || rect.right > limit + 1;
                }).map(el => el.tagName + '.' + el.className);
            }), 'width ' + width).toEqual([]);
        }
    });
});

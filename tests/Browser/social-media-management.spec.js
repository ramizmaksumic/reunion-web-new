import { test, expect, inactive, initialized, initial, event, fields, choose, meta, reject, disabled, commands } from './analytics-helpers.js';
import { origins } from './origins.js';

const path = '/vodjenje-drustvenih-mreza';

test('social-media consent and trusted CTA use one clean service view', async ({ page, tag }) => {
    const service = fields('service_detail', path);
    const params = { service_slug: 'vodjenje-drustvenih-mreza' };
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
        sessionStorage.setItem('social-events', JSON.stringify(window.dataLayer
            .filter(args => args[0] === 'event').map(args => Array.from(args))));
    }, { once: true }));
    tag.expected = 2;
    await link.click();
    await expect(page).toHaveURL('/zatrazi-ponudu');
    await initialized(page, initial(fields('inquiry', '/zatrazi-ponudu')));
    expect(await page.evaluate(() => JSON.parse(sessionStorage.getItem('social-events')))).toEqual([
        event(service, 'page_view'), event(service, 'view_service', params),
        event(service, 'quote_cta_click', {
            cta_location: 'content', source_page_type: 'service_detail', ...params,
        }),
    ]);
});

test('social-media withdrawal stops tracking across reload', async ({ page, tag }) => {
    await page.goto(path);
    tag.expected = 1;
    await choose(page, true);
    const f = fields('service_detail', path);
    await initialized(page, [...initial(f), event(f, 'view_service', { service_slug: 'vodjenje-drustvenih-mreza' })]);
    await choose(page, false);
    expect(await disabled(page)).toBe(true);
    const before = await commands(page);
    await page.locator('main details summary').first().click();
    expect(await commands(page)).toEqual(before);
    await page.reload();
    await inactive(page, tag, 1);
});

test.describe('social-media without GA4', () => {
    test.use({ baseURL: origins.disabled });

    test('consent, responsive layout and native FAQ keyboard controls', async ({ page, tag }, info) => {
        expect((await page.goto(path)).status()).toBe(200);
        const og = await page.locator('meta[property="og:image"]').getAttribute('content');
        expect(og).toBe(new URL('/images/services/social-media-og.jpg', page.url()).href);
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
        for (const file of ['social-media-intro.webp', 'social-media-tzh-01.webp', 'social-media-tzh-02.webp', 'social-media-swiss-01.webp', 'social-media-og.jpg']) {
            const response = await page.evaluate(async name => {
                const res = await fetch('/images/services/' + name);
                return [res.status, res.headers.get('content-type')];
            }, file);
            expect(response).toEqual([200, file.endsWith('.jpg') ? 'image/jpeg' : 'image/webp']);
        }
        await page.evaluate(() => window.scrollTo(0, 0));
        await page.screenshot({ path: info.outputPath('social-media.png'), fullPage: true, scale: 'css' });
        const packages = page.locator('main article');
        await expect(packages).toHaveCount(4);
        const gallery = page.locator('main figure img');
        await expect(gallery).toHaveCount(3);
        for (const width of [320, 390, 768, 1024, 1280, 1440]) {
            await page.setViewportSize({ width, height: 850 });
            const perRow = width >= 1280 ? 4 : width >= 768 ? 2 : 1;
            const cards = await packages.evaluateAll(nodes => nodes.map(node => {
                const { top, width, height } = node.getBoundingClientRect();
                return {
                    top, width, height,
                    title: node.querySelector('h3').getBoundingClientRect().top,
                    price: node.querySelector('strong').getBoundingClientRect().top,
                    overflow: node.scrollWidth - node.clientWidth,
                };
            }));
            expect(new Set(cards.map(card => card.top)).size).toBe(4 / perRow);
            for (const [i, card] of cards.entries()) {
                const first = cards[i - i % perRow];
                expect(card.width).toBeCloseTo(first.width, 0);
                expect(card.overflow).toBe(0);
                for (const prop of ['top', 'height', 'title', 'price']) {
                    expect(card[prop], prop + ' at ' + width).toBe(first[prop]);
                }
            }
            const prices = packages.locator('strong');
            await expect(prices).toHaveText(['200 KM', '400 KM', '600 KM', '800 KM']);
            expect(await prices.evaluateAll(nodes => nodes.every(node => {
                const price = node.getBoundingClientRect();
                const card = node.closest('article').getBoundingClientRect();
                return node.getClientRects().length === 1 && price.left >= card.left && price.right <= card.right;
            }))).toBe(true);
            const terms = page.locator('section').filter({ has: page.getByRole('heading', { name: 'Uslovi saradnje' }) });
            await expect(terms.locator('li')).toHaveCount(7);
            const columns = await gallery.evaluateAll(nodes => new Set(nodes.map(n => n.getBoundingClientRect().left)).size);
            expect(columns).toBe(width >= 1024 ? 3 : width >= 640 ? 2 : 1);
            expect(await gallery.evaluateAll(nodes => nodes.every(img =>
                Math.abs(img.clientHeight - img.clientWidth * 1.25) <= 1 &&
                getComputedStyle(img).objectFit === 'contain'
            ))).toBe(true);
            expect(await packages.evaluateAll(nodes => nodes.every((node, i) => {
                const a = node.getBoundingClientRect();
                return nodes.slice(i + 1).every(other => {
                    const b = other.getBoundingClientRect();
                    return a.right <= b.left || a.bottom <= b.top;
                });
            }))).toBe(true);
            if (info.project.name === 'desktop' && [320, 1024, 1440].includes(width)) {
                await gallery.first().locator('../..').screenshot({ path: info.outputPath('gallery-' + width + '.png') });
            }
            if (info.project.name === 'desktop') {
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

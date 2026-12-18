import { test, expect, inactive, initialized, initial, event, fields, choose, meta } from './analytics-helpers.js';
import { origins } from './origins.js';

const path = '/digitalni-marketing';

test('marketing consent and trusted CTA use one clean service view', async ({ page, tag }) => {
    const service = fields('service_detail', path);
    const params = { service_slug: 'digitalni-marketing' };
    await page.goto(path + '?service_slug=untrusted');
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
        sessionStorage.setItem('marketing-events', JSON.stringify(window.dataLayer
            .filter(args => args[0] === 'event').map(args => Array.from(args))));
    }, { once: true }));
    tag.expected = 2;
    await link.click();
    await expect(page).toHaveURL('/zatrazi-ponudu');
    await initialized(page, initial(fields('inquiry', '/zatrazi-ponudu')));
    expect(await page.evaluate(() => JSON.parse(sessionStorage.getItem('marketing-events')))).toEqual([
        event(service, 'page_view'), event(service, 'view_service', params),
        event(service, 'quote_cta_click', {
            cta_location: 'content', source_page_type: 'service_detail', ...params,
        }),
    ]);
});

test.describe('marketing without GA4', () => {
    test.use({ baseURL: origins.disabled });

    test('consent, responsive layout and native FAQ keyboard controls', async ({ page, tag }, info) => {
        expect((await page.goto(path)).status()).toBe(200);
        const og = await page.locator('meta[property="og:image"]').getAttribute('content');
        expect(og).toBe(new URL('/images/services/digital-marketing-og.jpg', page.url()).href);
        expect(await page.evaluate(async url => (await fetch(url)).status, og)).toBe(200);
        await expect(page.locator(meta)).toHaveCount(0);
        await choose(page, true);
        await inactive(page, tag);
        await page.evaluate(() => document.fonts.ready);
        const faq = page.locator('main details');
        await expect(faq).toHaveCount(8);
        await expect(page.locator('main details[open]')).toHaveCount(0);
        await page.locator('main a[href$="/odrzavanje-web-stranica"]').focus();
        for (const item of await faq.all()) {
            const summary = item.locator('summary');
            await page.keyboard.press('Tab');
            await expect(summary).toHaveCSS('outline-style', 'solid');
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
        await page.evaluate(() => window.scrollTo(0, 0));
        await page.waitForFunction(() => window.scrollY === 0);
        await page.screenshot({ path: info.outputPath('marketing.png'), fullPage: true, scale: 'css' });
        const cards = page.locator('main section').filter({ hasText: 'Naše usluge digitalnog marketinga' }).locator('article');
        await expect(cards).toHaveCount(3);
        for (const width of [page.viewportSize().width, 320, 390, 768, 1024, 1280, 1440]) {
            await page.setViewportSize({ width, height: 850 });
            const [a, b] = await cards.evaluateAll(nodes => nodes.map(node => node.getBoundingClientRect().toJSON()));
            expect(a.width).toBeCloseTo(b.width, 0);
            expect(width >= 1024 ? a.top === b.top : a.bottom <= b.top).toBe(true);
            expect(await page.locator('main img[src$=".webp"]').evaluateAll(images => images.every(img =>
                Math.abs(img.height - img.width * img.naturalHeight / img.naturalWidth) <= 1
            ))).toBe(true);
            const steps = await page.locator('main ol li').evaluateAll(nodes =>
                new Set(nodes.map(node => node.getBoundingClientRect().top)).size);
            expect(steps).toBe(width >= 1024 ? 1 : width >= 640 ? 2 : 4);
            if (width === 768 || width === 1024) {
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
                    return (el.clientWidth && el.scrollWidth > el.clientWidth + 1) || rect.left < -1 || rect.right > limit + 1;
                }).map(el => el.tagName + '.' + el.className);
            }), 'width ' + width).toEqual([]);
        }
    });
});

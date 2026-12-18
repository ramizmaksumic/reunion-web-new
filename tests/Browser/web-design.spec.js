import { test, expect, inactive, initialized, initial, event, fields, choose, reject, disabled, commands } from './analytics-helpers.js';

const path = '/izrada-web-stranica';

test('web design respects rejection, repeated consent and withdrawal', async ({ page, tag }) => {
    await page.goto(path + '?service_slug=untrusted');
    await inactive(page, tag);
    await reject(page);
    await inactive(page, tag);
    tag.expected = 1;
    const f = fields('service_detail', path);
    const expected = [...initial(f), event(f, 'view_service', { service_slug: 'izrada-web-stranica' })];
    await choose(page, true);
    await initialized(page, expected);
    await choose(page, true);
    await initialized(page, expected);
    await choose(page, false);
    expect(await disabled(page)).toBe(true);
    const before = await commands(page);
    await page.locator('main summary').first().click();
    expect(await commands(page)).toEqual(before);
    await page.reload();
    await inactive(page, tag, 1);
});

test('web design visuals, grids, navigation and keyboard FAQ', async ({ page, tag }, info) => {
    expect((await page.goto(path)).status()).toBe(200);
    await reject(page);
    await inactive(page, tag);
    await page.evaluate(() => document.fonts.ready);
    const main = page.locator('main');
    await expect(main.locator('[data-quote="content"]')).toHaveAttribute('href', new URL('/zatrazi-ponudu', page.url()).href);
    const og = await page.locator('meta[property="og:image"]').getAttribute('content');
    expect(og).toBe('https://reunionagencija.com/images/services/web-design-og.jpg');
    // Fetch only the local copy of the HTTPS production asset.
    await expect(main.getByAltText('Prikaz početne stranice Dženada Džine.', { exact: true }))
        .toHaveAttribute('src', /web-design-intro\.webp$/);
    const agency = main.locator('article').filter({ hasText: 'Autoprevoz Mostar' });
    await expect(agency.locator('img')).toHaveAttribute('alt', 'Web stranica putničke agencije Autoprevoz Mostar.');
    await expect(agency.locator('img')).toHaveAttribute('src', /web-design-autoprevoz\.webp$/);
    await expect(agency.locator('p')).toHaveText('Web stranica putničke agencije s pregledom turističkih aranžmana, ekskurzija i usluga prevoza.');
    for (const file of ['intro.webp', 'figma.webp', 'hercegovinalijek.webp', 'autoprevoz.webp', 'dzino.webp', 'og.jpg']) {
        const result = await page.evaluate(async name => {
            const res = await fetch('/images/services/web-design-' + name);
            return [res.status, res.headers.get('content-type')];
        }, file);
        expect(result).toEqual([200, file.endsWith('.jpg') ? 'image/jpeg' : 'image/webp']);
    }
    for (const image of await main.locator('img').all()) {
        await image.scrollIntoViewIfNeeded();
        await expect.poll(() => image.evaluate(img => img.complete && img.naturalWidth > 0)).toBe(true);
        await image.evaluate(img => img.decode());
    }

    const faq = main.locator('details');
    await expect(faq).toHaveCount(8);
    await expect(main.locator('details[open]')).toHaveCount(0);
    await main.getByRole('link', { name: 'Team building', exact: true }).focus();
    for (const item of await faq.all()) {
        await page.keyboard.press('Tab');
        const summary = item.locator('summary');
        await expect(summary).toBeFocused();
        await expect(summary).not.toHaveCSS('outline-style', 'none');
        await page.keyboard.press('Enter');
        await expect(item.locator('p')).toBeVisible();
        await page.keyboard.press('Space');
        await expect(item.locator('p')).toBeHidden();
    }
    await page.evaluate(() => document.activeElement.blur());
    const grids = [
        ['Modeli izrade web stranica', 3, [1280]],
        ['Tehnologije i custom razvoj', 3, [1024]],
        ['Šta uključuje izrada web stranice?', 8, [640, 1280]],
        ['Kako izgleda proces izrade?', 6, [640, 1024, 1536]],
        ['Odabrani projekti', 3, [1024]],
        ['Vlasništvo, garancija i sloboda izbora', 3, [1280]],
    ];
    for (const width of [320, 390, 768, 1024, 1280, 1440, 1536]) {
        await page.setViewportSize({ width, height: 850 });
        if (width === 768) {
            const menu = page.getByRole('button', { name: 'Glavni meni' });
            await menu.click();
            await expect(page.locator('[data-quote="mobile_menu"]')).toBeVisible();
            await menu.click();
            await expect(page.locator('[data-quote="mobile_menu"]')).toBeHidden();
        }
        if (width === 1280) await expect(page.locator('[data-quote="header"]')).toBeVisible();
        if (width >= 1280) {
            const prices = main.locator('article > h3 + p.text-primary');
            await expect(prices).toHaveCount(3);
            expect(await prices.evaluateAll(nodes => new Set(nodes.map(n => n.offsetTop)).size)).toBe(1);
        }
        for (const [name, count, breaks] of grids) {
            const cards = main.getByRole('heading', { name, exact: true }).locator('..').locator(':scope > .grid > *');
            await expect(cards).toHaveCount(count);
            const expected = (count === 6 ? [1, 2, 3, 6] : count === 8 ? [1, 2, 4] : [1, 3])
                [breaks.filter(min => width >= min).length];
            const columns = await cards.evaluateAll(nodes => new Set(nodes.map(n => n.offsetLeft)).size);
            expect(columns, name + ' at ' + width).toBe(expected);
        }
        expect(await main.locator('img').evaluateAll(images => images.every(img =>
            Math.abs(img.height - img.width * img.naturalHeight / img.naturalWidth) <= 1
        ))).toBe(true);
        expect(await page.evaluate(() => {
            const limit = document.documentElement.clientWidth;
            return [...document.querySelectorAll('html, main, main *')].filter(el => {
                const box = el.getBoundingClientRect();
                return box.left < -1 || box.right > limit + 1 || el.scrollWidth > limit + 1;
            }).map(el => el.tagName + '.' + el.className);
        }), 'overflow at ' + width).toEqual([]);
        if ((info.project.name === 'desktop' && width === 1440) || (info.project.name === 'mobile' && width === 390)) {
            await page.evaluate(() => window.scrollTo(0, 0));
            await page.screenshot({ path: info.outputPath('web-design-' + width + '.png'), fullPage: true, scale: 'css' });
        }
    }
});

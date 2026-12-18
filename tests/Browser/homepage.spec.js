import { test, expect } from './analytics-helpers.js';
import { settings, dialog } from './consent-helpers.js';

test('static hero, responsive menu and footer work with the local fonts', async ({ page }) => {
    await page.goto('/');
    await page.waitForFunction(() => Boolean(window.ReunionConsent));
    await page.getByRole('button', { name: 'Odbij neobavezne' }).click();
    const hero = page.locator('.home-hero');
    const menu = page.getByRole('button', { name: 'Glavni meni' });
    const quote = page.locator('[data-quote="header"]');
    await expect(page.locator('h1')).toHaveCount(1);
    await expect(hero.locator('h1')).toHaveCSS('font-family', /Michroma/);
    await expect(hero.locator('a[href="#projekti"]')).toBeVisible();
    await expect(hero.locator('a[href="#usluge"]')).toBeVisible();
    await expect(page.locator('#usluge')).toHaveCount(1);
    await expect(page.locator('footer')).toHaveCSS('font-family', /Inter/);
    expect(await page.evaluate(async () => (await document.fonts.load('500 16px Inter', 'čćžšđ')).length)).toBeGreaterThan(0);

    for (const width of [320, 390, 768, 1024, 1280, 1440, 1920]) {
        await page.setViewportSize({ width, height: 900 });
        const columns = selector => page.locator(selector).evaluateAll(cards =>
            new Set(cards.map(el => el.getBoundingClientRect().left)).size);
        expect(await columns('.project-grid article')).toBe(width >= 1280 ? 4 : width >= 640 ? 2 : 1);
        expect(await columns('.post-grid article')).toBe(width >= 1024 ? 3 : width >= 640 ? 2 : 1);
        await expect(quote).toBeVisible({ visible: width >= 1280 });
        if (width < 1280) {
            await menu.focus();
            await page.keyboard.press('Enter');
            await expect(menu).toHaveAttribute('aria-expanded', 'true');
            await expect(page.locator('[data-quote="mobile_menu"]')).toBeVisible();
            await page.keyboard.press('Tab');
            await page.keyboard.press('Escape');
            await expect(menu).toBeFocused();
            await expect(menu).toHaveAttribute('aria-expanded', 'false');
        } else {
            await expect(quote).toHaveCSS('padding-left', '30px');
            await expect(quote).toHaveCSS('padding-right', '30px');
        }
        const outside = await page.locator('header *, main *:not(.sr-only), footer *').evaluateAll(nodes =>
            nodes.filter(node => {
                const rect = node.getBoundingClientRect();
                return rect.width && (rect.left < -1 || rect.right > innerWidth + 1);
            }).map(node => node.tagName));
        expect(outside, 'width ' + width).toEqual([]);
    }

    await settings(page).click();
    await expect(dialog(page)).toBeVisible();
    await page.keyboard.press('Escape');
    await expect(settings(page)).toBeFocused();
});

test('shared navigation on service, listing, contact and inquiry pages', async ({ page }) => {
    await page.route('**/storage/fixture.jpg', route => route.fulfill({ path: 'public/images/logo.png' }));
    for (const path of ['/usluge', '/portfolio', '/novosti', '/kontakt', '/zatrazi-ponudu']) {
        const response = await page.goto(path);
        expect(response.status()).toBe(200);
        await expect(page.locator('header nav')).toBeVisible();
        await expect(page.locator('footer [data-consent-open]')).toHaveCount(1);
        if (path !== '/zatrazi-ponudu') {
            await expect(page.locator('header [aria-current="page"]')).toHaveAttribute('href', new URL(path, page.url()).href);
        }
    }
});

test('home anchors, images and keyboard navigation', async ({ page }) => {
    await page.goto('/');
    await page.waitForFunction(() => Boolean(window.ReunionConsent));
    await page.getByRole('button', { name: 'Odbij neobavezne' }).click();
    const work = page.locator('.home-hero a[href="#projekti"]');
    await work.focus();
    await page.keyboard.press('Tab');
    const explore = page.locator('.home-hero a[href="#usluge"]');
    await expect(explore).toBeFocused();
    await expect(explore).not.toHaveCSS('outline-style', 'none');
    await page.keyboard.press('Enter');
    await expect(page.locator('#usluge')).toBeInViewport();
    await work.click();
    await expect(page.locator('#projekti')).toBeInViewport();
    const images = page.locator('.project-grid img, .home-standard img');
    await expect(images).toHaveCount(5);
    for (const image of await images.all()) {
        await image.scrollIntoViewIfNeeded();
        await image.evaluate(img => img.decode());
        expect(await image.evaluate(img =>
            Math.abs(img.height - img.width * img.naturalHeight / img.naturalWidth))).toBeLessThan(2);
    }
    await expect(page.locator('.project-grid article').nth(2).locator('a')).toHaveCount(0);
    await page.locator('.home-standard a').click();
    await expect(page).toHaveURL('/digitalni-marketing#reunion-digital-standard');
    await expect(page.locator('#reunion-digital-standard')).toBeInViewport();
});

test.describe('server-rendered homepage', () => {
    test.use({ javaScriptEnabled: false });

    test('content and internal links remain available', async ({ page }) => {
        expect((await page.goto('/')).status()).toBe(200);
        await expect(page.locator('main section')).toHaveCount(7);
        await expect(page.locator('.service-line li a')).toHaveCount(12);
        await expect(page.locator('.project-grid a')).toHaveCount(3);
        await expect(page.locator('.post-grid article')).toHaveCount(3);
        await expect(page.locator('.home-final a')).toHaveAttribute('href', /\/zatrazi-ponudu$/);
        await expect(page.locator('.home-about')).toContainText('Mostara');
    });
});

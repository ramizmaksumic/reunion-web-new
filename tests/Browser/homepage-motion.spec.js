import { origins } from './origins.js';
import { test, expect } from './fixtures.js';

const cells = '.home-grid .motion-cell';
const active = page => page.locator('.home-grid').evaluate(grid =>
    grid.getAnimations({ subtree: true }).filter(a => a.playState === 'running').length);

async function openHome(page) {
    await page.goto('/');
    await page.waitForFunction(() => Boolean(window.ReunionConsent));
    await page.locator('[data-consent-banner] [data-consent-choice="none"]').click();
    await page.evaluate(() => document.fonts.ready);
    await expect(page.locator('.home-grid')).toHaveAttribute('data-motion', '');
}

async function pixel(page, col, row) {
    const box = await page.locator('.home-grid svg').boundingBox();
    await page.mouse.move(box.x + (col + .5) * box.width / 5, box.y + (row + .5) * box.height / 5);
}

test('the mouse lights only painted symbol tiles and returns to idle', async ({ page, isMobile }) => {
    test.skip(isMobile, 'Mouse only');
    await openHome(page);
    await expect(page.locator(cells)).toHaveCount(48);
    expect(await active(page)).toBe(0);
    const tick = () => page.evaluate(() => new Promise(requestAnimationFrame));
    await page.mouse.move(160, 180);
    await tick();
    expect(await active(page)).toBe(0);
    for (const [col, row] of [[0, 0], [3, 0], [4, 1], [2, 2], [0, 3], [1, 4], [4, 4]]) {
        await pixel(page, col, row);
        await tick();
        expect(await active(page)).toBe(0);
    }
    await pixel(page, 0, 2);
    await expect.poll(() => active(page)).toBe(1);
    await pixel(page, 4, 2);
    // The gap at (2, 2) stays clear during a fast jump across the row.
    await expect.poll(() => active(page)).toBe(4);
    const tile = page.locator(cells + '[style*="translate"]').first();
    const timing = await tile.evaluate(el => {
        const animation = el.getAnimations()[0];
        animation.pause();
        const values = [0, 549, 550, 1075, 1599].map(time => {
            animation.currentTime = time;
            return Number(getComputedStyle(el).opacity);
        });
        return { values, duration: animation.effect.getTiming().duration, color: getComputedStyle(el).backgroundColor };
    });
    expect(timing.duration).toBe(1600);
    expect(timing.color).toBe('rgb(106, 79, 235)');
    expect(timing.values.slice(0, 3)).toEqual([1, 1, 1]);
    expect(timing.values[3]).toBeGreaterThan(0);
    expect(timing.values[3]).toBeLessThan(1);
    expect(timing.values[4]).toBeLessThan(.01);
    await pixel(page, 2, 2);
    await tick();
    await pixel(page, 0, 2);
    await tick();
    await expect(tile).toHaveCSS('opacity', '1');
    await page.mouse.move(0, 0);
    await expect.poll(() => active(page)).toBe(0);
    await expect(page.locator(cells + '[style*="translate"]')).toHaveCount(0);
    await expect(page.locator(cells)).toHaveCount(48);
});

test('symbol tile origin follows resize and scroll, leaving view clears all work', async ({ page, isMobile }) => {
    test.skip(isMobile, 'Mouse only');
    await openHome(page);
    for (const width of [1440, 320, 390, 768, 1024, 1280, 1920]) {
        await page.setViewportSize({ width, height: 720 });
        await page.evaluate(() => window.scrollTo(0, 75));
        await page.evaluate(() => new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve))));
        const box = await page.locator('.home-grid svg').boundingBox();
        const grid = await page.locator('.home-grid').evaluate(el => {
            const style = getComputedStyle(el);
            const rect = el.getBoundingClientRect();
            return {
                x: rect.x + parseFloat(style.backgroundPositionX),
                y: rect.y + parseFloat(style.backgroundPositionY),
                size: parseFloat(style.backgroundSize),
            };
        });
        const size = box.width / 5;
        expect(size).toBe(grid.size);
        expect(box.height).toBe(size * 5);
        expect((box.x - grid.x) % size).toBe(0);
        expect((box.y - grid.y) % size).toBe(0);
        expect(box.x + box.width).toBeLessThanOrEqual(width);
        await pixel(page, 1, 0);
        await expect.poll(() => active(page)).toBeGreaterThan(0);
        const aligned = await page.locator(cells).evaluateAll((nodes, { x, y, size }) => nodes.some(node => {
            const rect = node.getBoundingClientRect();
            return rect.left === x && rect.top === y && rect.width === size && rect.height === size;
        }), { x: box.x + size, y: box.y, size });
        expect(aligned).toBe(true);
    }
    await pixel(page, 2, 0);
    await page.locator('#projekti').evaluate(el => el.scrollIntoView());
    await expect(page.locator('.home-hero')).toHaveAttribute('data-motion-paused', '');
    expect(await active(page)).toBe(0);
    await page.locator('.home-hero').evaluate(el => el.scrollIntoView());
    await expect(page.locator('.home-hero')).not.toHaveAttribute('data-motion-paused');
    await expect(page.locator(cells)).toHaveCount(48);
});

test('gradient plays once and keeps the headline geometry stable', async ({ page }) => {
    await openHome(page);
    const result = await page.locator('.home-hero h1 span').evaluate(async el => {
        const [animation] = el.getAnimations();
        const timing = animation.effect.getTiming();
        const sample = () => {
            const box = el.getBoundingClientRect();
            const css = getComputedStyle(el);
            return { rect: box.toJSON(), color: css.color, background: css.backgroundSize };
        };
        animation.pause();
        animation.currentTime = 0;
        const start = sample();
        animation.currentTime = 6000;
        const middle = sample();
        animation.finish();
        await animation.finished;
        const end = sample();
        await new Promise(requestAnimationFrame);
        return { timing, start, middle, end, settled: sample(), state: animation.playState };
    });
    expect(result.timing).toMatchObject({ iterations: 1, duration: 12000, fill: 'forwards' });
    expect(result.start.rect).toEqual(result.middle.rect);
    expect(result.middle.rect).toEqual(result.end.rect);
    expect(result.middle.background).not.toEqual(result.start.background);
    expect(result.middle.color).toBe('rgb(255, 255, 255)');
    expect(result.state).toBe('finished');
    expect(result.end).toEqual(result.settled);
});

test('reduced motion can change live, touch never draws a trail', async ({ page, isMobile }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await openHome(page);
    const title = page.locator('.home-hero h1 span');
    await expect(title).toHaveCSS('animation-name', 'none');
    await expect(page.locator('.home-grid svg')).toBeVisible();
    await expect(page.locator(cells)).toHaveCount(0);
    await page.emulateMedia({ reducedMotion: 'no-preference' });
    if (isMobile) {
        await page.touchscreen.tap(40, 150);
        await expect(page.locator(cells)).toHaveCount(0);
    } else {
        await expect(page.locator(cells)).toHaveCount(48);
        const box = await page.locator('.home-grid svg').boundingBox();
        await page.locator('.home-hero').dispatchEvent('pointermove', {
            pointerType: 'touch', clientX: box.x + box.width * .3, clientY: box.y + box.height * .1,
        });
        await page.evaluate(() => new Promise(requestAnimationFrame));
        expect(await active(page)).toBe(0);
        await pixel(page, 1, 0);
        await expect.poll(() => active(page)).toBeGreaterThan(0);
    }
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await expect(title).toHaveCSS('animation-name', 'none');
    await expect.poll(() => active(page)).toBe(0);
    await pixel(page, 2, 0);
    await page.evaluate(() => new Promise(requestAnimationFrame));
    expect(await active(page)).toBe(0);
});

test('motion module stays off other pages', async ({ page }) => {
    await page.goto('/kontakt');
    await expect(page.locator('script[src*="homepage-motion"]')).toHaveCount(0);
    expect(await page.evaluate(() => performance.getEntriesByType('resource')
        .some(entry => entry.name.includes('homepage-motion')))).toBe(false);
});

test.describe('no scripts', () => {
    test.use({ baseURL: origins.enabled, javaScriptEnabled: false });
    test('hero, grid and both native links remain available', async ({ page }) => {
        await page.goto('/');
        await expect(page.locator('.home-grid')).toBeVisible();
        await expect(page.locator('.home-grid svg')).toBeVisible();
        await expect(page.locator(cells)).toHaveCount(0);
        await page.locator('.home-hero [href="#projekti"]').click();
        await expect(page.locator('#projekti')).toBeInViewport();
        await page.locator('.home-hero [data-quote="content"]').click();
        await expect(page).toHaveURL('/zatrazi-ponudu');
        await expect(page.getByRole('heading', { level: 1 })).toContainText('ponudu');
    });
});

test('page visibility clears temporary state and pauses the gradient', async ({ page, isMobile }) => {
    await openHome(page);
    if (!isMobile) {
        await pixel(page, 1, 0);
        await expect.poll(() => active(page)).toBeGreaterThan(0);
    }
    await page.evaluate(() => {
        Object.defineProperty(document, 'hidden', { configurable: true, value: true });
        document.dispatchEvent(new Event('visibilitychange'));
    });
    expect(await active(page)).toBe(0);
    await expect(page.locator('h1 span')).toHaveCSS('animation-play-state', 'paused');
    await page.evaluate(() => {
        delete document.hidden;
        document.dispatchEvent(new Event('visibilitychange'));
    });
    await expect(page.locator('h1 span')).toHaveCSS('animation-play-state', 'running');
    await expect(page.locator(cells)).toHaveCount(isMobile ? 0 : 48);
});

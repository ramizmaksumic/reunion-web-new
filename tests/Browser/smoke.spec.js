import { test, expect } from './fixtures.js';

for (const [path, heading] of [
    ['/', 'Dizajn. Tehnologija. Digitalni razvoj.'],
    ['/politika-privatnosti', 'Politika privatnosti'],
    ['/politika-kolacica', 'Politika kolačića'],
]) {
    test('loads ' + heading + ' locally', async ({ page, baseURL }) => {
        const response = await page.goto(path);
        expect(response.status()).toBe(200);
        await expect(page).toHaveURL(baseURL + path);
        await expect(page.getByRole('heading', { level: 1, name: heading, exact: true })).toBeVisible();
        if (path === '/') await expect(page.locator('[data-consent-banner]')).toBeVisible();
    });
}

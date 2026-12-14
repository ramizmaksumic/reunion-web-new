import { test, expect } from './fixtures.js';
import { blockedMap, customize, fresh, loadedMap, loadMap, save, settings, state } from './consent-helpers.js';

test('only external permission mounts Maps and withdrawal survives navigation', async ({ page, maps }) => {
    await page.goto('/kontakt');
    await fresh(page);
    await blockedMap(page);
    expect(maps.requests).toHaveLength(0);
    await customize(page).click();
    await save(page, true, false);
    await blockedMap(page);
    expect(maps.requests).toHaveLength(0);
    maps.expected = 1;
    await settings(page).click();
    await save(page, true, true);
    await loadedMap(page, maps);
    await settings(page).click();
    await save(page, true, false);
    await blockedMap(page);
    await page.goto('/');
    await page.goto('/kontakt');
    await state(page, true, false);
    await blockedMap(page);
});

for (const analytics of [true, false]) {
    test('explicit map action preserves analytics=' + analytics, async ({ page, maps }) => {
        await page.goto('/kontakt');
        await customize(page).click();
        await save(page, analytics, false);
        await blockedMap(page);
        expect(maps.requests).toHaveLength(0);
        maps.expected = 1;
        await loadMap(page).click();
        await state(page, analytics, true);
        await loadedMap(page, maps);
        maps.expected = 2;
        await page.reload();
        await state(page, analytics, true);
        await loadedMap(page, maps);
    });
}

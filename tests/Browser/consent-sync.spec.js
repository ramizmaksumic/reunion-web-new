import { test, expect } from './fixtures.js';
import { banner, blockedMap, button, checkDialog, cookie, fresh, loadedMap, save, settings, state } from './consent-helpers.js';

test('two tabs propagate grant and withdrawal, including Maps and focus return', async ({ page: a, context, maps }) => {
    const b = await context.newPage();
    for (const tab of [a, b]) {
        await tab.goto('/kontakt');
        await fresh(tab);
        await blockedMap(tab);
    }
    expect(maps.requests).toHaveLength(0);
    maps.expected = 2;
    await a.bringToFront();
    await button(banner(a), 'Prihvati sve').click();
    await state(a, true, true);
    await state(b, true, true);
    // Both frames are lazy and may need to enter the viewport before requesting.
    for (const tab of [a, b]) {
        await tab.bringToFront();
        await tab.getByRole('region', { name: 'Google Maps' }).scrollIntoViewIfNeeded();
    }
    await loadedMap(b, maps);
    await loadedMap(a, maps);
    const granted = await cookie(a);
    await b.bringToFront();
    await settings(b).click();
    await checkDialog(b, true, true);
    await save(b, false, false);
    await state(a, false, false);
    await blockedMap(a);
    await blockedMap(b);
    await a.bringToFront();
    await settings(a).click();
    await checkDialog(a, false, false);
    expect(await cookie(a)).not.toEqual(granted);
    expect(await cookie(a)).toEqual(await cookie(b));
});

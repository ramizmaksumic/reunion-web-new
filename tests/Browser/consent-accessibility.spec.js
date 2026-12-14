import { test, expect } from './fixtures.js';
import { analyticsBox, button, checkDialog, customize, dialog, fresh, settings, state } from './consent-helpers.js';

test('named controls support desktop keyboard or mobile touch', async ({ page, isMobile }) => {
    await page.goto('/');
    await fresh(page);
    const opener = customize(page);
    const modal = dialog(page);
    const close = button(modal, 'Zatvori');
    const save = button(modal, 'Sačuvaj postavke');

    if (isMobile) {
        await opener.tap();
        await checkDialog(page, false, false);
        await analyticsBox(page).tap();
        await save.tap();
        await state(page, true, false);
        await settings(page).tap();
        await checkDialog(page, true, false);
        await close.tap();
        await expect(modal).toBeHidden();
        return;
    }

    await opener.focus();
    await page.keyboard.press('Enter');
    await checkDialog(page, false, false);
    await expect(close).toBeFocused();
    const controls = [
        modal.getByRole('link', { name: /Politika privatnosti/ }),
        modal.getByRole('link', { name: /Politika kolačića/ }),
        analyticsBox(page), modal.getByRole('checkbox', { name: 'Vanjski sadržaj' }),
        save, button(modal, 'Prihvati sve'), button(modal, 'Odbij neobavezne'),
    ];
    for (const control of controls) {
        await page.keyboard.press('Tab');
        await expect(control).toBeFocused();
        if (control === controls[2]) await page.keyboard.press('Space');
    }
    await expect(analyticsBox(page)).toBeChecked();
    // Chromium can pass through browser chrome at the edge of a native modal.
    for (const key of ['Tab', 'Shift+Tab']) {
        await page.keyboard.press(key);
        if (await page.evaluate(() => document.activeElement === document.body)) await page.keyboard.press(key);
        await expect(key === 'Tab' ? close : controls.at(-1)).toBeFocused();
    }
    await page.keyboard.press('Escape');
    await expect(modal).toBeHidden();
    await expect(opener).toBeFocused();
    await fresh(page);
    await page.keyboard.press('Space');
    await checkDialog(page, false, false);
    await save.focus();
    await page.keyboard.press('Enter');
    await state(page);
    await expect(settings(page)).toBeFocused();
    await page.keyboard.press('Enter');
    await expect(close).toBeFocused();
    await page.keyboard.press('Escape');
    await expect(settings(page)).toBeFocused();
});

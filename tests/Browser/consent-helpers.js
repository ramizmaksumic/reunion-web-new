import { expect } from './fixtures.js';

export const button = (root, name) => root.getByRole('button', { name, exact: true });
export const banner = page => page.getByRole('region', { name: 'Vaša privatnost' });
export const dialog = page => page.getByRole('dialog', { name: 'Postavke kolačića' });
export const footer = page => page.getByRole('contentinfo');
export const settings = page => button(footer(page), 'Postavke kolačića');
export const customize = page => button(banner(page), 'Prilagodi postavke');
export const analyticsBox = page => dialog(page).getByRole('checkbox', { name: 'Analitički' });
export const externalBox = page => dialog(page).getByRole('checkbox', { name: 'Vanjski sadržaj' });
export const cookie = async page => (await page.context().cookies()).find(c => c.name === 'reunion_consent');
export const decode = c => JSON.parse(decodeURIComponent(c.value));

export async function state(page, analytics = false, external = false, hasChoice = true) {
    await expect.poll(() => page.evaluate(() => window.ReunionConsent?.getSettings()))
        .toEqual({ necessary: true, analytics, external, hasChoice });
    await expect(banner(page)).toBeVisible({ visible: !hasChoice });
    await expect(page.locator('meta[name="reunion-analytics"]')).toHaveCount(0);
    expect(await page.evaluate(() => window.dataLayer === undefined)).toBe(true);
    const saved = await cookie(page);
    if (hasChoice) expect(decode(saved)).toMatchObject({ version: 1, analytics, external });
}

export async function fresh(page) {
    await state(page, false, false, false);
    expect(await cookie(page)).toBeUndefined();
}

export async function checkDialog(page, analytics, external) {
    const modal = dialog(page);
    await expect(modal).toBeVisible();
    await expect(modal.getByText('Neophodni (uvijek aktivni)')).toBeVisible();
    await expect(modal.getByRole('checkbox')).toHaveCount(2);
    await expect(analyticsBox(page)).toBeChecked({ checked: analytics });
    await expect(externalBox(page)).toBeChecked({ checked: external });
}

export async function save(page, analytics, external) {
    await analyticsBox(page).setChecked(analytics);
    await externalBox(page).setChecked(external);
    await button(dialog(page), 'Sačuvaj postavke').click();
    await expect(dialog(page)).toBeHidden();
    await state(page, analytics, external);
}

export const loadMap = page => button(page, 'Učitaj Google Maps');

export async function blockedMap(page) {
    await expect(loadMap(page)).toBeVisible();
    await expect(page.locator('[data-consent-map] iframe')).toHaveCount(0);
}

export async function loadedMap(page, maps) {
    const iframe = page.getByRole('region', { name: 'Google Maps' }).locator('iframe');
    await expect(iframe).toBeVisible();
    await iframe.scrollIntoViewIfNeeded();
    await expect(iframe.contentFrame().getByText('Local map fixture')).toBeVisible();
    await expect(loadMap(page)).toBeHidden();
    await expect.poll(() => maps.requests.length).toBe(maps.expected);
}

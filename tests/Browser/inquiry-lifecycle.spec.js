import { test, expect, open, heading, live, advance, answers, view, start, step, funnel,
    draftToggle, draft, data, update } from './inquiry-helpers.js';
import { choose, initialized, inactive, fields, initial } from './analytics-helpers.js';
import { cookie } from './consent-helpers.js';

const services = ['Web stranica', 'Webshop', 'Web aplikacija', 'SEO optimizacija',
    'Digitalni marketing i oglašavanje', 'Brending i grafički dizajn', 'Ostalo'];
const pick = (page, name) => live(page, () => page.getByRole('radio', { name, exact: true }).check());

async function invalid(page, n) {
    const result = await live(page, () => page.getByRole('button', { name: /Nastavi/ }).click());
    expect(result.signals).not.toContain('inquiry-step');
    await expect(heading(page, n)).toBeVisible();
    await expect(page.getByText('Provjerite označena polja prije nastavka.')).toBeVisible();
}

test('fresh form enforces CSRF, validates steps and counts each forward pair once', async ({ page, tag }) => {
    await open(page, tag, '');
    await expect(page.getByRole('radio')).toHaveCount(services.length);
    for (const name of services) await expect(page.getByRole('radio', { name, exact: true })).not.toBeChecked();
    expect(await page.evaluate(async () => (await fetch('/livewire/update', {
        method: 'POST', headers: { Accept: 'application/json', 'Content-Type': 'application/json' }, body: '{}',
    })).status)).toBe(419);
    await invalid(page, 1);
    await initialized(page, view());
    for (const name of ['Web stranica', 'Ostalo']) {
        await pick(page, name);
        await initialized(page, [...view(), start]);
    }
    await advance(page, 2);
    await invalid(page, 2);
    await initialized(page, [...view(), start, step(1)]);
    await answers(page);
    await advance(page, 3);
    await initialized(page, funnel());
    for (const n of [2, 1]) {
        const result = await live(page, () => page.getByRole('button', { name: 'Nazad' }).click());
        expect(result.signals).toContain('inquiry-step');
        await expect(heading(page, n)).toBeVisible();
        await initialized(page, funnel());
    }
    await advance(page, 2);
    await advance(page, 3);
    await initialized(page, funnel());
});

test('preselection starts only on confirmed advance; later inputs do not restart', async ({ page, tag }) => {
    await open(page, tag);
    await expect(page.getByRole('radio', { name: 'Ostalo' })).toBeChecked();
    await advance(page, 2);
    await initialized(page, [...view(), start, step(1)]);
    await answers(page);
    await choose(page, true, true);
    await initialized(page, [...view(), start, step(1)]);
});

test('a first input while denied is never backfilled on grant', async ({ page, tag }) => {
    await open(page, tag, '', false);
    await pick(page, 'Ostalo');
    await inactive(page, tag);
    tag.expected++;
    await choose(page, true);
    await initialized(page, view());
    await advance(page, 2);
    await answers(page);
    await initialized(page, [...view(), step(1)]);
});

test('privacy popup preserves form and supported draft restoration emits no funnel events', async ({ page, tag }) => {
    await open(page, tag, '');
    await pick(page, 'Ostalo');
    await draftToggle(page).check();
    await advance(page, 2);
    await answers(page);
    await expect.poll(() => draft(page)).toMatchObject({
        service: 'other', answers: { kind: 'Synthetic analysis', goal: 'Synthetic goal', description: data.description, start: 'Kasnije' },
    });
    const before = await draft(page);
    const saved = await cookie(page);
    tag.expected++;
    const popup = page.waitForEvent('popup');
    await page.getByRole('link', { name: /Politici privatnosti/ }).click();
    const policy = await popup;
    await expect(policy).toHaveURL('/politika-privatnosti');
    await initialized(policy, initial(fields('legal', '/politika-privatnosti')));
    await policy.close();
    await page.bringToFront();
    expect(await cookie(page)).toEqual(saved);
    expect(await draft(page)).toEqual(before);
    await expect(page.getByLabel(/Dodatne informacije/)).toHaveValue(data.description);
    await initialized(page, [...view(), start, step(1)]);
    tag.expected++;
    const restored = page.waitForResponse(r => update(r) && r.request().postData().includes('restoreDraft'));
    await page.reload();
    expect((await restored).status()).toBe(200);
    await expect(draftToggle(page)).toBeChecked();
    await expect(page.getByRole('radio', { name: 'Ostalo' })).toBeChecked();
    await initialized(page, view());
    await advance(page, 2);
    await expect(page.getByLabel(/Dodatne informacije/)).toHaveValue(data.description);
    await expect(page.getByLabel(/Koja usluga ili vrsta/)).toHaveValue('Synthetic analysis');
    await initialized(page, [...view(), start, step(1)]);
});

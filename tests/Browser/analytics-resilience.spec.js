import { test, expect, choose, reject, commands, consent, disabled, email, event, fields,
    inactive, initial, initialized } from './analytics-helpers.js';
import { footer } from './consent-helpers.js';

const path = '/politika-privatnosti';
const f = fields('legal', path);
const defaults = consent(false, 'default');
const click = event(f, 'email_click', { link_location: 'content' });

async function beginDelay(page, tag) {
    tag.mode = 'delay';
    tag.expected = 1;
    await page.goto(path);
    await reject(page);
    await email(page);
    await inactive(page, tag);
    await choose(page, true);
    await expect.poll(() => tag.requests.length).toBe(1);
    await email(page);
    expect(await commands(page)).toEqual([defaults]);
}

test('delayed script flushes only the permitted click after the page view', async ({ page, tag }) => {
    await beginDelay(page, tag);
    tag.release();
    await initialized(page, [...initial(f), click]);
});

test('late script after withdrawal cannot configure or replay discarded clicks', async ({ page, tag }) => {
    await beginDelay(page, tag);
    await choose(page, false);
    expect(await disabled(page)).toBe(true);
    tag.release();
    await expect.poll(() => page.evaluate(() => window.__mockLoads)).toBe(1);
    await email(page);
    expect(await commands(page)).toEqual([defaults, consent(false)]);
    await choose(page, true);
    await initialized(page, [defaults, consent(false), ...initial(f).slice(1)]);
});

test('repeated changes while pending retain only the final granted interaction', async ({ page, tag }) => {
    await beginDelay(page, tag);
    for (let i = 0; i < 2; i++) {
        await choose(page, false);
        await email(page);
        await choose(page, true);
        await email(page);
    }
    tag.release();
    await initialized(page, [defaults, consent(false), consent(false), ...initial(f).slice(1), click]);
});

for (const mode of ['blocked', 'failed']) {
    test(mode + ' script leaves preferences and navigation working', async ({ page, tag }) => {
        tag.mode = mode;
        tag.expected = 1;
        await page.goto(path);
        await choose(page, true);
        await expect.poll(() => page.evaluate(() => window.__tagErrors)).toBe(1);
        await email(page);
        expect(await commands(page)).toEqual([defaults]);
        expect(await page.evaluate(() => typeof window.__mockLoads)).toBe('undefined');
        await choose(page, false, true);
        expect(await disabled(page)).toBe(true);
        expect(await commands(page)).toEqual([defaults, consent(false)]);
        await footer(page).getByRole('link', { name: 'Politika kolačića' }).click();
        await expect(page).toHaveURL('/politika-kolacica');
        await inactive(page, tag, 1);
    });
}

import { test, expect, ready, accepted, funnel, lead, live, submit, success, heading, view, data,
    open, advance, answers, contact, start, step, update } from './inquiry-helpers.js';
import { initialized, inactive, choose, commands, consent, disabled } from './analytics-helpers.js';

test('real SMTP acceptance dispatches one lead', async ({ page, tag, mail }) => {
    await ready(page, tag);
    await accepted(page, mail);
    await initialized(page, [...funnel(), lead]);
});

test('invalid final fields prevent mail and conversion', async ({ page, tag, mail }) => {
    await ready(page, tag);
    await page.getByLabel('Email', { exact: true }).fill('broken-address');
    const result = await live(page, () => submit(page).click());
    expect(result.signals).not.toContain('inquiry-sent');
    await expect(page.getByText('Unesite ispravnu email adresu.').first()).toBeVisible();
    await expect(heading(page, 3)).toBeVisible();
    await expect(success(page)).toHaveCount(0);
    expect(mail.connections).toBe(0);
    await initialized(page, funnel());
});

for (const mode of ['reject', 'disconnect']) {
    test('SMTP ' + mode + ' produces no lead; a successful retry counts once', async ({ page, tag, mail }) => {
        await ready(page, tag);
        mail.mode = mode;
        const result = await live(page, () => submit(page).click());
        expect(result.signals).not.toContain('inquiry-sent');
        await expect(page.getByText(/Slanje trenutno nije uspjelo/).first()).toBeVisible();
        await expect(success(page)).toHaveCount(0);
        await expect(page.getByLabel('Email', { exact: true })).toHaveValue(data.email);
        expect(mail.connections).toBeGreaterThan(0);
        expect(mail.attempts).toBe(mode === 'reject' ? 1 : 0);
        expect(mail.messages.length).toBe(0);
        await initialized(page, funnel());
        mail.mode = 'accept';
        await accepted(page, mail);
        await initialized(page, [...funnel(), lead]);
    });
}

test('denied submission works and a late grant never replays the conversion', async ({ page, tag, mail }) => {
    await ready(page, tag, false);
    await accepted(page, mail);
    await inactive(page, tag);
    tag.expected++;
    await choose(page, true);
    await initialized(page, view());
});

test('withdrawal mid-form stops subsequent progression and conversion commands', async ({ page, tag, mail }) => {
    await open(page, tag);
    await advance(page, 2);
    await choose(page, false, true);
    expect(await disabled(page)).toBe(true);
    await answers(page);
    await advance(page, 3);
    await contact(page);
    await accepted(page, mail);
    expect(await commands(page)).toEqual([...view(), start, step(1), consent(false)]);
    expect(await page.evaluate(() => window.ReunionConsent.has('external'))).toBe(true);
});

test('withdrawal while SMTP is pending suppresses the conversion', async ({ page, tag, mail }) => {
    await ready(page, tag);
    mail.mode = 'hold';
    await accepted(page, mail, async () => {
        await submit(page).click();
        await expect.poll(() => mail.attempts).toBe(1);
        expect(mail.messages.length).toBe(0);
        await initialized(page, funnel());
        await choose(page, false, true);
        expect(await disabled(page)).toBe(true);
        mail.release();
    });
    expect(await commands(page)).toEqual([...funnel(), consent(false)]);
    await choose(page, true, true);
    await initialized(page, [...funnel(), consent(false), consent(true)]);
});

test('rapid clicks, cached server response and refresh do not duplicate mail or lead', async ({ page, tag, mail }) => {
    await ready(page, tag);
    mail.mode = 'hold';
    let submits = 0;
    page.on('response', r => {
        if (update(r) && r.request().postDataJSON().components.some(c => c.calls.some(call => call.method === 'submit'))) submits++;
    });
    const { response } = await accepted(page, mail, async () => {
        await submit(page).dblclick();
        await expect.poll(() => mail.attempts).toBe(1);
        await expect(submit(page)).toBeDisabled();
        await expect(success(page)).toHaveCount(0);
        await initialized(page, funnel());
        mail.release();
    });
    await initialized(page, [...funnel(), lead]);
    expect(submits).toBe(1);
    // Replay the unchanged, already accepted request through the same guarded session.
    // This inspects the cache branch directly, without synthesizing a browser event.
    const replay = await page.evaluate(async body => {
        const result = await fetch('/livewire/update', {
            method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Livewire': '' }, body,
            redirect: 'error',
        });
        if (!result.ok) return { status: result.status };
        const component = (await result.json()).components[0];
        return {
            status: result.status, sent: JSON.parse(component.snapshot).data.sent,
            signals: (component.effects.dispatches ?? []).map(d => d.name),
        };
    }, response.request().postData());
    expect(replay).toEqual({ status: 200, sent: true, signals: [] });
    expect(submits).toBe(2);
    expect(mail.attempts).toBe(1);
    await initialized(page, [...funnel(), lead]);
    tag.expected++;
    await page.reload();
    await expect(heading(page, 1)).toBeVisible();
    await expect(success(page)).toHaveCount(0);
    await initialized(page, view());
});

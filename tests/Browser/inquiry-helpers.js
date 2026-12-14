import { randomBytes } from 'node:crypto';
import { existsSync } from 'node:fs';
import { mkdir, mkdtemp, rm, stat, writeFile } from 'node:fs/promises';
import { tmpdir } from 'node:os';
import { basename, dirname, join, resolve } from 'node:path';
import { test as analytics, expect, choose, fields, initial, event, initialized, inactive } from './analytics-helpers.js';
import { startServer } from './start-server.js';
import { captureMail } from './smtp.js';
import { origins } from './origins.js';

export const test = analytics.extend({
    baseURL: origins.inquiry,
    mail: [async ({}, use, info) => {
        const temp = resolve(tmpdir());
        const dir = await mkdtemp(join(temp, 'reunion-e2e-'));
        let mail, stop;
        try {
            for (const sub of ['framework/sessions', 'framework/cache/data', 'framework/views', 'app/private/livewire/livewire-tmp', 'uploads']) {
                await mkdir(join(dir, sub), { recursive: true });
            }
            await writeFile(join(dir, 'case.sqlite'), '');
            mail = await captureMail();
            mail.dir = dir;
            mail.expected = 0;
            stop = await startServer(origins.inquiry, {
                router: 'inquiry-server.php',
                php: ['-d', 'upload_tmp_dir=' + join(dir, 'uploads'), '-d', 'allow_url_fopen=0'],
                env: { BROWSER_DIR: dir, BROWSER_KEY: randomBytes(32).toString('base64'), BROWSER_SMTP: String(mail.port) },
            });
            await use(mail);
            info.annotations.push({ type: 'smtp', description: String(mail.messages.length) });
            expect(mail.messages.length).toBe(mail.expected);
            expect((await stat(join(dir, 'case.sqlite'))).size).toBeGreaterThan(0);
        } finally {
            try {
                await mail?.stop();
            } finally {
                await stop?.();
                if (dirname(dir) !== temp || !/^reunion-e2e-[A-Za-z0-9]{6}$/.test(basename(dir))) throw Error('Unexpected test directory');
                await rm(dir, { recursive: true, maxRetries: 5 });
                expect(existsSync(dir)).toBe(false);
                expect(mail?.messages.length ?? 0).toBe(0);
            }
        }
    }, { auto: true }],
});
export { expect };

export const path = '/zatrazi-ponudu';
const f = fields('inquiry', path);
export const view = () => initial(f);
export const start = event(f, 'inquiry_start');
export const step = from => event(f, 'inquiry_step', { from_step: from, to_step: from + 1, direction: 'forward' });
export const lead = event(f, 'generate_lead');
export const funnel = () => [...view(), start, step(1), step(2)];
export const heading = (page, n) => page.getByRole('heading', { name: 'Korak ' + n + ' od 3' });
export const submit = page => page.getByRole('button', { name: /Pošalji upit/ });
export const success = page => page.getByRole('heading', { name: 'Vaš upit je uspješno poslan!' });
export const draftToggle = page => page.getByRole('checkbox', { name: /Privremeno sačuvaj/ });
export const draft = page => page.evaluate(() => JSON.parse(sessionStorage.getItem('reunion-inquiry:v1')));
export const data = {
    name: 'Canary Browser', email: 'canary@example.test', phone: '+12025550173', company: 'Private Fixture Ltd',
    description: 'Synthetic description 9837', url: 'https://canary.example.test/private',
};

export async function open(page, tag, service = 'other', granted = true) {
    const response = await page.goto(path + (service ? '?service=' + service : ''));
    expect(response.status()).toBe(200);
    await expect(heading(page, 1)).toBeVisible();
    await page.waitForFunction(() => !!window.Livewire && !!window.ReunionConsent);
    if (granted) tag.expected++;
    await choose(page, granted);
    if (granted) await initialized(page, view());
    else await inactive(page, tag);
}

export const update = response => new URL(response.url()).pathname === '/livewire/update' && response.request().method() === 'POST';

export async function live(page, action) {
    const pending = page.waitForResponse(update);
    await action();
    const response = await pending;
    expect(response.status()).toBe(200);
    const { components } = await response.json();
    return { response, component: components[0], signals: (components[0].effects.dispatches ?? []).map(d => d.name) };
}

export async function advance(page, to) {
    const button = page.getByRole('button', { name: /Nastavi/ });
    const result = await live(page, () => button.click());
    expect(result.signals).toContain('inquiry-step');
    await expect(heading(page, to)).toBeVisible();
}

export async function select(page, name, label) {
    await live(page, () => page.getByRole('combobox', { name }).selectOption({ label }));
}

export async function answers(page) {
    await page.getByLabel(/Koja usluga ili vrsta/).fill('Synthetic analysis');
    await page.getByLabel(/Šta želite postići/).fill('Synthetic goal');
    await page.getByLabel(/Dodatne informacije/).fill(data.description);
    await select(page, /Kada biste/, 'Kasnije');
}

export async function contact(page) {
    await page.getByLabel('Ime i prezime').fill(data.name);
    await page.getByLabel('Email', { exact: true }).fill(data.email);
    await page.getByLabel(/Naziv firme/).fill(data.company);
    await page.getByLabel(/Telefon \(opcionalno/).fill(data.phone);
}

export async function ready(page, tag, granted = true) {
    await open(page, tag, 'other', granted);
    await advance(page, 2);
    await answers(page);
    await advance(page, 3);
    await contact(page);
    if (granted) await initialized(page, funnel());
    else await inactive(page, tag);
}

export async function accepted(page, mail, action = () => submit(page).click()) {
    mail.expected = 1;
    const result = await live(page, action);
    expect(result.signals.filter(name => name === 'inquiry-sent')).toHaveLength(1);
    await expect(success(page)).toBeVisible();
    await expect(submit(page)).toHaveCount(0);
    expect(mail.messages.length).toBe(1);
    const state = JSON.parse(result.component.snapshot).data;
    expect(state).toMatchObject({ sent: true, name: '', email: '', phone: '', company: '', attachment: null });
    expect(state.answers[0]).toEqual([]);
    return result;
}

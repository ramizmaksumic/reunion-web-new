import { readdir, readFile } from 'node:fs/promises';
import { join } from 'node:path';
import { test, expect, ready, open, select, contact, advance, submit, accepted, success,
    draftToggle, draft, data, update, funnel, lead, live } from './inquiry-helpers.js';
import { initialized, commands } from './analytics-helpers.js';

const filename = 'fixture-private-951.pdf';
const marker = 'Private document 591';
function pdf() {
    const content = 'BT /F1 12 Tf 15 60 Td (' + marker + ') Tj ET\n';
    const objects = [
        '<< /Type /Catalog /Pages 2 0 R >>',
        '<< /Type /Pages /Kids [3 0 R] /Count 1 >>',
        '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 200 100] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >>',
        '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        '<< /Length ' + content.length + ' >>\nstream\n' + content + 'endstream',
    ];
    let body = '%PDF-1.4\n';
    let table = 'xref\n0 6\n0000000000 65535 f \n';
    objects.forEach((obj, i) => {
        table += String(body.length).padStart(10, '0') + ' 00000 n \n';
        body += (i + 1) + ' 0 obj\n' + obj + '\nendobj\n';
    });
    return Buffer.from(body + table + 'trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n' + body.length + '\n%%EOF\n');
}

async function upload(page, mail, file) {
    const posted = page.waitForResponse(r => new URL(r.url()).pathname === '/livewire/upload-file');
    const finished = page.waitForResponse(r => update(r) && r.request().postData().includes('_finishUpload'));
    await page.getByLabel(/Projektna dokumentacija/).setInputFiles(file);
    expect((await posted).status()).toBe(200);
    const response = await finished;
    expect(response.status()).toBe(200);
    const component = (await response.json()).components[0];
    expect(component.effects.dispatches.some(d => d.name === 'upload:finished')).toBe(true);
    await expect(submit(page)).toBeEnabled();
    const dir = join(mail.dir, 'app/private/livewire/livewire-tmp');
    const files = await readdir(dir);
    expect(files).toHaveLength(1);
    expect((await readFile(join(dir, files[0]))).equals(file.buffer)).toBe(true);
    return { dir, stored: files[0], submission: JSON.parse(component.snapshot).data.submissionId };
}

test('signed PDF upload, draft boundaries, SMTP content, cleanup and analytics privacy', async ({ page, tag, mail, context }) => {
    await open(page, tag, 'seo');
    await draftToggle(page).check();
    await advance(page, 2);
    await page.getByLabel(/Adresa vaše web stranice/).fill(data.url);
    await select(page, /Koje tržište/, 'Lokalno');
    await select(page, /Šta vam je primarni cilj/, 'Više upita');
    await select(page, /Da li ste ranije/, 'Ne');
    await page.getByLabel(/Opis projekta/).fill(data.description);
    await select(page, /Kada biste/, 'Kasnije');
    await advance(page, 3);
    const saved = await draft(page);
    expect(saved).toMatchObject({ service: 'seo', answers: { description: data.description } });
    expect(Object.keys(saved).sort()).toEqual(['answers', 'service']);
    await contact(page);
    const buffer = pdf();
    const { dir, stored, submission } = await upload(page, mail, { name: filename, mimeType: 'application/pdf', buffer });
    expect(await draft(page)).toEqual(saved);
    await initialized(page, funnel());
    const sessions = await readdir(join(mail.dir, 'framework/sessions'));
    expect(sessions.length).toBeGreaterThan(0);
    const sessionCookie = (await context.cookies()).find(c => c.name === 'browser-session');
    const csrf = await page.locator('meta[name="csrf-token"]').getAttribute('content');
    await accepted(page, mail);
    await expect.poll(() => draft(page)).toBeNull();
    expect(await readdir(dir)).toEqual([]);
    const message = mail.messages[0].replace(/=\r\n/g, '');
    expect(message.includes('projektna-dokumentacija.pdf')).toBe(true);
    expect(message.includes(filename)).toBe(false);
    expect(message.replace(/\s/g, '').includes(buffer.toString('base64'))).toBe(true);
    for (const value of Object.values(data)) expect(message.includes(value)).toBe(true);
    await initialized(page, [...funnel(), lead]);
    const serialized = JSON.stringify(await commands(page));
    for (const privateValue of [...Object.values(data), filename, marker, stored, submission, csrf, sessionCookie.value, ...sessions]) {
        expect(typeof privateValue).toBe('string');
        expect(privateValue.length).toBeGreaterThan(0);
        expect(serialized.includes(privateValue)).toBe(false);
    }
});

test('unsupported text attachment is rejected at final validation without mail or lead', async ({ page, tag, mail }) => {
    await ready(page, tag);
    await upload(page, mail, { name: 'fixture.txt', mimeType: 'text/plain', buffer: Buffer.from(marker) });
    const result = await live(page, () => submit(page).click());
    expect(result.signals).not.toContain('inquiry-sent');
    await expect(page.getByText(/Dozvoljeni su PDF|Vrsta dokumenta nije dozvoljena/).first()).toBeVisible();
    await expect(success(page)).toHaveCount(0);
    expect(mail.connections).toBe(0);
    await initialized(page, funnel());
});

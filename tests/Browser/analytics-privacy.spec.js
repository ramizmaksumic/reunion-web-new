import { test, expect, choose, email, event, fields, initial, initialized } from './analytics-helpers.js';

const cases = [
    {
        title: 'approved campaign constants and known referrer root',
        query: 'utm_source=google&utm_medium=social&utm_campaign=web-design',
        allowed: '?utm_source=google&utm_medium=social&utm_campaign=web-design',
        referer: 'https://www.google.ba/secret-path?token=private-fixture',
        root: 'https://google.ba/',
    },
    {
        title: 'duplicate keys, unknown values and private referrer',
        query: 'utm_source=bing&utm_source=google&utm_medium=unknown&utm_campaign=secret-private-identifier',
        referer: 'https://private.example.test/canary?email=fixture%40example.test',
    },
    {
        title: 'email, phone and long token in otherwise approved keys',
        query: 'utm_source=fixture%40example.test&utm_medium=%2B12025550123&utm_campaign=' + 'private-token'.repeat(6),
        referer: 'https://google.com.example.test/private',
    },
];

for (const { title, query, allowed = '', referer, root = '' } of cases) {
    test(title, async ({ page, tag }) => {
        const path = '/politika-privatnosti';
        const noise = '&gclid=ad1&dclid=ad2&fbclid=ad3&utm_id=private-id&utm_content=user&utm_term=phone'
            + '&email=private%40example.test&token=private-token&session=private-session#private-fragment';
        await page.goto(path + '?' + query + noise, { referer });
        expect(await page.evaluate(() => document.referrer)).toBe(referer);
        expect(await page.evaluate(() => location.hash)).toBe('#private-fragment');
        tag.expected = 1;
        await choose(page, true);
        const f = fields('legal', path + allowed, root);
        await initialized(page, initial(f));
        await email(page);
        // Full command comparison includes global set, config, consent and every event field.
        await initialized(page, [...initial(f), event(f, 'email_click', { link_location: 'content' })]);
    });
}

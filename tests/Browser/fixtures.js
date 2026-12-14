import { test as base, expect } from '@playwright/test';

import { origins } from './origins.js';

export const tagURL = 'https://www.googletagmanager.com/gtag/js?id=G-TEST123456';

// Observe the pre-load queue without implementing any Google commands.
const mockScript = `
    window.__mockLoads = (window.__mockLoads || 0) + 1;
    window.__atLoad = window.dataLayer.map(command => Array.from(command));
`;

export const test = base.extend({
    maps: async ({}, use) => use({ expected: 0, requests: [] }),
    tag: async ({}, use) => {
        const gate = Promise.withResolvers();
        const tag = { requests: [], expected: 0, mode: 'success', release: gate.resolve, gate: gate.promise };
        try { await use(tag); } finally { tag.release(); }
    },
    networkGuard: [async ({ context, baseURL, maps, tag }, use) => {
        expect(Object.values(origins)).toContain(baseURL);
        let blocked = 0;
        await context.route('**/*', async route => {
            const request = route.request();
            const url = new URL(request.url());
            if (url.origin === baseURL) {
                if (baseURL === origins.baseline) return route.continue();
                return route.continue({ headers: { ...request.headers(), 'x-browser-guard': 'mock-only' } });
            }
            if ([origins.enabled, origins.inquiry].includes(baseURL) && request.url() === tagURL
                && request.method() === 'GET' && request.resourceType() === 'script') {
                tag.requests.push(request.url());
                if (tag.mode === 'delay') await tag.gate;
                if (tag.mode === 'blocked') return route.abort('blockedbyclient');
                if (tag.mode === 'failed') return route.fulfill({ status: 503, body: '' });
                return route.fulfill({ contentType: 'application/javascript', body: mockScript });
            }
            if (url.origin === 'https://www.google.com' && url.pathname === '/maps/embed'
                && [...url.searchParams.keys()].join() === 'pb' && url.searchParams.get('pb').startsWith('!1m18!')
                && request.method() === 'GET' && request.isNavigationRequest()
                && request.frame().parentFrame()?.url() === baseURL + '/kontakt') {
                maps.requests.push(url.pathname);
                return route.fulfill({ contentType: 'text/html', body: '<p>Local map fixture</p>' });
            }
            blocked++;
            return route.abort('blockedbyclient');
        });
        await context.routeWebSocket('**/*', socket => {
            blocked++;
            return socket.close();
        });
        await use();
        expect(tag.requests).toHaveLength(tag.expected);
        expect(maps.requests).toHaveLength(maps.expected);
        expect(blocked, 'Unexpected network requests blocked').toBe(0);
    }, { auto: true }],
});

export { expect };

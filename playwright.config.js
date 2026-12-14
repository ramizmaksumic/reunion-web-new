import { defineConfig, devices } from '@playwright/test';

import { origins } from './tests/Browser/origins.js';

export default defineConfig({
    testDir: './tests/Browser',
    workers: 1,
    reporter: [['list'], ['html', { open: 'never' }]],
    globalSetup: './tests/Browser/start-server.js',
    use: {
        baseURL: origins.baseline,
        serviceWorkers: 'block',
        screenshot: 'only-on-failure',
        trace: 'retain-on-failure',
        launchOptions: {
            // Backstop for requests outside Playwright routing, including redirects.
            args: ['--proxy-server=http://127.0.0.1:1', '--proxy-bypass-list=' + Object.values(origins).map(url => new URL(url).host).join(';'),
                '--host-resolver-rules=MAP * ~NOTFOUND, EXCLUDE 127.0.0.1'],
        },
    },
    projects: [
        { name: 'desktop', use: { ...devices['Desktop Chrome'], browserName: 'chromium' } },
        { name: 'mobile', use: { ...devices['Pixel 7'], browserName: 'chromium' } },
    ],
});

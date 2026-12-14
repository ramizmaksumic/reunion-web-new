import { spawn } from 'node:child_process';
import { existsSync } from 'node:fs';
import { once } from 'node:events';
import { setTimeout as delay } from 'node:timers/promises';

import { origins } from './origins.js';

export default async function startServers() {
    const stops = [];
    const stopAll = () => Promise.all(stops.map(stop => stop()));
    try {
        for (const origin of Object.values(origins)) {
            if (origin !== origins.inquiry) stops.push(await startServer(origin));
        }
        return stopAll;
    } catch (error) {
        await stopAll();
        throw error;
    }
}

export async function startServer(origin, { env = {}, php = [], router = 'server.php' } = {}) {
    if (existsSync('public/hot') || !existsSync('public/build/manifest.json')) {
        throw new Error('Stop Vite dev and run npm run build before browser tests.');
    }

    // Hold the PHP process directly so Windows teardown needs no shell or taskkill.
    const server = spawn('php', [...php, '-d', 'display_errors=0', '-S', new URL(origin).host,
        '-t', 'public', 'tests/Browser/' + router], { windowsHide: true, stdio: 'ignore', env: { ...process.env, ...env } });
    await once(server, 'spawn');
    const stop = async () => {
        if (server.exitCode !== null || server.signalCode !== null) return;
        const exited = once(server, 'exit');
        server.kill();
        await exited;
    };

    try {
        for (let i = 0; i < 50 && server.exitCode === null; i++) {
            await delay(100);
            const response = await fetch(origin + '/__browser_ready', {
                redirect: 'error', signal: AbortSignal.timeout(500),
            }).catch(() => null);
            if (!response) continue;
            if (await response.text() === 'ready-' + server.pid) return stop;
            break;
        }
        throw new Error('Cannot start isolated PHP server at ' + origin);
    } catch (error) {
        await stop();
        throw error;
    }
}

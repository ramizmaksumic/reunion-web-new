import { createServer } from 'node:net';
import { once } from 'node:events';

// A sink only. No outbound sockets, delivery queue, auth, TLS or relay.
export async function captureMail() {
    const sockets = new Set();
    const gate = Promise.withResolvers();
    const mail = { mode: 'accept', connections: 0, attempts: 0, messages: [], release: gate.resolve };
    const server = createServer(socket => {
        sockets.add(socket);
        socket.on('close', () => sockets.delete(socket));
        socket.on('error', () => socket.destroy());
        mail.connections++;
        if (mail.mode === 'disconnect') return socket.destroy();
        const reply = line => socket.write(line + '\r\n');
        let buffer = '', body = '', data = false, from = false, to = false;
        reply('220 localhost ESMTP');
        socket.setEncoding('utf8');
        socket.on('data', chunk => {
            buffer += chunk;
            while (buffer.includes('\r\n')) {
                const index = buffer.indexOf('\r\n');
                const line = buffer.slice(0, index);
                buffer = buffer.slice(index + 2);
                if (data) {
                    if (line !== '.') {
                        body += line.replace(/^\.\./, '.') + '\r\n';
                        if (body.length > 8 * 1024 * 1024) return socket.destroy();
                        continue;
                    }
                    data = from = to = false;
                    mail.attempts++;
                    const message = body;
                    body = '';
                    const accept = () => {
                        if (socket.destroyed) return;
                        mail.messages.push(message);
                        reply('250 2.0.0 Accepted');
                    };
                    if (mail.mode === 'hold') gate.promise.then(accept);
                    else if (mail.mode === 'reject') reply('550 5.7.1 Fixture rejection');
                    else accept();
                } else if (/^(EHLO|HELO) /i.test(line)) reply('250 localhost');
                else if (/^MAIL FROM:<sender@example\.test>$/i.test(line)) {
                    from = true;
                    reply('250 OK');
                } else if (from && /^RCPT TO:<inquiry@example\.test>$/i.test(line)) {
                    to = true;
                    reply('250 OK');
                } else if (line === 'DATA' && to) {
                    data = true;
                    reply('354 End with dot');
                } else if (line === 'RSET') {
                    from = to = false;
                    reply('250 OK');
                } else if (line === 'QUIT') return socket.end('221 Bye\r\n');
                else reply('550 Refused');
            }
        });
    });
    server.listen(0, '127.0.0.1');
    await once(server, 'listening');
    mail.port = server.address().port;
    mail.stop = async () => {
        for (const socket of sockets) socket.destroy();
        mail.release();
        await new Promise(resolve => server.close(resolve));
        mail.messages.length = 0;
    };
    return mail;
}

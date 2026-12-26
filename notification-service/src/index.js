require('dotenv').config();

const http = require('node:http');
const amqp = require('amqplib');

const RABBITMQ_URL = process.env.RABBITMQ_URL || 'amqp://guest:guest@127.0.0.1:5672';
const RABBITMQ_QUEUE = process.env.RABBITMQ_QUEUE || 'laporfasilitas.notifications';
const HEALTH_PORT = Number(process.env.HEALTH_PORT || 8002);

let isConnected = false;
let isShuttingDown = false;
let activeConnection = null;
let activeChannel = null;
let reconnectTimer = null;
let reconnectAttempts = 0;

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function stripHeaderBreaks(value) {
    return String(value ?? '').replace(/[\r\n]+/g, ' ').trim();
}

function validatePayload(payload) {
    if (!payload || typeof payload !== 'object' || Array.isArray(payload)) {
        throw new Error('Invalid payload: expected JSON object');
    }
    const email = String(payload.to_email ?? '').trim();
    if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        throw new Error('Invalid payload: missing or invalid to_email');
    }
    if (!payload.ticket_code || !payload.status_label) {
        throw new Error('Invalid payload: missing ticket_code or status_label');
    }
    return {
        event: stripHeaderBreaks(payload.event || 'ticket.updated'),
        ticket_code: stripHeaderBreaks(payload.ticket_code),
        title: stripHeaderBreaks(payload.title || '-'),
        status_label: stripHeaderBreaks(payload.status_label),
        note: String(payload.note ?? '-'),
        to_email: stripHeaderBreaks(email),
        to_name: stripHeaderBreaks(payload.to_name || email),
    };
}

function buildEmailHtml(payload) {
    const normalized = payload.status_label.toLowerCase();
    let statusColor = '#b45309';

    if (normalized.includes('selesai')) {
        statusColor = '#047857';
    } else if (normalized.includes('tolak')) {
        statusColor = '#b91c1c';
    } else if (normalized.includes('tugas baru') || normalized.includes('ditangani') || normalized.includes('dikerjakan')) {
        statusColor = '#0369a1';
    }

    const portalBase = (process.env.PORTAL_URL || 'http://127.0.0.1:8000').replace(/\/+$/, '');
    let ctaLabel = 'Lihat Tiket';
    let ctaPath = `/tickets/${encodeURIComponent(payload.ticket_code)}`;
    let intro = 'Status tiket fasilitas berikut baru saja diperbarui.';

    if (normalized.includes('laporan baru')) {
        ctaLabel = 'Buka Panel Admin';
        ctaPath = '/admin/tickets';
        intro = 'Ada laporan fasilitas baru yang menunggu ditinjau dan ditugaskan.';
    } else if (normalized.includes('tugas baru')) {
        ctaLabel = 'Buka Daftar Tugas';
        ctaPath = '/teknisi/assigned-tickets';
        intro = 'Kamu ditugaskan menangani laporan fasilitas berikut.';
    }

    const code = escapeHtml(payload.ticket_code);
    const title = escapeHtml(payload.title);
    const status = escapeHtml(payload.status_label);
    const name = escapeHtml(payload.to_name);
    const note = escapeHtml(payload.note);
    const ctaUrl = escapeHtml(`${portalBase}${ctaPath}`);
    const logoUrl = escapeHtml(process.env.EMAIL_LOGO_URL || 'https://raw.githubusercontent.com/SulthanAliGhozi/LaporFasilitas/main/public/images/logo-light.png');

    return `<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"></head>
<body style="margin:0;padding:0;background-color:#f4f4f5;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Helvetica,Arial,sans-serif;color:#18181b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color:#f4f4f5;padding:40px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width:560px;background-color:#ffffff;border:1px solid #e4e4e7;border-top:3px solid #b6252a;border-radius:6px;">
                    <tr>
                        <td style="padding:24px 32px 20px;border-bottom:1px solid #f0f0f2;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td valign="middle">
                                        <img src="${logoUrl}" alt="LaporFasilitas FIT" height="36" style="display:block;height:36px;width:auto;max-width:190px;border:0;font-size:15px;font-weight:700;color:#18181b;">
                                    </td>
                                    <td align="right" valign="middle" style="font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:12px;color:#71717a;">
                                        ${code}
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:28px 32px 32px;">
                            <h1 style="margin:0 0 12px;font-size:20px;font-weight:600;letter-spacing:-0.015em;color:#18181b;line-height:1.35;">${title}</h1>
                            <p style="margin:0 0 6px;font-size:14px;color:#3f3f46;line-height:1.6;">Halo ${name},</p>
                            <p style="margin:0 0 24px;font-size:14px;color:#52525b;line-height:1.6;">${intro}</p>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-top:1px solid #e4e4e7;border-bottom:1px solid #e4e4e7;margin-bottom:24px;">
                                <tr>
                                    <td width="110" valign="top" style="padding:12px 12px 12px 0;font-size:13px;color:#71717a;border-bottom:1px solid #f4f4f5;">Status</td>
                                    <td valign="top" style="padding:12px 0;font-size:13px;font-weight:600;color:${statusColor};border-bottom:1px solid #f4f4f5;">${status}</td>
                                </tr>
                                <tr>
                                    <td width="110" valign="top" style="padding:12px 12px 12px 0;font-size:13px;color:#71717a;border-bottom:1px solid #f4f4f5;">Kode</td>
                                    <td valign="top" style="padding:12px 0;font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;font-size:13px;color:#18181b;border-bottom:1px solid #f4f4f5;">${code}</td>
                                </tr>
                                <tr>
                                    <td width="110" valign="top" style="padding:12px 12px 12px 0;font-size:13px;color:#71717a;">Catatan</td>
                                    <td valign="top" style="padding:12px 0;font-size:13px;color:#27272a;line-height:1.55;">${note}</td>
                                </tr>
                            </table>
                            <table role="presentation" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td style="background-color:#18181b;border-radius:6px;">
                                        <a href="${ctaUrl}" style="display:inline-block;padding:11px 20px;font-size:13px;font-weight:600;color:#ffffff;text-decoration:none;">${ctaLabel}</a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:18px 32px;background-color:#fafafa;border-top:1px solid #f0f0f2;">
                            <p style="margin:0;font-size:12px;color:#71717a;line-height:1.5;">
                                LaporFasilitas · Fakultas Ilmu Terapan, Telkom University.<br>
                                Email ini dikirim otomatis, tidak perlu membalas pesan ini.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>`;
}

async function forwardToBrevo(rawPayload) {
    const payload = validatePayload(rawPayload);
    const apiKey = process.env.BREVO_API_KEY;

    if (!apiKey) {
        console.log('[notification-service] Simulated email:', {
            event: payload.event,
            ticket_code: payload.ticket_code,
            status_label: payload.status_label,
        });
        return;
    }

    const response = await fetch('https://api.brevo.com/v3/smtp/email', {
        method: 'POST',
        signal: AbortSignal.timeout(10000),
        headers: {
            'api-key': apiKey,
            'Content-Type': 'application/json',
            Accept: 'application/json',
        },
        body: JSON.stringify({
            sender: {
                email: process.env.BREVO_SENDER_EMAIL || 'noreply@laporfasilitas.test',
                name: process.env.BREVO_SENDER_NAME || 'LaporFasilitas FIT',
            },
            to: [{ email: payload.to_email, name: payload.to_name }],
            subject: `[${payload.ticket_code}] ${payload.status_label} — ${payload.title}`,
            htmlContent: buildEmailHtml(payload),
        }),
    });

    if (!response.ok) {
        throw new Error(`Brevo API error ${response.status}`);
    }
}

function scheduleReconnect() {
    if (isShuttingDown || reconnectTimer) return;
    reconnectAttempts += 1;
    const delayMs = Math.min(30000, 3000 * (2 ** Math.min(reconnectAttempts - 1, 4)));
    console.warn(`[notification-service] Reconnecting to RabbitMQ in ${delayMs}ms (attempt ${reconnectAttempts})...`);
    reconnectTimer = setTimeout(() => {
        reconnectTimer = null;
        startConsumer();
    }, delayMs);
}

function safeAck(channel, msg) {
    try {
        channel.ack(msg);
    } catch (err) {
        console.error('[notification-service] ack failed:', err.message);
    }
}

function safeNack(channel, msg) {
    try {
        channel.nack(msg, false, false);
    } catch (err) {
        console.error('[notification-service] nack failed:', err.message);
    }
}

async function startConsumer() {
    if (isShuttingDown) return;

    let connection = null;
    try {
        connection = await amqp.connect(RABBITMQ_URL);
        activeConnection = connection;

        connection.on('error', (err) => {
            console.error('[notification-service] RabbitMQ connection error:', err.message);
        });
        connection.on('close', () => {
            isConnected = false;
            if (activeConnection === connection) {
                activeConnection = null;
                activeChannel = null;
            }
            scheduleReconnect();
        });

        const channel = await connection.createChannel();
        activeChannel = channel;

        channel.on('error', (err) => {
            console.error('[notification-service] RabbitMQ channel error:', err.message);
        });
        channel.on('close', () => {
            isConnected = false;
            if (activeChannel === channel) {
                activeChannel = null;
            }
        });

        await channel.assertQueue(RABBITMQ_QUEUE, { durable: true });
        await channel.prefetch(5);

        await channel.consume(RABBITMQ_QUEUE, async (msg) => {
            if (!msg) return;
            try {
                const payload = JSON.parse(msg.content.toString());
                await forwardToBrevo(payload);
                safeAck(channel, msg);
            } catch (err) {
                console.error('[notification-service] Failed to process message:', err.message);
                safeNack(channel, msg);
            }
        });

        isConnected = true;
        reconnectAttempts = 0;
        console.log(`[notification-service] Connected to RabbitMQ, listening on queue "${RABBITMQ_QUEUE}"`);
    } catch (err) {
        isConnected = false;
        if (connection) {
            try {
                await connection.close();
            } catch (_) {
                // ignore partial close failure
            }
        }
        console.warn(`[notification-service] Waiting for RabbitMQ (${err.message})`);
        scheduleReconnect();
    }
}

const server = http.createServer((req, res) => {
    if (req.url === '/health') {
        const statusCode = isConnected ? 200 : 503;
        res.writeHead(statusCode, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({
            service: 'notification-service',
            status: isConnected ? 'ok' : 'degraded',
            rabbitmq_connected: isConnected,
            queue: RABBITMQ_QUEUE,
        }));
        return;
    }
    res.writeHead(404);
    res.end();
});

server.on('error', (err) => {
    console.error('[notification-service] HTTP server error:', err.message);
    process.exit(1);
});

server.listen(HEALTH_PORT, () => {
    console.log(`[notification-service] Health endpoint listening on :${HEALTH_PORT}/health`);
});

async function shutdown(signal) {
    if (isShuttingDown) return;
    isShuttingDown = true;
    isConnected = false;
    console.log(`[notification-service] Received ${signal}, shutting down...`);

    if (reconnectTimer) {
        clearTimeout(reconnectTimer);
        reconnectTimer = null;
    }

    try {
        if (activeChannel) await activeChannel.close();
    } catch (_) {
        // ignore close error
    }
    try {
        if (activeConnection) await activeConnection.close();
    } catch (_) {
        // ignore close error
    }

    server.close(() => process.exit(0));
    setTimeout(() => process.exit(0), 5000).unref();
}

process.on('SIGINT', () => shutdown('SIGINT'));
process.on('SIGTERM', () => shutdown('SIGTERM'));

startConsumer();

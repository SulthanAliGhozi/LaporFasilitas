require('dotenv').config();

const http = require('node:http');
const amqp = require('amqplib');

const RABBITMQ_URL = process.env.RABBITMQ_URL || 'amqp://guest:guest@127.0.0.1:5672';
const RABBITMQ_QUEUE = process.env.RABBITMQ_QUEUE || 'laporfasilitas.notifications';
const HEALTH_PORT = Number(process.env.HEALTH_PORT || 8002);

async function forwardToBrevo(payload) {
    const apiKey = process.env.BREVO_API_KEY;
    if (!apiKey || !payload.to_email) {
        console.log('[notification-service] Simulated email:', {
            event: payload.event,
            ticket_code: payload.ticket_code,
            to_email: payload.to_email,
            status_label: payload.status_label,
        });
        return;
    }

    const response = await fetch('https://api.brevo.com/v3/smtp/email', {
        method: 'POST',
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
            to: [{ email: payload.to_email, name: payload.to_name || payload.to_email }],
            subject: `[${payload.ticket_code}] ${payload.status_label} — ${payload.title}`,
            htmlContent: `
                <h3>Pembaruan Tiket ${payload.ticket_code}</h3>
                <p><strong>Judul:</strong> ${payload.title}</p>
                <p><strong>Status:</strong> ${payload.status_label}</p>
                <p><strong>Catatan:</strong> ${payload.note || '-'}</p>
            `,
        }),
    });

    if (!response.ok) {
        const text = await response.text();
        throw new Error(`Brevo API error ${response.status}: ${text}`);
    }
}

async function startConsumer() {
    let connection;
    try {
        connection = await amqp.connect(RABBITMQ_URL);
        const channel = await connection.createChannel();
        await channel.assertQueue(RABBITMQ_QUEUE, { durable: true });
        channel.prefetch(5);

        console.log(`[notification-service] Connected to RabbitMQ, listening on queue "${RABBITMQ_QUEUE}"`);

        channel.consume(RABBITMQ_QUEUE, async (msg) => {
            if (!msg) return;
            try {
                const payload = JSON.parse(msg.content.toString());
                await forwardToBrevo(payload);
                channel.ack(msg);
            } catch (err) {
                console.error('[notification-service] Failed to process message:', err.message);
                channel.nack(msg, false, false);
            }
        });

        connection.on('close', () => {
            console.warn('[notification-service] RabbitMQ connection closed, retrying in 5s...');
            setTimeout(startConsumer, 5000);
        });
    } catch (err) {
        console.warn(`[notification-service] Waiting for RabbitMQ (${err.message}), retrying in 5s...`);
        setTimeout(startConsumer, 5000);
    }
}

http.createServer((req, res) => {
    if (req.url === '/health') {
        res.writeHead(200, { 'Content-Type': 'application/json' });
        res.end(JSON.stringify({ service: 'notification-service', status: 'ok', queue: RABBITMQ_QUEUE }));
        return;
    }
    res.writeHead(404);
    res.end();
}).listen(HEALTH_PORT, () => {
    console.log(`[notification-service] Health endpoint listening on :${HEALTH_PORT}/health`);
});

startConsumer();

<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;
use Throwable;

class RabbitMqPublisher
{
    public function publish(string $event, array $payload): bool
    {
        if (! config('rabbitmq.enabled', false)) {
            return false;
        }

        $connection = null;
        $channel = null;

        try {
            $connection = new AMQPStreamConnection(
                config('rabbitmq.host', '127.0.0.1'),
                (int) config('rabbitmq.port', 5672),
                config('rabbitmq.user', 'guest'),
                config('rabbitmq.password', 'guest'),
                config('rabbitmq.vhost', '/'),
                false,
                'AMQPLAIN',
                null,
                'en_US',
                1.0,
                1.0
            );

            $channel = $connection->channel();
            $queue = config('rabbitmq.queue', 'laporfasilitas.notifications');
            $channel->queue_declare($queue, false, true, false, false);

            $body = json_encode(array_merge($payload, [
                'event' => $event,
                'published_at' => now()->toIso8601String(),
            ]), JSON_THROW_ON_ERROR);

            $message = new AMQPMessage($body, [
                'content_type' => 'application/json',
                'delivery_mode' => AMQPMessage::DELIVERY_MODE_PERSISTENT,
            ]);

            $channel->basic_publish($message, '', $queue);

            return true;
        } catch (Throwable $e) {
            Log::warning('RabbitMQ publish skipped (broker unavailable)', [
                'event' => $event,
                'error' => $e->getMessage(),
            ]);

            return false;
        } finally {
            try {
                $channel?->close();
            } catch (Throwable) {
            }
            try {
                $connection?->close();
            } catch (Throwable) {
            }
        }
    }
}

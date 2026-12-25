<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class BrevoEmailService
{
    public function sendTicketNotification(
        string $toEmail,
        string $toName,
        string $ticketCode,
        string $title,
        string $statusLabel,
        string $note
    ): bool {
        $apiKey = (string) config('services.brevo.api_key');
        $senderEmail = (string) config('services.brevo.sender_email');
        $senderName = (string) config('services.brevo.sender_name');

        if ($apiKey === '') {
            Log::info('Brevo API key kosong, simulasi pengiriman email tiket.', [
                'to' => $toEmail,
                'ticket_code' => $ticketCode,
                'status' => $statusLabel,
                'note' => $note,
            ]);

            return false;
        }

        $html = view('emails.ticket-status', [
            'toName' => $toName,
            'ticketCode' => $ticketCode,
            'title' => $title,
            'statusLabel' => $statusLabel,
            'note' => $note,
        ])->render();

        $response = Http::withHeaders([
            'api-key' => $apiKey,
            'accept' => 'application/json',
        ])
            ->timeout(10)
            ->post('https://api.brevo.com/v3/smtp/email', [
                'sender' => [
                    'name' => $senderName,
                    'email' => $senderEmail,
                ],
                'to' => [
                    [
                        'email' => $toEmail,
                        'name' => $toName,
                    ],
                ],
                'subject' => "[{$ticketCode}] Status Laporan: {$statusLabel}",
                'htmlContent' => $html,
            ]);

        if ($response->failed()) {
            Log::warning('Gagal mengirim email lewat Brevo API.', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);

            return false;
        }

        return true;
    }
}

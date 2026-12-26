<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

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
                'ticket_code' => $ticketCode,
                'status' => $statusLabel,
            ]);

            return false;
        }

        try {
            $html = view('emails.ticket-status', [
                'toName' => $toName,
                'ticketCode' => $ticketCode,
                'title' => $title,
                'statusLabel' => $statusLabel,
                'note' => $note,
            ])->render();

            $subject = preg_replace('/[\r\n]+/', ' ', "[{$ticketCode}] Status Laporan: {$statusLabel}");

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
                    'subject' => $subject,
                    'htmlContent' => $html,
                ]);

            if ($response->failed()) {
                Log::warning('Gagal mengirim email lewat Brevo API.', [
                    'ticket_code' => $ticketCode,
                    'status' => $response->status(),
                ]);

                return false;
            }

            return true;
        } catch (Throwable $e) {
            Log::warning('Koneksi ke Brevo API gagal.', [
                'ticket_code' => $ticketCode,
                'error' => $e->getMessage(),
            ]);

            return false;
        }
    }
}

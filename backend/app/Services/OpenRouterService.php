<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Location;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class OpenRouterService
{
    public function ask(User $user, string $question): array
    {
        $categories = Category::orderBy('name')->get(['id', 'name', 'sla_hours', 'default_priority']);
        $locations = Location::orderBy('room_name')->get(['id', 'code', 'building', 'floor', 'room_name']);
        $recentTickets = Ticket::query()
            ->when(
                $user->role === 'technician',
                fn ($q) => $q->where('technician_id', $user->id),
                fn ($q) => $q->where('user_id', $user->id)
            )
            ->latest()
            ->limit(5)
            ->get(['ticket_code', 'title', 'status', 'technician_name']);

        $suggestedCategory = $this->matchCategory($question, $categories);
        $suggestedLocation = $this->matchLocation($question, $locations);
        $suggestedTicket = $this->buildSuggestedTicket($question, $suggestedCategory, $suggestedLocation);

        $apiKey = config('services.openrouter.api_key');
        if (blank($apiKey)) {
            return [
                'reply' => $this->localFallbackReply($question, $categories, $recentTickets, $suggestedCategory),
                'suggested_ticket' => $suggestedTicket,
                'provider' => 'local-fallback',
            ];
        }

        try {
            $categoryList = $categories->map(fn ($c) => "{$c->name} (SLA {$c->sla_hours} jam, prioritas {$c->default_priority})")->implode('; ');
            $ticketList = $recentTickets->isEmpty()
                ? 'Belum ada tiket.'
                : $recentTickets->map(fn ($t) => "{$t->ticket_code}: {$t->title} [{$t->status}]")->implode('; ');

            $systemPrompt = "Kamu adalah Asisten AI LaporFasilitas Kampus (Gedung Selaru FIT Telkom University). "
                . "Jawab dalam Bahasa Indonesia yang ramah, ringkas, dan praktis. "
                . "Kategori & SLA yang tersedia: {$categoryList}. "
                . "Tiket terakhir pengguna ({$user->name}): {$ticketList}. "
                . "Jika pengguna melaporkan kerusakan fasilitas, berikan langkah pengecekan awal yang aman lalu sarankan membuat tiket laporan.";

            $baseUrl = rtrim((string) config('services.openrouter.base_url', 'https://openrouter.ai/api/v1'), '/');
            $response = Http::withHeaders([
                'Authorization' => "Bearer {$apiKey}",
                'HTTP-Referer' => config('app.url', 'http://127.0.0.1:8000'),
                'X-Title' => 'LaporFasilitas FIT',
            ])->timeout(20)->post("{$baseUrl}/chat/completions", [
                'model' => config('services.openrouter.model', 'meta-llama/llama-3.1-8b-instruct:free'),
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $question],
                ],
                'temperature' => 0.4,
                'max_tokens' => 450,
            ]);

            if ($response->successful()) {
                $content = data_get($response->json(), 'choices.0.message.content');
                if (filled($content)) {
                    return [
                        'reply' => trim((string) $content),
                        'suggested_ticket' => $suggestedTicket,
                        'provider' => 'openrouter',
                    ];
                }
            }
        } catch (Throwable $e) {
            Log::warning('OpenRouter request failed, using fallback', ['error' => $e->getMessage()]);
        }

        return [
            'reply' => $this->localFallbackReply($question, $categories, $recentTickets, $suggestedCategory),
            'suggested_ticket' => $suggestedTicket,
            'provider' => 'local-fallback',
        ];
    }

    protected function matchCategory(string $question, $categories): ?Category
    {
        $q = Str::lower($question);
        $keywords = [
            'Kelistrikan' => ['listrik', 'lampu', 'stopkontak', 'saklar', 'mati lampu', 'kabel'],
            'AC & Ventilasi' => ['ac', 'dingin', 'panas', 'bocor', 'menetes', 'kipas', 'ventilasi'],
            'Jaringan & Proyektor' => ['wifi', 'internet', 'jaringan', 'proyektor', 'hdmi', 'layar', 'infocus'],
            'Sanitasi & Air' => ['air', 'keran', 'toilet', 'wastafel', 'pipa', 'mampet'],
            'Furnitur & Ruangan' => ['kursi', 'meja', 'pintu', 'jendela', 'papan', 'lemari'],
        ];

        foreach ($keywords as $catName => $words) {
            foreach ($words as $word) {
                if (str_contains($q, $word)) {
                    return $categories->first(fn ($c) => str_contains(Str::lower($c->name), Str::lower(explode(' ', $catName)[0])));
                }
            }
        }

        return null;
    }

    protected function matchLocation(string $question, $locations): ?Location
    {
        $q = Str::lower($question);
        foreach ($locations as $loc) {
            $roomLower = Str::lower($loc->room_name);
            $codeLower = Str::lower($loc->code);
            if (str_contains($q, $roomLower) || str_contains($q, $codeLower)) {
                return $loc;
            }
            if (preg_match('/\(([^)]+)\)/', $loc->room_name, $m)) {
                $shortTag = Str::lower(trim($m[1]));
                if (strlen($shortTag) >= 2 && preg_match('/\b' . preg_quote($shortTag, '/') . '\b/i', $q)) {
                    return $loc;
                }
            }
            foreach (explode(' ', $roomLower) as $word) {
                $clean = trim($word, '()+,.-');
                if (strlen($clean) >= 4 && ! in_array($clean, ['ruang', 'lantai', 'gedung', 'fit', 'lab'], true) && str_contains($q, $clean)) {
                    return $loc;
                }
            }
        }

        return null;
    }

    protected function buildSuggestedTicket(string $question, ?Category $category, ?Location $location = null): ?array
    {
        $q = Str::lower($question);
        $looksLikeIssue = $category !== null || $location !== null || Str::contains($q, ['rusak', 'mati', 'bocor', 'error', 'putus', 'lapor', 'pecah', 'panas', 'menetes', 'mampet']);
        if (! $looksLikeIssue) {
            return null;
        }

        return [
            'category_id' => $category?->id,
            'category_name' => $category?->name,
            'location_id' => $location?->id,
            'location_name' => $location?->room_name,
            'title' => Str::limit(trim($question), 100),
            'description' => trim($question),
        ];
    }

    protected function localFallbackReply(string $question, $categories, $recentTickets, ?Category $category): string
    {
        $q = Str::lower($question);

        if (Str::contains($q, ['status', 'tiket', 'laporanku', 'progres', 'tugas'])) {
            if ($recentTickets->isEmpty()) {
                return 'Saat ini belum ada tiket yang tercatat di akunmu. Kamu bisa klik tombol "Buat Laporan" untuk mengirim aduan fasilitas.';
            }

            $lines = $recentTickets->map(fn ($t) => "• {$t->ticket_code} ({$t->status}) — {$t->title}")->implode("\n");

            return "Berikut status tiket terakhirmu:\n{$lines}";
        }

        if ($category) {
            return "Masalah tersebut termasuk kategori {$category->name} dengan target SLA penanganan {$category->sla_hours} jam. "
                . "Pastikan area sekitar aman, lalu klik tombol \"Buat Tiket dari Chat Ini\" di bawah agar teknisi bisa segera ditugaskan.";
        }

        $slaSummary = $categories->map(fn ($c) => "{$c->name} ({$c->sla_hours} jam)")->implode(', ');

        return "Halo! Saya Asisten LaporFasilitas. Saya bisa bantu cek status tiket, info SLA kategori ({$slaSummary}), atau menyiapkan draf laporan kerusakan. Ceritakan saja kendala fasilitas dan ruangannya.";
    }
}

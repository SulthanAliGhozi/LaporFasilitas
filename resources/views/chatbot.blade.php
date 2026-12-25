@extends('layouts.app')

@section('title', 'Asisten AI')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900 dark:text-white">Asisten AI LaporFasilitas</h1>
            <p class="mt-0.5 text-sm text-slate-500 dark:text-slate-400">Tanyakan status tiket, info SLA kategori, atau ubah keluhan langsung menjadi draf laporan.</p>
        </div>
        @if (count($messages) > 0)
            <form method="POST" action="{{ route('chat.clear') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-xl border border-slate-200 dark:border-[#34343c] hover:bg-slate-50 dark:hover:bg-[#232327] px-3.5 py-2 text-xs font-medium text-slate-600 dark:text-zinc-300 transition cursor-pointer">
                    Bersihkan Chat
                </button>
            </form>
        @endif
    </div>

    @if (session('status'))
        <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2.5 text-xs font-medium text-emerald-700">
            {{ session('status') }}
        </div>
    @endif

    <div class="mt-6 rounded-2xl border border-slate-200/80 dark:border-[#2e2e34] bg-white dark:bg-[#232327] flex flex-col overflow-hidden">
        <div id="chat-messages" class="p-5 space-y-4 max-h-[460px] overflow-y-auto scroll-smooth">
            @if (count($messages) === 0)
                <div class="py-10 text-center space-y-4">
                    <div class="mx-auto w-12 h-12 rounded-2xl bg-[#fdf2f2] dark:bg-[#b6252a]/20 text-[#b6252a] dark:text-red-300 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-800 dark:text-white">Mulai percakapan dengan Asisten AI</p>
                        <p class="mt-1 text-xs text-slate-500 dark:text-zinc-400">Contoh pertanyaan cepat:</p>
                    </div>
                    <div class="flex flex-wrap justify-center gap-2">
                        @foreach (['AC di Lab OPERA menetes', 'Berapa lama SLA kelistrikan?', 'Cek status tiket saya'] as $prompt)
                            <button
                                type="button"
                                onclick="fillChatPrompt({{ Js::from($prompt) }})"
                                class="rounded-full border border-slate-200 dark:border-[#34343c] bg-slate-50 dark:bg-[#1a1a1d] hover:border-[#b6252a] px-3.5 py-1.5 text-xs text-slate-700 dark:text-zinc-200 transition cursor-pointer"
                            >
                                {{ $prompt }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @else
                @foreach ($messages as $msg)
                    @php $isUser = ($msg['sender'] ?? '') === 'user'; @endphp
                    <div class="flex {{ $isUser ? 'justify-end' : 'justify-start' }}">
                        <div class="max-w-[82%] rounded-2xl px-4 py-3 text-sm leading-relaxed {{ $isUser ? 'bg-[#b6252a] text-white rounded-br-sm' : 'bg-slate-100 dark:bg-[#1a1a1d] text-slate-800 dark:text-zinc-100 rounded-bl-sm border border-slate-200/70 dark:border-[#34343c]' }}">
                            <p class="whitespace-pre-line">{{ $msg['message'] }}</p>
                            @if (!empty($msg['created_at_human']))
                                <p class="mt-1 text-[10px] {{ $isUser ? 'text-white/70 text-right' : 'text-slate-400' }}">{{ $msg['created_at_human'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        @if (!empty($suggestedTicket))
            <div class="mx-5 mb-4 rounded-2xl border border-[#b6252a]/25 bg-[#fdf2f2] dark:bg-[#b6252a]/15 p-4 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-bold text-[#b6252a] dark:text-red-300">Chat-to-Ticket Siap Dipakai</p>
                    <p class="text-xs text-slate-600 dark:text-zinc-300 mt-0.5">
                        Kategori: <strong>{{ $suggestedTicket['category_name'] ?? 'Umum' }}</strong>
                        @if (!empty($suggestedTicket['location_name']))
                            · Lokasi: <strong>{{ $suggestedTicket['location_name'] }}</strong>
                        @endif
                        — "{{ $suggestedTicket['title'] }}"
                    </p>
                </div>
                <a
                    href="{{ route('tickets.create', array_filter([
                        'category_id' => $suggestedTicket['category_id'] ?? null,
                        'location_id' => $suggestedTicket['location_id'] ?? null,
                        'title' => $suggestedTicket['title'] ?? null,
                        'description' => $suggestedTicket['description'] ?? null,
                    ])) }}"
                    class="rounded-xl bg-[#b6252a] hover:bg-[#991f23] text-white text-xs font-semibold px-4 py-2 transition"
                >
                    Buat Tiket dari Chat Ini
                </a>
            </div>
        @endif

        <form id="chat-form" method="POST" action="{{ route('chat.send') }}" class="p-4 border-t border-slate-100 dark:border-[#2e2e34] space-y-2">
            @csrf
            <div class="flex items-center gap-3">
                <input
                    id="chat-input"
                    type="text"
                    name="message"
                    value="{{ old('message') }}"
                    required
                    minlength="2"
                    autocomplete="off"
                    placeholder="Tulis keluhan fasilitas atau pertanyaan..."
                    class="flex-1 rounded-xl border border-slate-200 dark:border-[#34343c] bg-slate-50 dark:bg-[#1a1a1d] px-4 py-2.5 text-sm text-slate-800 dark:text-zinc-100 focus:border-[#b6252a] focus:outline-none"
                >
                <button
                    id="chat-submit-btn"
                    type="submit"
                    class="rounded-xl bg-[#b6252a] hover:bg-[#991f23] disabled:opacity-60 text-white text-sm font-semibold px-5 py-2.5 transition cursor-pointer"
                >
                    Kirim
                </button>
            </div>
            @error('message')
                <p class="text-xs text-[#ed1e28]">{{ $message }}</p>
            @enderror
        </form>
    </div>

    <script>
        function fillChatPrompt(text) {
            const input = document.getElementById('chat-input');
            if (input) {
                input.value = text;
                input.focus();
            }
        }

        (function initChatbotView() {
            const box = document.getElementById('chat-messages');
            if (box) {
                box.scrollTop = box.scrollHeight;
            }
            const form = document.getElementById('chat-form');
            const btn = document.getElementById('chat-submit-btn');
            if (form && btn && !form.dataset.bound) {
                form.dataset.bound = '1';
                form.addEventListener('submit', function () {
                    btn.disabled = true;
                    btn.textContent = 'Mengirim...';
                });
            }
        })();
    </script>
@endsection

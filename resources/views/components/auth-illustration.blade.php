@props([
    'badge' => 'Helpdesk Kampus',
    'title' => 'LaporFasilitas FIT',
    'subtitle' => 'Laporkan kerusakan fasilitas Gedung Selaru dan pantau penanganannya secara real-time.',
])

<div class="relative w-full h-full min-h-[480px] flex flex-col justify-between p-8 sm:p-10 overflow-hidden select-none bg-[#161012]">
    {{-- Video Motion Graphic Looping --}}
    <video
        autoplay
        loop
        muted
        playsinline
        class="absolute inset-0 w-full h-full object-cover"
    >
        <source src="{{ asset('media/login-showcase.mp4') }}" type="video/mp4">
    </video>

    {{-- Overlay halus untuk keterbacaan teks atas & bawah --}}
    <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-black/55 via-transparent to-black/75"></div>

    {{-- Header Brand --}}
    <div class="relative z-10 flex items-center justify-between gap-3">
        <div class="inline-flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-[#1a1a1d] ring-1 ring-white/25 p-1.5 flex items-center justify-center shadow-md">
                <img src="{{ asset('images/icon.png') }}" alt="LaporFasilitas" class="w-full h-full object-contain">
            </div>
            <div>
                <p class="text-sm font-bold text-white leading-none">{{ $title }}</p>
                <p class="text-[11px] text-white/75 mt-0.5">Telkom University</p>
            </div>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 px-3 py-1 text-[11px] font-semibold text-white">
            <span class="w-1.5 h-1.5 rounded-full bg-[#ed1e28]"></span>
            {{ $badge }}
        </span>
    </div>

    {{-- Caption Bawah --}}
    <div class="relative z-10 space-y-1.5">
        <p class="text-xs text-white/90 leading-relaxed">
            {{ $subtitle }}
        </p>
        <p class="text-[11px] font-medium text-white/65">
            Gedung Selaru · Fakultas Ilmu Terapan · Telkom University
        </p>
    </div>
</div>

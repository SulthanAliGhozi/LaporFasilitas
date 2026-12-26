@php
    $isTechPanel = filament()->getCurrentPanel()?->getId() === 'teknisi';
@endphp
<div class="mt-5 pt-4 border-t border-slate-200/70 dark:border-[#2e2e34] flex flex-wrap items-center justify-center gap-x-4 gap-y-1 text-xs text-slate-500 dark:text-zinc-400">
    <a href="{{ url('/login') }}" class="font-semibold text-[#b6252a] hover:underline">
        Portal Pelapor
    </a>
    <span>·</span>
    @if ($isTechPanel)
        <a href="{{ url('/admin/login') }}" class="font-semibold text-slate-700 dark:text-zinc-200 hover:text-[#b6252a]">
            Panel Admin
        </a>
    @else
        <a href="{{ url('/teknisi/login') }}" class="font-semibold text-slate-700 dark:text-zinc-200 hover:text-[#b6252a]">
            Panel Teknisi
        </a>
    @endif
</div>

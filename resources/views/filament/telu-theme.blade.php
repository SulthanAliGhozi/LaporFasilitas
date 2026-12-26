<script>
    function applyAdminTheme() {
        const theme = localStorage.getItem('lf_theme') || 'light';
        localStorage.setItem('theme', theme);
        if (theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    }

    applyAdminTheme();
    document.addEventListener('livewire:navigated', applyAdminTheme);

    function toggleAdminTheme() {
        const isDark = document.documentElement.classList.toggle('dark');
        const next = isDark ? 'dark' : 'light';
        localStorage.setItem('lf_theme', next);
        localStorage.setItem('theme', next);
    }

    async function toggleTechAvailability(btn) {
        if (!btn || btn.disabled) return;
        btn.disabled = true;
        try {
            const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || btn.dataset.token || '';
            const res = await fetch(btn.dataset.url, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            if (!res.ok) {
                window.location.reload();
                return;
            }
            const data = await res.json();
            const active = Boolean(data.is_active);
            btn.dataset.active = active ? '1' : '0';
            btn.style.borderColor = active ? '#a7f3d0' : '#fed7aa';
            btn.style.background = active ? '#ecfdf5' : '#fff7ed';
            btn.style.color = active ? '#047857' : '#c2410c';
            const dot = document.getElementById('lf-tech-avail-dot');
            const label = document.getElementById('lf-tech-avail-label');
            if (dot) dot.style.background = active ? '#10b981' : '#f97316';
            if (label) label.textContent = active ? 'Siap Tugas' : 'Sedang Off';
        } finally {
            btn.disabled = false;
        }
    }
</script>

<style>
    :root {
        --lf-admin-canvas: #ffffff;
    }

    html.dark {
        --lf-admin-canvas: #1a1a1d;
    }

    html {
        scroll-behavior: smooth;
    }

    ::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    ::-webkit-scrollbar-thumb {
        background: rgba(148, 163, 184, 0.45);
        border-radius: 9999px;
    }

    @keyframes lfAdminFadeIn {
        from {
            opacity: 0;
        }
        to {
            opacity: 1;
        }
    }

    /* Hindari transform pada .fi-page agar modal position:fixed tidak terkurung/terpotong */
    .fi-main > * {
        animation: lfAdminFadeIn 0.22s ease-out;
    }

    /* Pastikan backdrop & modal selalu menutup seluruh layar dan bisa di-scroll */
    .fi-modal-close-overlay {
        z-index: 50 !important;
    }

    .fi-modal-window-ctn {
        z-index: 60 !important;
        overflow-y: auto !important;
        overscroll-behavior: contain;
    }

    .fi-modal-window {
        max-height: calc(100vh - 3rem) !important;
    }

    .fi-modal-content {
        overflow-y: auto !important;
        min-height: 0 !important;
    }

    /* Sidebar Maroon Tel-U dengan kedalaman cahaya lembut */
    .fi-sidebar {
        background: linear-gradient(165deg, #c2282e 0%, #9b1b20 55%, #731115 100%) !important;
        border-right: none !important;
    }

    html.dark .fi-sidebar {
        background: linear-gradient(165deg, #a61e23 0%, #7d1418 55%, #580b0e 100%) !important;
    }

    .fi-sidebar::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 180px;
        height: 180px;
        border-radius: 9999px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.16) 0%, transparent 70%);
        pointer-events: none;
    }

    .fi-sidebar-nav {
        padding: 1rem 1rem 0.75rem !important;
        position: relative;
        z-index: 10;
    }

    .fi-sidebar-group-label,
    .fi-sidebar-item-label,
    .fi-sidebar-item-icon {
        color: rgba(255, 255, 255, 0.88) !important;
    }

    .fi-sidebar-item-icon {
        width: 1rem !important;
        height: 1rem !important;
        flex-shrink: 0 !important;
    }

    .fi-sidebar-item-label {
        font-size: 0.875rem !important;
        line-height: 1.25rem !important;
    }

    .fi-sidebar-item-btn,
    .fi-sidebar-item-button {
        display: flex !important;
        align-items: center !important;
        border-radius: 1rem !important;
        padding: 0.625rem 1rem !important;
        gap: 0.75rem !important;
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1) !important;
    }

    .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-btn:hover,
    .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-button:hover {
        background-color: rgba(255, 255, 255, 0.15) !important;
        transform: translateX(4px) !important;
    }

    .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-btn:hover .fi-sidebar-item-label,
    .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-btn:hover .fi-sidebar-item-icon,
    .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-button:hover .fi-sidebar-item-label,
    .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-button:hover .fi-sidebar-item-icon {
        color: #ffffff !important;
    }

    /* Elevated Pill Active State + Indikator Titik Merah */
    .fi-sidebar-item.fi-active .fi-sidebar-item-btn,
    .fi-sidebar-item.fi-active .fi-sidebar-item-button {
        position: relative !important;
        background-color: #ffffff !important;
        border-radius: 1rem !important;
        box-shadow: 0 10px 22px -6px rgba(0, 0, 0, 0.28) !important;
    }

    html.dark .fi-sidebar-item.fi-active .fi-sidebar-item-btn,
    html.dark .fi-sidebar-item.fi-active .fi-sidebar-item-button {
        background-color: #1a1a1d !important;
    }

    .fi-sidebar-item.fi-active .fi-sidebar-item-btn::after,
    .fi-sidebar-item.fi-active .fi-sidebar-item-button::after {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 9999px;
        background-color: #ed1e28;
        margin-left: auto;
    }

    .fi-sidebar-item.fi-active .fi-sidebar-item-label,
    .fi-sidebar-item.fi-active .fi-sidebar-item-icon {
        color: #b6252a !important;
        font-weight: 600 !important;
    }

    html.dark .fi-sidebar-item.fi-active .fi-sidebar-item-label,
    html.dark .fi-sidebar-item.fi-active .fi-sidebar-item-icon {
        color: #ffffff !important;
    }

    @media (min-width: 1024px) {
        .fi-body {
            max-width: 1440px !important;
            margin: 0 auto !important;
            padding: 1rem !important;
            background: transparent !important;
            box-shadow: none !important;
            position: relative !important;
        }

        .fi-sidebar-header {
            display: none !important;
        }

        .fi-sidebar {
            position: fixed !important;
            top: 1rem !important;
            left: max(1rem, calc((100vw - 1440px) / 2 + 1rem)) !important;
            width: 16rem !important;
            height: calc(100vh - 2rem) !important;
            border-radius: 1.5rem !important;
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.16) !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
            z-index: 40 !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
        }

        .fi-topbar-ctn {
            margin-left: 17rem !important;
            width: calc(100% - 17rem) !important;
            box-sizing: border-box !important;
            border-radius: 1.5rem 1.5rem 0 0 !important;
            box-shadow: none !important;
        }

        .fi-topbar {
            background: transparent !important;
            box-shadow: none !important;
            padding-left: 1.5rem !important;
            padding-right: 1.5rem !important;
        }

        .fi-topbar .fi-logo {
            display: none !important;
        }

        .fi-layout {
            margin-left: 17rem !important;
            width: calc(100% - 17rem) !important;
            box-sizing: border-box !important;
            padding: 0 !important;
            min-height: calc(100vh - 6.5rem) !important;
        }

        .fi-main-ctn {
            width: 100% !important;
            border-radius: 0 0 1.5rem 1.5rem !important;
        }

        .fi-main {
            padding: 1.5rem 2rem 2rem !important;
            max-width: 100% !important;
        }
    }

    /* Light Mode Palette */
    html:not(.dark) body {
        background-color: #f4f5f7 !important;
        color: #0f172a !important;
    }

    html:not(.dark) .fi-topbar-ctn {
        background: #ffffff !important;
    }

    html:not(.dark) .fi-topbar {
        border-bottom: 1px solid #f1f5f9 !important;
    }

    html:not(.dark) .fi-main-ctn {
        background-color: #ffffff !important;
    }

    html:not(.dark) .lf-card,
    html:not(.dark) .fi-wi-stats-overview-stat,
    html:not(.dark) .fi-section,
    html:not(.dark) .fi-ta-ctn {
        background-color: #ffffff !important;
        border: 1px solid rgba(226, 232, 240, 0.85) !important;
        border-radius: 1rem !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03) !important;
    }

    html:not(.dark) .lf-title { color: #0f172a; }
    html:not(.dark) .lf-text { color: #1e293b; }
    html:not(.dark) .lf-muted { color: #64748b; }
    html:not(.dark) .lf-divider { border-color: #f1f5f9; }
    html:not(.dark) .lf-track { background-color: #f1f5f9; }
    html:not(.dark) .lf-btn-outline { background: #ffffff; border: 1px solid #e2e8f0; color: #334155; }
    html:not(.dark) .lf-search-input { background-color: #f1f5f9; color: #334155; }
    html:not(.dark) .lf-dropdown { background: #ffffff; border: 1px solid #e2e8f0; }

    /* Warm Charcoal Dark Mode */
    html.dark body {
        background-color: #121214 !important;
        color: #f4f4f5 !important;
    }

    html.dark .fi-topbar-ctn {
        background: #1a1a1d !important;
    }

    html.dark .fi-topbar {
        border-bottom: 1px solid #27272c !important;
    }

    html.dark .fi-main-ctn {
        background-color: #1a1a1d !important;
    }

    html.dark .lf-card,
    html.dark .fi-wi-stats-overview-stat,
    html.dark .fi-section,
    html.dark .fi-ta-ctn {
        background-color: #232327 !important;
        border: 1px solid #2e2e34 !important;
        border-radius: 1rem !important;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25) !important;
    }

    html.dark .lf-title { color: #f4f4f5; }
    html.dark .lf-text { color: #e4e4e7; }
    html.dark .lf-muted { color: #a1a1aa; }
    html.dark .lf-divider { border-color: #2e2e34; }
    html.dark .lf-track { background-color: #2e2e34; }
    html.dark .lf-btn-outline { background: #232327; border: 1px solid #383840; color: #e4e4e7; }
    html.dark .lf-search-input { background-color: #232327; color: #f4f4f5; border-color: #2e2e34; }
    html.dark .lf-dropdown { background: #232327; border: 1px solid #2e2e34; }
</style>

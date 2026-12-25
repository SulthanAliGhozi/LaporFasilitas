<script>
    (function () {
        const theme = localStorage.getItem('lf_theme') || 'light';
        localStorage.setItem('theme', theme);
        if (theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    })();

    function toggleAdminTheme() {
        const isDark = document.documentElement.classList.toggle('dark');
        const next = isDark ? 'dark' : 'light';
        localStorage.setItem('lf_theme', next);
        localStorage.setItem('theme', next);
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

    @keyframes lfAdminFadeUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .fi-main > * {
        animation: lfAdminFadeUp 0.35s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    /* Sidebar Maroon Tel-U */
    .fi-sidebar {
        background: transparent !important;
        border-right: none !important;
    }

    .fi-sidebar-header {
        display: none !important;
    }

    .fi-sidebar-nav {
        padding: 1rem 0 0.75rem 0.75rem !important;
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
        border-radius: 0.75rem !important;
        padding: 0.625rem 1rem !important;
        gap: 0.75rem !important;
        margin-right: 1rem !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-btn:hover,
    .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-button:hover {
        background-color: rgba(0, 0, 0, 0.18) !important;
        transform: translateX(3px) !important;
    }

    .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-btn:hover .fi-sidebar-item-label,
    .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-btn:hover .fi-sidebar-item-icon,
    .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-button:hover .fi-sidebar-item-label,
    .fi-sidebar-item:not(.fi-active) .fi-sidebar-item-button:hover .fi-sidebar-item-icon {
        color: #ffffff !important;
    }

    /* Connected Inverted-Curve Active Tab (ala SentinelSoftware) */
    @media (min-width: 1024px) {
        .fi-sidebar-item.fi-active .fi-sidebar-item-btn,
        .fi-sidebar-item.fi-active .fi-sidebar-item-button {
            position: relative !important;
            background-color: var(--lf-admin-canvas) !important;
            border-radius: 9999px 0 0 9999px !important;
            margin-right: 0 !important;
            padding-right: 1.5rem !important;
            box-shadow: none !important;
            overflow: visible !important;
        }

        .fi-sidebar-item.fi-active .fi-sidebar-item-btn::before,
        .fi-sidebar-item.fi-active .fi-sidebar-item-button::before {
            content: '';
            position: absolute;
            right: 0;
            top: -18px;
            width: 18px;
            height: 18px;
            background: radial-gradient(circle at 0 0, transparent 18px, var(--lf-admin-canvas) 18.5px);
            pointer-events: none;
        }

        .fi-sidebar-item.fi-active .fi-sidebar-item-btn::after,
        .fi-sidebar-item.fi-active .fi-sidebar-item-button::after {
            content: '';
            position: absolute;
            right: 0;
            bottom: -18px;
            width: 18px;
            height: 18px;
            background: radial-gradient(circle at 0 100%, transparent 18px, var(--lf-admin-canvas) 18.5px);
            pointer-events: none;
        }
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
            max-width: 1410px !important;
            margin: 1rem auto !important;
            padding: 0.75rem !important;
            border-radius: 1.5rem !important;
            background: linear-gradient(180deg, #b6252a 0%, #8f1a1e 100%) !important;
            box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.14) !important;
            position: relative !important;
            min-height: calc(100vh - 2rem) !important;
        }

        html.dark .fi-body {
            background: linear-gradient(180deg, #9e1c21 0%, #6f1216 100%) !important;
        }

        .fi-sidebar {
            position: fixed !important;
            top: 1.75rem !important;
            left: max(1.75rem, calc((100vw - 1410px) / 2 + 0.75rem)) !important;
            width: 15.25rem !important;
            height: calc(100vh - 3.5rem) !important;
            z-index: 40 !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
        }

        .fi-topbar-ctn {
            margin-left: 15.25rem !important;
            width: calc(100% - 15.25rem) !important;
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
            margin-left: 15.25rem !important;
            width: calc(100% - 15.25rem) !important;
            box-sizing: border-box !important;
            padding: 0 !important;
            min-height: calc(100vh - 7.5rem) !important;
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

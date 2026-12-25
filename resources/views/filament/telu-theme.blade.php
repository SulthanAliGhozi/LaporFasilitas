<style>
    /* Layout 1:1 dengan Dashboard Pelapor */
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

    html:not(.dark) body,
    html:not(.dark) .fi-body {
        background-color: #f4f5f7 !important;
        color: #0f172a !important;
    }

    .fi-sidebar {
        background: linear-gradient(180deg, #b6252a 0%, #8f1a1e 100%) !important;
        border-right: none !important;
    }

    .fi-sidebar-header {
        display: none !important;
    }

    .fi-sidebar-nav {
        padding: 1.25rem 1rem 0.75rem !important;
    }

    .fi-sidebar-group-label,
    .fi-sidebar-item-label,
    .fi-sidebar-item-icon {
        color: rgba(255, 255, 255, 0.88) !important;
    }

    .fi-sidebar-item-button {
        border-radius: 0.75rem !important;
        padding: 0.55rem 0.85rem !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
    }

    .fi-sidebar-item-button:hover {
        background-color: rgba(255, 255, 255, 0.2) !important;
        transform: translateX(4px) !important;
    }

    .fi-sidebar-item.fi-active .fi-sidebar-item-button:hover,
    .fi-sidebar-item-active .fi-sidebar-item-button:hover {
        background-color: #ffffff !important;
        transform: none !important;
    }

    .fi-sidebar-item.fi-active .fi-sidebar-item-button,
    .fi-sidebar-item-active .fi-sidebar-item-button {
        background-color: #ffffff !important;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12) !important;
    }

    .fi-sidebar-item.fi-active .fi-sidebar-item-label,
    .fi-sidebar-item.fi-active .fi-sidebar-item-icon,
    .fi-sidebar-item-active .fi-sidebar-item-label,
    .fi-sidebar-item-active .fi-sidebar-item-icon {
        color: #b6252a !important;
        font-weight: 600 !important;
    }

    @media (min-width: 1024px) {
        .fi-body {
            max-width: 1440px !important;
            margin: 0 auto !important;
            padding: 1rem !important;
            position: relative !important;
        }

        .fi-sidebar {
            position: fixed !important;
            top: 1rem !important;
            left: max(1rem, calc((100vw - 1440px) / 2 + 1rem)) !important;
            width: 16rem !important;
            height: calc(100vh - 2rem) !important;
            border-radius: 1.5rem !important;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.14) !important;
            z-index: 40 !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
        }

        .fi-topbar-ctn {
            margin-left: 17rem !important;
            width: calc(100% - 17rem) !important;
            box-sizing: border-box !important;
            background: #ffffff !important;
            border-radius: 1.5rem 1.5rem 0 0 !important;
            border-top: 1px solid rgba(226, 232, 240, 0.8) !important;
            border-left: 1px solid rgba(226, 232, 240, 0.8) !important;
            border-right: 1px solid rgba(226, 232, 240, 0.8) !important;
            box-shadow: none !important;
        }

        .fi-topbar {
            background: transparent !important;
            border-bottom: 1px solid #f1f5f9 !important;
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
            background-color: #fcfcfd !important;
            border-radius: 0 0 1.5rem 1.5rem !important;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8) !important;
            border-left: 1px solid rgba(226, 232, 240, 0.8) !important;
            border-right: 1px solid rgba(226, 232, 240, 0.8) !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04) !important;
        }

        .fi-main {
            padding: 1.5rem 2rem 2rem !important;
            max-width: 100% !important;
        }
    }

    .fi-wi-stats-overview-stat,
    .fi-section,
    .fi-ta-ctn {
        background-color: #ffffff !important;
        border-radius: 1rem !important;
        border: 1px solid rgba(226, 232, 240, 0.85) !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03) !important;
    }
</style>

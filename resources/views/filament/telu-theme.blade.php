<style>
    /* Layout Mengambang (Floating Rounded) serasi dengan Dashboard Pelapor */
    @media (min-width: 1024px) {
        .fi-layout {
            padding: 1rem !important;
            gap: 1rem !important;
            max-width: 1440px !important;
            margin-left: auto !important;
            margin-right: auto !important;
        }

        .fi-sidebar {
            border-radius: 1.5rem !important;
            height: calc(100vh - 2rem) !important;
            top: 1rem !important;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.14) !important;
            overflow: hidden !important;
        }

        .fi-main-ctn {
            border-radius: 1.5rem !important;
            overflow: hidden !important;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06) !important;
        }
    }

    /* Sidebar Maroon Telkom University */
    .fi-sidebar {
        background: linear-gradient(180deg, #b6252a 0%, #8f1a1e 100%) !important;
        border-right: none !important;
    }

    .fi-sidebar-header {
        background: transparent !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.16) !important;
        padding-top: 1.25rem !important;
        padding-bottom: 1.25rem !important;
    }

    .fi-sidebar-header .fi-logo,
    .fi-sidebar-header a,
    .fi-sidebar-header span {
        color: #ffffff !important;
        font-weight: 700 !important;
        letter-spacing: -0.01em !important;
    }

    .fi-sidebar-group-label,
    .fi-sidebar-item-label,
    .fi-sidebar-item-icon {
        color: rgba(255, 255, 255, 0.88) !important;
    }

    .fi-sidebar-item-button {
        border-radius: 0.75rem !important;
        transition: all 0.15s ease !important;
    }

    .fi-sidebar-item-button:hover {
        background-color: rgba(255, 255, 255, 0.14) !important;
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

    /* Light Mode */
    html:not(.dark) body,
    html:not(.dark) .fi-body {
        background-color: #f4f5f7 !important;
        color: #0f172a !important;
    }

    html:not(.dark) .fi-main-ctn {
        background-color: #ffffff !important;
        border: 1px solid rgba(226, 232, 240, 0.8) !important;
    }

    html:not(.dark) .fi-topbar {
        background-color: #ffffff !important;
        border-bottom: 1px solid #f1f5f9 !important;
    }

    html:not(.dark) .fi-wi-stats-overview-stat,
    html:not(.dark) .fi-section,
    html:not(.dark) .fi-ta-ctn {
        background-color: #ffffff !important;
        border-radius: 1rem !important;
        border: 1px solid rgba(226, 232, 240, 0.85) !important;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03) !important;
    }

    /* Dark Mode */
    html.dark body,
    html.dark .fi-body {
        background-color: #020617 !important;
        color: #f1f5f9 !important;
    }

    html.dark .fi-main-ctn {
        background-color: #0f172a !important;
        border: 1px solid #1e293b !important;
    }

    html.dark .fi-topbar {
        background-color: #0f172a !important;
        border-bottom: 1px solid #1e293b !important;
    }

    html.dark .fi-wi-stats-overview-stat,
    html.dark .fi-section,
    html.dark .fi-ta-ctn {
        background-color: rgba(30, 41, 59, 0.7) !important;
        border-radius: 1rem !important;
        border: 1px solid #1e293b !important;
        box-shadow: 0 1px 4px rgba(0, 0, 0, 0.35) !important;
    }

    html.dark .fi-sidebar-item.fi-active .fi-sidebar-item-button,
    html.dark .fi-sidebar-item-active .fi-sidebar-item-button {
        background-color: #0f172a !important;
    }

    html.dark .fi-sidebar-item.fi-active .fi-sidebar-item-label,
    html.dark .fi-sidebar-item.fi-active .fi-sidebar-item-icon,
    html.dark .fi-sidebar-item-active .fi-sidebar-item-label,
    html.dark .fi-sidebar-item-active .fi-sidebar-item-icon {
        color: #ffffff !important;
    }
</style>

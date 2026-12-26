<div class="lf-admin-auth lf-auth-backdrop fixed inset-0 w-screen h-screen overflow-y-auto text-slate-800 dark:text-zinc-100 antialiased flex items-center justify-center p-4 sm:p-6">
    @vite(['resources/css/app.css'])

    <style>
        html, body, .fi-body {
            margin: 0 !important;
            padding: 0 !important;
            background: transparent !important;
        }
        .lf-auth-backdrop {
            background-color: #f3e9ea;
            background-image:
                radial-gradient(at 15% 15%, rgba(182, 37, 42, 0.22) 0px, transparent 48%),
                radial-gradient(at 88% 82%, rgba(237, 30, 40, 0.16) 0px, transparent 45%),
                radial-gradient(rgba(182, 37, 42, 0.12) 1px, transparent 1px);
            background-size: auto, auto, 24px 24px;
        }
        html.dark .lf-auth-backdrop {
            background-color: #121214;
            background-image:
                radial-gradient(at 15% 15%, rgba(182, 37, 42, 0.28) 0px, transparent 50%),
                radial-gradient(at 88% 82%, rgba(237, 30, 40, 0.16) 0px, transparent 45%),
                radial-gradient(rgba(255, 255, 255, 0.06) 1px, transparent 1px);
            background-size: auto, auto, 24px 24px;
        }
        .lf-admin-auth .fi-simple-header {
            text-align: left !important;
            margin-bottom: 1.25rem !important;
        }
        .lf-admin-auth .fi-simple-header-heading {
            font-size: 1.5rem !important;
            font-weight: 800 !important;
            letter-spacing: -0.025em !important;
        }
        .lf-admin-auth .fi-input-wrp {
            border-radius: 1rem !important;
            background-color: rgba(241, 245, 249, 0.85) !important;
            padding: 0.2rem 0.35rem !important;
        }
        html.dark .lf-admin-auth .fi-input-wrp {
            background-color: #232327 !important;
        }
        .lf-admin-auth .fi-btn-primary,
        .lf-admin-auth .fi-btn-color-primary,
        .lf-admin-auth .fi-form-actions button[type="submit"],
        .lf-admin-auth button[type="submit"].fi-btn {
            border-radius: 9999px !important;
            padding-top: 0.75rem !important;
            padding-bottom: 0.75rem !important;
            background: #b6252a !important;
            background-color: #b6252a !important;
            border-color: #b6252a !important;
            color: #ffffff !important;
            box-shadow: 0 10px 24px -8px rgba(182, 37, 42, 0.45) !important;
        }
        .lf-admin-auth .fi-btn-primary:hover,
        .lf-admin-auth .fi-btn-color-primary:hover,
        .lf-admin-auth .fi-form-actions button[type="submit"]:hover,
        .lf-admin-auth button[type="submit"].fi-btn:hover {
            background: #9e1c21 !important;
            background-color: #9e1c21 !important;
            color: #ffffff !important;
        }
        .lf-admin-auth .fi-form-actions button[type="submit"] .fi-btn-label,
        .lf-admin-auth .fi-form-actions button[type="submit"] svg {
            color: #ffffff !important;
        }
    </style>

    <div class="w-full max-w-5xl bg-white dark:bg-[#1a1a1d] rounded-[2rem] shadow-[0_28px_80px_-18px_rgba(124,20,24,0.28)] overflow-hidden grid grid-cols-1 lg:grid-cols-12 border border-white/80 dark:border-[#2e2e34]">
        {{-- Kiri: Form Login Filament --}}
        <div class="lg:col-span-6 p-8 sm:p-12 flex flex-col justify-center">
            <img src="{{ asset('images/logo-light.png') }}" alt="LaporFasilitas FIT" class="h-12 w-auto object-contain mb-5 self-start dark:hidden">
            <img src="{{ asset('images/logo-dark.png') }}" alt="LaporFasilitas FIT" class="h-12 w-auto object-contain mb-5 self-start hidden dark:block">

            <div class="mb-4">
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">{{ $this->getHeading() }}</h1>
                @if ($sub = $this->getSubheading())
                    <p class="mt-1.5 text-sm text-slate-500 dark:text-zinc-400">{{ $sub }}</p>
                @endif
            </div>

            {{ $this->content }}
        </div>

        {{-- Kanan: Panel Video Showcase --}}
        <div class="hidden lg:block lg:col-span-6" wire:ignore>
            <x-auth-illustration
                :badge="$this->getPanelBadge()"
                :subtitle="$this->getPanelSubtitle()"
            />
        </div>
    </div>
</div>

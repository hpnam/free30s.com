@php
    $variant = $variant ?? 'app';
    $bodyClass = trim('font-sans antialiased ' . ($bodyClass ?? ''));
    $wrapperClass = trim($wrapperClass ?? 'min-h-screen app-shell');
    $mainClass = trim($mainClass ?? '');
    $mainClassAttribute = $mainClass === '' ? '' : ' class="' . e($mainClass) . '"';
    $footerPrimaryLinks = auth()->check()
        ? [
            ['label' => __('Dashboard'), 'href' => route('dashboard')],
            ['label' => __('Orders'), 'href' => route('orders.index')],
            ['label' => __('Wallet'), 'href' => route('wallet.dashboard')],
            ['label' => __('Profile'), 'href' => route('profile.show')],
        ]
        : [
            ['label' => __('Home'), 'href' => route('home')],
            ['label' => __('Fast Sampling'), 'href' => route('orders.fast-sampling')],
            ['label' => __('Log in'), 'href' => route('login')],
        ];
    $footerUtilityLinks = [
        ['label' => __('Fast Sampling'), 'href' => route('orders.fast-sampling')],
        ['label' => __('Workspace'), 'href' => auth()->check() ? route('workspace') : route('home')],
    ];
    $currentYear = now()->year;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

        <style>[x-cloak]{ display: none !important; }</style>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
        @stack('styles')
        @include('orders._light-theme')

        <style>
            :root {
                --body-gradient-app: linear-gradient(0deg, #eeeeeeff 0%, #edded3ff 100%);
                --body-gradient-guest: linear-gradient(136deg, #fdfcfb 0%, #e2d1c3 100%);
                --body-gradient: var(--body-gradient-app);
            }

            body {
                background-image: var(--body-gradient);
                position: relative;
                z-index: 0;
            }

            body::before {
                content: "";
                position: fixed;
                inset: 0;
                background: url("/images/grid-diagonal.svg");
                opacity: 0.3;
                pointer-events: none;
                z-index: -1; /* 👈 quan trọng */
            }

            body[data-layout='guest'] {
                --body-gradient: var(--body-gradient-guest);
            }

            .primary-nav {
                position: sticky;
                top: 0;
                z-index: 40;
                border-bottom: 1px solid rgba(255, 255, 255, 0.06);
                background:
                    linear-gradient(120deg, rgba(17, 19, 18, 0.96), rgba(37, 19, 24, 0.94));
                box-shadow: 0 18px 40px rgba(13, 15, 14, 0.16);
                backdrop-filter: blur(16px);
            }

            .primary-nav-bar {
                display: flex;
                min-height: 5rem;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
            }

            .primary-nav-left,
            .primary-nav-right {
                display: flex;
                align-items: center;
                gap: 0.85rem;
            }

            .primary-nav-right {
                margin-left: auto;
            }

            .primary-brand {
                display: inline-flex;
                align-items: center;
                gap: 0.9rem;
                min-width: 0;
                color: #f6f2ea;
            }

            .primary-brand:hover {
                color: #ffffff;
            }

            .primary-brand-mark {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 3rem;
                height: 3rem;
                border-radius: 1rem;
                background: linear-gradient(160deg, rgba(255, 255, 255, 0.1), rgba(202, 247, 99, 0.08));
                border: 1px solid rgba(255, 255, 255, 0.08);
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.08);
            }

            .primary-brand-copy {
                display: grid;
                gap: 0.08rem;
                min-width: 0;
            }

            .primary-brand-copy strong {
                font-size: 0.98rem;
                font-weight: 700;
                letter-spacing: -0.03em;
            }

            .primary-brand-copy span {
                font-size: 0.72rem;
                letter-spacing: 0.2em;
                text-transform: uppercase;
                color: rgba(246, 242, 234, 0.62);
            }

            .primary-route-rail {
                margin-left: 1rem;
                padding: 0.35rem;
                border-radius: 999px;
                border: 1px solid rgba(255, 255, 255, 0.08);
                background: rgba(255, 255, 255, 0.04);
                gap: 0.2rem;
            }

            .primary-admin-menu {
                position: relative;
                margin-left: 0.45rem;
            }

            .primary-admin-trigger {
                display: inline-flex;
                align-items: center;
                gap: 0.45rem;
                min-height: 2.8rem;
                padding: 0.72rem 0.95rem;
                border-radius: 999px;
                border: 1px solid rgba(202, 247, 99, 0.16);
                background: rgba(202, 247, 99, 0.08);
                color: #caf763;
                font-size: 0.82rem;
                font-weight: 700;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                transition: transform 160ms ease, border-color 160ms ease, background-color 160ms ease;
            }

            .primary-admin-trigger:hover {
                transform: translateY(-1px);
                border-color: rgba(202, 247, 99, 0.28);
                background: rgba(202, 247, 99, 0.13);
            }

            .primary-admin-panel {
                position: absolute;
                top: calc(100% + 0.7rem);
                left: 0;
                display: grid;
                gap: 0.35rem;
                min-width: 14rem;
                padding: 0.75rem;
                border-radius: 1.1rem;
                border: 1px solid rgba(202, 247, 99, 0.14);
                background: rgba(18, 22, 21, 0.96);
                box-shadow: 0 22px 44px rgba(10, 12, 11, 0.32);
                backdrop-filter: blur(16px);
            }

            .primary-admin-link {
                display: inline-flex;
                align-items: center;
                min-height: 2.4rem;
                padding: 0.65rem 0.8rem;
                border-radius: 0.85rem;
                color: rgba(246, 242, 234, 0.8);
                font-size: 0.84rem;
                font-weight: 600;
                transition: background-color 160ms ease, color 160ms ease;
            }

            .primary-admin-link:hover,
            .primary-admin-link.is-active {
                background: rgba(202, 247, 99, 0.1);
                color: #caf763;
            }

            .primary-nav-link-featured {
                border-color: rgba(202, 247, 99, 0.18) !important;
                background: rgba(202, 247, 99, 0.12) !important;
                color: #caf763 !important;
            }

            .primary-mobile-featured {
                color: #caf763 !important;
            }

            .primary-balance-pill,
            .primary-utility-button,
            .primary-login-link,
            .primary-locale-button,
            .primary-profile-trigger,
            .primary-hamburger {
                color: #f6f2ea;
            }

            .primary-balance-pill {
                align-items: center;
                gap: 0.6rem;
                padding: 0.65rem 0.95rem;
                border-radius: 999px;
                border: 1px solid rgba(202, 247, 99, 0.18);
                background: rgba(202, 247, 99, 0.08);
                box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.05);
            }

            .primary-balance-pill span {
                font-size: 0.72rem;
                letter-spacing: 0.18em;
                text-transform: uppercase;
                color: rgba(246, 242, 234, 0.64);
            }

            .primary-balance-pill strong {
                font-size: 0.86rem;
                color: #caf763;
            }

            .primary-utility-button,
            .primary-locale-button,
            .primary-login-link {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                min-height: 2.75rem;
                padding: 0.7rem 0.95rem;
                border-radius: 999px;
                border: 1px solid rgba(255, 255, 255, 0.08);
                background: rgba(255, 255, 255, 0.04);
                font-size: 0.8rem;
                font-weight: 600;
                line-height: 1;
                transition: border-color 160ms ease, background-color 160ms ease, transform 160ms ease;
            }

            .primary-utility-button:hover,
            .primary-locale-button:hover,
            .primary-login-link:hover {
                transform: translateY(-1px);
                border-color: rgba(202, 247, 99, 0.24);
                background: rgba(255, 255, 255, 0.08);
            }

            .primary-profile-trigger {
                display: inline-flex;
                align-items: center;
                gap: 0.75rem;
                padding: 0.45rem 0.7rem 0.45rem 0.45rem;
                border-radius: 999px;
                border: 1px solid rgba(255, 255, 255, 0.08);
                background: rgba(255, 255, 255, 0.04);
                transition: border-color 160ms ease, background-color 160ms ease, transform 160ms ease;
            }

            .primary-profile-trigger:hover {
                transform: translateY(-1px);
                border-color: rgba(202, 247, 99, 0.24);
                background: rgba(255, 255, 255, 0.08);
            }

            .primary-profile-copy {
                display: grid;
                min-width: 0;
                text-align: left;
            }

            .primary-profile-copy strong,
            .primary-profile-copy span {
                max-width: 12rem;
                overflow: hidden;
                text-overflow: ellipsis;
                white-space: nowrap;
            }

            .primary-profile-copy strong {
                font-size: 0.82rem;
                font-weight: 600;
            }

            .primary-profile-copy span {
                font-size: 0.72rem;
                color: rgba(246, 242, 234, 0.62);
            }

            .primary-profile-avatar {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 2.25rem;
                height: 2.25rem;
                border-radius: 999px;
                background: rgba(202, 247, 99, 0.18);
                color: #caf763;
                font-size: 0.85rem;
                font-weight: 700;
            }

            .primary-dropdown-section {
                padding: 0.55rem 1rem 0.35rem;
                font-size: 0.68rem;
                letter-spacing: 0.18em;
                text-transform: uppercase;
                color: rgba(246, 242, 234, 0.45);
            }

            .primary-hamburger {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 2.9rem;
                height: 2.9rem;
                border-radius: 999px;
                border: 1px solid rgba(255, 255, 255, 0.08);
                background: rgba(255, 255, 255, 0.04);
            }

            .primary-mobile-panel {
                display: grid;
                gap: 1rem;
                padding: 0 0 1rem;
            }

            .primary-subnav {
                display: flex;
                flex-wrap: wrap;
                gap: 1rem;
                padding: 0 0 0.9rem;
                border-top: 1px solid rgba(255, 255, 255, 0.06);
            }

            .primary-subnav-group {
                display: flex;
                align-items: center;
                gap: 0.85rem;
                min-width: 0;
                padding-top: 0.7rem;
            }

            .primary-subnav-label {
                font-size: 0.66rem;
                letter-spacing: 0.22em;
                text-transform: uppercase;
                color: rgba(246, 242, 234, 0.42);
            }

            .primary-subnav-links {
                display: flex;
                flex-wrap: wrap;
                gap: 0.15rem 0.6rem;
            }

            .primary-subnav-link {
                position: relative;
                display: inline-flex;
                align-items: center;
                min-height: 1.85rem;
                color: rgba(246, 242, 234, 0.74);
                font-size: 0.8rem;
                font-weight: 600;
                transition: color 160ms ease;
            }

            .primary-subnav-link::after {
                content: "";
                position: absolute;
                left: 0;
                right: 0;
                bottom: 0.1rem;
                height: 1px;
                background: rgba(202, 247, 99, 0.88);
                transform: scaleX(0);
                transform-origin: left center;
                transition: transform 160ms ease;
            }

            .primary-subnav-link:hover,
            .primary-subnav-link.is-active {
                color: #caf763;
            }

            .primary-subnav-link:hover::after,
            .primary-subnav-link.is-active::after {
                transform: scaleX(1);
            }

            .primary-mobile-links,
            .primary-mobile-account {
                border: 1px solid rgba(255, 255, 255, 0.08);
                border-radius: 1.35rem;
                background: rgba(255, 255, 255, 0.04);
                overflow: hidden;
            }

            .primary-mobile-account {
                padding: 1rem;
                color: #f6f2ea;
            }

            .primary-mobile-account-head {
                display: flex;
                align-items: center;
                gap: 0.8rem;
            }

            .primary-mobile-name {
                font-size: 0.96rem;
                font-weight: 600;
            }

            .primary-mobile-email {
                font-size: 0.78rem;
                color: rgba(246, 242, 234, 0.62);
            }

            .primary-mobile-wallet {
                margin-top: 0.9rem;
                padding-top: 0.9rem;
                border-top: 1px solid rgba(255, 255, 255, 0.08);
                font-size: 0.82rem;
                color: rgba(246, 242, 234, 0.72);
            }

            .primary-mobile-wallet strong {
                color: #caf763;
            }

            .primary-mobile-section-title {
                padding: 0.85rem 1rem 0.35rem;
                font-size: 0.68rem;
                letter-spacing: 0.18em;
                text-transform: uppercase;
                color: rgba(246, 242, 234, 0.45);
            }

            .primary-mobile-locale {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 0.9rem 1rem;
                font-size: 0.92rem;
                color: rgba(246, 242, 234, 0.76);
                transition: background-color 160ms ease, color 160ms ease;
            }

            .primary-mobile-locale:hover,
            .primary-mobile-locale.is-active {
                background: rgba(255, 255, 255, 0.05);
                color: #caf763;
            }

            .primary-nav .tiktok-text-shadow {
                font-family: inherit;
                font-size: inherit;
                font-weight: inherit;
                line-height: inherit;
                letter-spacing: inherit;
                text-shadow:
                    0 0 8px rgba(255, 68, 51, 0.55),
                    0 0 16px rgba(105, 201, 208, 0.45);
                animation: nav-tiktok-shake 2.6s ease-in-out infinite;
                will-change: transform, text-shadow;
            }

            .primary-nav .nav-shake {
                animation: nav-shake-only 2.6s ease-in-out infinite;
                will-change: transform;
            }

            @keyframes nav-tiktok-shake {
                0%,
                100% {
                    transform: translate3d(0, 0, 0) rotate(0deg);
                    text-shadow:
                        0 0 8px rgba(255, 68, 51, 0.55),
                        0 0 16px rgba(105, 201, 208, 0.45);
                }
                15% {
                    transform: translate3d(0.6px, -0.6px, 0) rotate(-1deg);
                    text-shadow:
                        0 0 10px rgba(255, 98, 80, 0.7),
                        0 0 20px rgba(105, 201, 208, 0.6);
                }
                30% {
                    transform: translate3d(-0.8px, 0.7px, 0) rotate(1.2deg);
                    text-shadow:
                        0 0 12px rgba(255, 68, 51, 0.75),
                        0 0 24px rgba(60, 240, 220, 0.65);
                }
                45% {
                    transform: translate3d(0.5px, -0.4px, 0) rotate(-0.8deg);
                    text-shadow:
                        0 0 9px rgba(255, 96, 72, 0.7),
                        0 0 18px rgba(105, 201, 208, 0.55);
                }
                60% {
                    transform: translate3d(-0.6px, 0.5px, 0) rotate(0.9deg);
                    text-shadow:
                        0 0 13px rgba(255, 68, 51, 0.78),
                        0 0 26px rgba(45, 220, 220, 0.68);
                }
                75% {
                    transform: translate3d(0.4px, -0.3px, 0) rotate(-0.6deg);
                    text-shadow:
                        0 0 10px rgba(255, 98, 80, 0.72),
                        0 0 20px rgba(105, 201, 208, 0.58);
                }
            }

            @keyframes nav-shake-only {
                0%,
                100% {
                    transform: translate3d(0, 0, 0) rotate(0deg);
                }
                15% {
                    transform: translate3d(0.6px, -0.6px, 0) rotate(-1deg);
                }
                30% {
                    transform: translate3d(-0.8px, 0.7px, 0) rotate(1.2deg);
                }
                45% {
                    transform: translate3d(0.5px, -0.4px, 0) rotate(-0.8deg);
                }
                60% {
                    transform: translate3d(-0.6px, 0.5px, 0) rotate(0.9deg);
                }
                75% {
                    transform: translate3d(0.4px, -0.3px, 0) rotate(-0.6deg);
                }
            }

            @media (prefers-reduced-motion: reduce) {
                .primary-nav .tiktok-text-shadow {
                    animation: none;
                    text-shadow:
                        0 0 8px rgba(255, 68, 51, 0.55),
                        0 0 16px rgba(105, 201, 208, 0.45);
                }

                .primary-nav .nav-shake {
                    animation: none;
                }
            }

            .app-header {
                background-color: #F7F7F7;
                border-bottom: 1px solid #e5e7eb;
                box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            }

            .site-footer {
                margin-top: 2.5rem;
                border-top: 1px solid rgba(47, 47, 44, 0.12);
                background:
                    linear-gradient(180deg, rgba(255, 250, 244, 0.35), rgba(244, 235, 223, 0.86));
            }

            .site-footer-grid {
                display: grid;
                grid-template-columns: minmax(0, 1.2fr) repeat(2, minmax(0, 0.8fr));
                gap: 1.5rem;
                padding: 2rem 0;
            }

            .site-footer-brand {
                display: grid;
                gap: 0.7rem;
                max-width: 34rem;
            }

            .site-footer-kicker {
                font-size: 0.72rem;
                letter-spacing: 0.28em;
                text-transform: uppercase;
                color: rgba(84, 21, 28, 0.7);
            }

            .site-footer-title {
                font-size: 1.45rem;
                line-height: 1.05;
                letter-spacing: -0.05em;
                color: #171412;
                font-weight: 700;
            }

            .site-footer-copy {
                line-height: 1.72;
                color: rgba(23, 20, 18, 0.68);
            }

            .site-footer-stack {
                display: grid;
                gap: 0.75rem;
            }

            .site-footer-heading {
                font-size: 0.72rem;
                letter-spacing: 0.22em;
                text-transform: uppercase;
                color: rgba(84, 21, 28, 0.62);
            }

            .site-footer-links {
                display: grid;
                gap: 0.7rem;
            }

            .site-footer-links a,
            .site-footer-meta a {
                color: #171412;
                font-weight: 600;
            }

            .site-footer-links a:hover,
            .site-footer-meta a:hover {
                color: #54151c;
            }

            .site-footer-status {
                display: inline-flex;
                width: fit-content;
                align-items: center;
                gap: 0.5rem;
                padding: 0.55rem 0.8rem;
                border-radius: 999px;
                background: rgba(202, 247, 99, 0.18);
                color: #3c4816;
                font-size: 0.8rem;
                font-weight: 600;
            }

            .site-footer-status::before {
                content: "";
                width: 0.55rem;
                height: 0.55rem;
                border-radius: 999px;
                background: #85b100;
                box-shadow: 0 0 0 6px rgba(133, 177, 0, 0.12);
            }

            .site-footer-bottom {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                justify-content: space-between;
                gap: 0.75rem;
                padding: 1rem 0 1.5rem;
                border-top: 1px solid rgba(47, 47, 44, 0.1);
                color: rgba(23, 20, 18, 0.58);
                font-size: 0.84rem;
            }

            .site-footer-meta {
                display: flex;
                flex-wrap: wrap;
                gap: 1rem;
            }

            @media (max-width: 1024px) {
                .primary-profile-copy {
                    display: none;
                }

                .site-footer-grid {
                    grid-template-columns: 1fr;
                }
            }

            @media (max-width: 768px) {
                .primary-brand-copy span {
                    display: none;
                }

                .site-footer-bottom {
                    flex-direction: column;
                    align-items: flex-start;
                }
            }
        </style>
    </head>
    <body class="{{ $bodyClass }}" data-layout="{{ $variant }}">
        <x-banner />

        <div class="{{ $wrapperClass }}">
            @livewire('navigation-menu')

            @if (isset($header))
                <header class="app-header">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main{!! $mainClassAttribute !!}>
                {{ $slot }}
            </main>
        </div>

        <footer class="site-footer">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="site-footer-grid">
                    <div class="site-footer-brand">
                        <p class="site-footer-kicker">{{ __('Free30s system') }}</p>
                        <h2 class="site-footer-title">{{ __('Launch small, measure clearly, scale when the signal is strong.') }}</h2>
                        <p class="site-footer-copy">
                            {{ __('Free30s giúp team marketing gom thử nghiệm, vận hành đơn và kiểm soát ngân sách vào một nhịp làm việc gọn. Bắt đầu từ Fast Sampling, đi tiếp sang Orders và giữ Wallet luôn trong tầm nhìn.') }}
                        </p>
                        <span class="site-footer-status">{{ __('Operational surface online') }}</span>
                    </div>

                    <div class="site-footer-stack">
                        <h3 class="site-footer-heading">{{ __('Main routes') }}</h3>
                        <div class="site-footer-links">
                            @foreach ($footerPrimaryLinks as $link)
                                <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                            @endforeach
                        </div>
                    </div>

                    <div class="site-footer-stack">
                        <h3 class="site-footer-heading">{{ __('Quick actions') }}</h3>
                        <div class="site-footer-links">
                            @foreach ($footerUtilityLinks as $link)
                                <a href="{{ $link['href'] }}">{{ $link['label'] }}</a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="site-footer-bottom">
                    <span>&copy; {{ $currentYear }} Free30s. {{ __('layout.footer.copyright') }}</span>
                    <div class="site-footer-meta">
                        <a href="{{ route('home') }}">free30s.com</a>
                        <span>{{ __('Built for campaign operators and marketing teams.') }}</span>
                    </div>
                </div>
            </div>
        </footer>

        @stack('modals')

        @include('components.language-switcher-scripts')

        @livewireScripts
        <script>
            (function () {
                if (typeof window === 'undefined') {
                    return;
                }

                const pad = (value) => String(value).padStart(2, '0');
                const userTimezone = Intl.DateTimeFormat().resolvedOptions().timeZone;

                const formatDate = (date) => `${pad(date.getDate())}/${pad(date.getMonth() + 1)}/${date.getFullYear()} ${pad(date.getHours())}:${pad(date.getMinutes())}`;

                const applyLocalizedDatetimes = () => {
                    document.querySelectorAll('[data-localized-datetime]').forEach((element) => {
                        const isoString = element.getAttribute('datetime') || element.getAttribute('data-localized-datetime');

                        if (! isoString) {
                            return;
                        }

                        const date = new Date(isoString);

                        if (Number.isNaN(date.getTime())) {
                            return;
                        }

                        const formatted = formatDate(date);

                        element.textContent = formatted;

                        if (! element.hasAttribute('title')) {
                            element.setAttribute('title', `${formatted} (${userTimezone})`);
                        }
                    });
                };

                const applyOrdersSurfaceLayout = () => {
                    const mainElement = document.querySelector('main');
                    const hasOrdersSurface = document.querySelector('.orders-surface');

                    if (!mainElement || !hasOrdersSurface) {
                        return;
                    }

                    mainElement.setAttribute('data-orders-surface', 'true');
                };

                const initializeLayout = () => {
                    applyLocalizedDatetimes();
                    applyOrdersSurfaceLayout();
                };

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', initializeLayout);
                } else {
                    initializeLayout();
                }
            })();
        </script>

        @stack('scripts')
    </body>
</html>

@php
    $localizer = app('laravellocalization');
    $walletBalance = Auth::check()
        ? number_format((float) (Auth::user()->wallet?->balanceFloat ?? 0), 0)
        : null;

    $primaryLinks = auth()->check()
        ? [
            ['label' => __('Home'), 'href' => route('home'), 'active' => request()->routeIs('home')],
            ['label' => __('Dashboard'), 'href' => route('dashboard'), 'active' => request()->routeIs('dashboard')],
            ['label' => __('Order'), 'href' => route('orders.index'), 'active' => request()->routeIs('orders.index')],
            ['label' => __('Workspace'), 'href' => route('workspace'), 'active' => request()->routeIs('workspace')],
            ['label' => __('Fast Sampling'), 'href' => route('orders.fast-sampling'), 'active' => request()->routeIs('orders.fast-sampling'), 'featured' => true],
        ]
        : [
            ['label' => __('Home'), 'href' => route('home'), 'active' => request()->routeIs('home')],
            ['label' => __('Fast Sampling'), 'href' => route('orders.fast-sampling'), 'active' => request()->routeIs('orders.fast-sampling'), 'featured' => true],
        ];

    $userQuickLinks = auth()->check()
        ? [
            ['label' => __('Wallet'), 'href' => route('wallet.dashboard'), 'active' => request()->routeIs('wallet.*')],
            ['label' => __('Deposit'), 'href' => route('wallet.deposit'), 'active' => request()->routeIs('wallet.deposit*')],
            ['label' => __('Profile'), 'href' => route('profile.show'), 'active' => request()->routeIs('profile.show')],
        ]
        : [];

    $adminQuickLinks = auth()->check() && Auth::user()->is_admin
        ? [
            ['label' => __('Users'), 'href' => route('admin.users.index'), 'active' => request()->routeIs('admin.users.*')],
            ['label' => __('Transactions'), 'href' => route('admin.transactions.index'), 'active' => request()->routeIs('admin.transactions.*')],
            ['label' => __('Admin Orders'), 'href' => route('admin.orders.index'), 'active' => request()->routeIs('admin.orders.*')],
            ['label' => __('Booster Services'), 'href' => route('admin.booster-services.index'), 'active' => request()->routeIs('admin.booster-services.*')],
        ]
        : [];
@endphp

<nav x-data="{ open: false, adminOpen: false }" x-on:keydown.escape.window="adminOpen = false" class="primary-nav">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="primary-nav-bar">
            <div class="primary-nav-left">
                <a href="{{ auth()->check() ? route('dashboard') : route('home') }}" class="primary-brand">
                    <span class="primary-brand-mark">
                        <x-application-mark class="block h-10 w-auto" />
                    </span>
                    <span class="primary-brand-copy">
                        <strong>Free30s</strong>
                        <span>{{ __('Social proof operations') }}</span>
                    </span>
                </a>

                <div class="primary-route-rail hidden lg:flex">
                    @foreach ($primaryLinks as $link)
                        <x-nav-link
                            href="{{ $link['href'] }}"
                            :active="$link['active']"
                            class="{{ !empty($link['featured']) ? 'primary-nav-link-featured nav-shake' : '' }}"
                        >
                            {{ $link['label'] }}
                        </x-nav-link>
                    @endforeach
                </div>

                @if ($adminQuickLinks)
                    <div class="primary-admin-menu hidden md:block" @click.outside="adminOpen = false">
                        <button type="button" class="primary-admin-trigger" @click="adminOpen = !adminOpen" :aria-expanded="adminOpen.toString()">
                            <span>{{ __('Admin') }}</span>
                            <svg class="size-4 transition-transform duration-150" :class="{ 'rotate-180': adminOpen }" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div x-cloak x-show="adminOpen" x-transition.origin.top.left class="primary-admin-panel">
                            @foreach ($adminQuickLinks as $link)
                                <a href="{{ $link['href'] }}" class="primary-admin-link {{ $link['active'] ? 'is-active' : '' }}" @click="adminOpen = false">
                                    {{ $link['label'] }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="primary-nav-right">
                @auth
                    <a href="{{ route('wallet.dashboard') }}" class="primary-balance-pill hidden md:inline-flex">
                        <span>{{ __('Wallet') }}</span>
                        <strong>{{ $walletBalance }} {{ __('currency.xu') }}</strong>
                    </a>

                    @if (Laravel\Jetstream\Jetstream::hasTeamFeatures() && Auth::user()->allTeams()->count() > 0)
                        <div class="hidden lg:block">
                            <x-dropdown align="right" width="60" content-classes="py-2 bg-[#141816] text-white border border-white/10 rounded-2xl shadow-2xl">
                                <x-slot name="trigger">
                                    <button type="button" class="primary-utility-button">
                                        <span>{{ Auth::user()->currentTeam->name ?? 'No Team' }}</span>
                                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                        </svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <div class="w-60">
                                        <div class="primary-dropdown-section">{{ __('Manage Team') }}</div>
                                        <x-dropdown-link href="{{ route('teams.show', Auth::user()->currentTeam?->id) }}">
                                            {{ __('Team Settings') }}
                                        </x-dropdown-link>

                                        @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                                            <x-dropdown-link href="{{ route('teams.create') }}">
                                                {{ __('Create New Team') }}
                                            </x-dropdown-link>
                                        @endcan

                                        @if (Auth::user()->allTeams()->count() > 1)
                                            <div class="primary-dropdown-section">{{ __('Switch Teams') }}</div>
                                            @foreach (Auth::user()->allTeams() as $team)
                                                <x-switchable-team :team="$team" />
                                            @endforeach
                                        @endif
                                    </div>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endif

                    @if (Auth::user()->is_admin)
                        <div class="hidden lg:block">
                            <x-dropdown align="right" width="56" content-classes="py-2 bg-[#141816] text-white border border-white/10 rounded-2xl shadow-2xl">
                                <x-slot name="trigger">
                                    <button type="button" class="primary-utility-button">
                                        <span>{{ __('Admin') }}</span>
                                        <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                        </svg>
                                    </button>
                                </x-slot>
                                <x-slot name="content">
                                    <x-dropdown-link href="{{ route('admin.users.index') }}">{{ __('User') }}</x-dropdown-link>
                                    <x-dropdown-link href="{{ route('admin.transactions.index') }}">{{ __('Transactions') }}</x-dropdown-link>
                                    <x-dropdown-link href="{{ route('admin.orders.index') }}">{{ __('Orders') }}</x-dropdown-link>
                                    <x-dropdown-link href="{{ route('admin.booster-services.index') }}" :active="request()->routeIs('admin.booster-services.*')">{{ __('Booster Services') }}</x-dropdown-link>
                                    <x-dropdown-link href="{{ route('admin.service-categories.index') }}" :active="request()->routeIs('admin.service-categories.*')">{{ __('Service Categories') }}</x-dropdown-link>
                                    <x-dropdown-link href="{{ route('admin.platforms.index') }}" :active="request()->routeIs('admin.platforms.*')">{{ __('Platforms') }}</x-dropdown-link>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endif

                    <div class="hidden sm:block">
                        <x-dropdown align="right" width="64" content-classes="py-2 bg-[#141816] text-white border border-white/10 rounded-2xl shadow-2xl">
                            <x-slot name="trigger">
                                <button type="button" class="primary-profile-trigger">
                                    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                        <img class="size-9 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                    @else
                                        <span class="primary-profile-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                                    @endif

                                    <span class="primary-profile-copy">
                                        <strong>{{ Auth::user()->name }}</strong>
                                        <span>{{ Auth::user()->email }}</span>
                                    </span>

                                    <svg class="size-4 text-white/70" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <x-dropdown-link href="{{ route('profile.show') }}">{{ __('Profile') }}</x-dropdown-link>
                                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                    <x-dropdown-link href="{{ route('api-tokens.index') }}">{{ __('API Tokens') }}</x-dropdown-link>
                                @endif
                                <x-dropdown-link href="{{ route('wallet.dashboard') }}">{{ __('Wallet') }}</x-dropdown-link>
                                <x-dropdown-link href="{{ route('wallet.dashboard') }}#deposit">{{ __('Deposit') }}</x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}" x-data>
                                    @csrf
                                    <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="primary-login-link hidden sm:inline-flex">
                        {{ __('Log in') }}
                    </a>
                @endauth

                @if (count($localizer->getSupportedLocales()) > 1)
                    <div class="hidden sm:block relative">
                        <button
                            type="button"
                            class="primary-locale-button"
                            aria-label="{{ __('Change language') }}"
                            aria-haspopup="true"
                            aria-expanded="false"
                            aria-controls="language-menu-desktop"
                            data-language-toggle
                        >
                            <span>{{ strtoupper($localizer->getCurrentLocale()) }}</span>
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div id="language-menu-desktop" class="hidden absolute right-0 mt-3 w-48 z-50 rounded-2xl border border-white/10 bg-[#141816] p-2 shadow-2xl" role="menu">
                            <ul class="space-y-1 text-sm text-white">
                                @foreach ($localizer->getSupportedLocales() as $localeCode => $properties)
                                    <li>
                                        <x-dropdown-link
                                            href="{{ $localizer->getLocalizedURL($localeCode, null, [], true) }}"
                                            data-language-option
                                            class="{{ $localeCode === $localizer->getCurrentLocale() ? 'text-[#caf763] opacity-100 bg-white/5' : '' }}"
                                        >
                                            <span class="flex items-center justify-between">
                                                <span class="whitespace-nowrap">{{ strtoupper($localeCode) }}</span>
                                                @if ($localeCode === $localizer->getCurrentLocale())
                                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                                    </svg>
                                                @endif
                                            </span>
                                        </x-dropdown-link>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <div class="flex items-center sm:hidden">
                    <button @click="open = ! open" class="primary-hamburger" :aria-expanded="open.toString()">
                        <svg class="size-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                            <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        @if ($userQuickLinks)
            <div class="primary-subnav hidden md:flex">
                <div class="primary-subnav-group">
                    <span class="primary-subnav-label">{{ __('User') }}</span>
                    <div class="primary-subnav-links">
                        @foreach ($userQuickLinks as $link)
                            <a href="{{ $link['href'] }}" class="primary-subnav-link {{ $link['active'] ? 'is-active' : '' }}">
                                {{ $link['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
            <div class="primary-mobile-panel">
                <div class="primary-mobile-links">
                    @foreach ($primaryLinks as $link)
                        <x-responsive-nav-link
                            href="{{ $link['href'] }}"
                            :active="$link['active']"
                            class="{{ !empty($link['featured']) ? 'primary-mobile-featured' : '' }}"
                        >
                            {{ $link['label'] }}
                        </x-responsive-nav-link>
                    @endforeach
                </div>

                @auth
                    <div class="primary-mobile-account">
                        <div class="primary-mobile-account-head">
                            @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                <img class="size-11 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                            @else
                                <span class="primary-profile-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            @endif
                            <div>
                                <div class="primary-mobile-name">{{ Auth::user()->name }}</div>
                                <div class="primary-mobile-email">{{ Auth::user()->email }}</div>
                            </div>
                        </div>
                        <div class="primary-mobile-wallet">{{ __('Wallet') }}: <strong>{{ $walletBalance }} {{ __('currency.xu') }}</strong></div>
                    </div>

                    <div class="primary-mobile-links">
                        <x-responsive-nav-link href="{{ route('wallet.dashboard') }}" :active="request()->routeIs('wallet.dashboard')">
                            {{ __('Wallet') }}
                        </x-responsive-nav-link>
                        <x-responsive-nav-link href="{{ route('profile.show') }}" :active="request()->routeIs('profile.show')">
                            {{ __('Profile') }}
                        </x-responsive-nav-link>
                        @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                            <x-responsive-nav-link href="{{ route('api-tokens.index') }}" :active="request()->routeIs('api-tokens.index')">
                                {{ __('API Tokens') }}
                            </x-responsive-nav-link>
                        @endif

                        @if (Auth::user()->is_admin)
                            <div class="primary-mobile-section-title">{{ __('Admin') }}</div>
                            <x-responsive-nav-link href="{{ route('admin.users.index') }}" :active="request()->routeIs('admin.users.*')">
                                {{ __('User') }}
                            </x-responsive-nav-link>
                            <x-responsive-nav-link href="{{ route('admin.transactions.index') }}" :active="request()->routeIs('admin.transactions.*')">
                                {{ __('Transactions') }}
                            </x-responsive-nav-link>
                            <x-responsive-nav-link href="{{ route('admin.orders.index') }}" :active="request()->routeIs('admin.orders.*')">
                                {{ __('Orders') }}
                            </x-responsive-nav-link>
                        @endif

                        @if (Laravel\Jetstream\Jetstream::hasTeamFeatures() && Auth::user()->allTeams()->count() > 0)
                            <div class="primary-mobile-section-title">{{ __('Manage Team') }}</div>
                            <x-responsive-nav-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}" :active="request()->routeIs('teams.show')">
                                {{ __('Team Settings') }}
                            </x-responsive-nav-link>

                            @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                                <x-responsive-nav-link href="{{ route('teams.create') }}" :active="request()->routeIs('teams.create')">
                                    {{ __('Create New Team') }}
                                </x-responsive-nav-link>
                            @endcan

                            @if (Auth::user()->allTeams()->count() > 1)
                                <div class="primary-mobile-section-title">{{ __('Switch Teams') }}</div>
                                @foreach (Auth::user()->allTeams() as $team)
                                    <x-switchable-team :team="$team" component="responsive-nav-link" />
                                @endforeach
                            @endif
                        @endif

                        <form method="POST" action="{{ route('logout') }}" x-data>
                            @csrf
                            <x-responsive-nav-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                                {{ __('Log Out') }}
                            </x-responsive-nav-link>
                        </form>
                    </div>
                @else
                    <div class="primary-mobile-links">
                        <x-responsive-nav-link href="{{ route('login') }}" :active="request()->routeIs('login')">
                            {{ __('Log in') }}
                        </x-responsive-nav-link>
                    </div>
                @endauth

                @if (count($localizer->getSupportedLocales()) > 1)
                    <div class="primary-mobile-links">
                        <div class="primary-mobile-section-title">{{ __('Language') }}</div>
                        @foreach ($localizer->getSupportedLocales() as $localeCode => $properties)
                            <a
                                href="{{ $localizer->getLocalizedURL($localeCode, null, [], true) }}"
                                class="primary-mobile-locale {{ $localeCode === $localizer->getCurrentLocale() ? 'is-active' : '' }}"
                            >
                                <span>{{ strtoupper($localeCode) }}</span>
                                @if ($localeCode === $localizer->getCurrentLocale())
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                    </svg>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</nav>

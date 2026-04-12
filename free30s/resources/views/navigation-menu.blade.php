<nav x-data="{ open: false }" class="primary-nav">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ auth()->check() ? route('dashboard') : route('home') }}">
                        <x-application-mark class="block h-9 w-auto" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex uppercase">
                    <x-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">
                        {{ __('Home') }}
                    </x-nav-link>

                    @auth
                        <x-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>

                        <x-nav-link href="{{ route('orders.index') }}" :active="request()->routeIs('orders.index')">
                            {{ __('Order') }}
                        </x-nav-link>

                        <x-nav-link href="{{ route('orders.fast-sampling') }}" :active="request()->routeIs('orders.fast-sampling')" class="nav-shake">
                            {{ __('Fast Sampling') }}
                        </x-nav-link>
                    @endauth

                    @guest
                        <x-nav-link href="{{ route('orders.fast-sampling') }}" :active="request()->routeIs('orders.fast-sampling')" class="nav-shake">
                            {{ __('Fast Sampling') }}
                        </x-nav-link>
                    @endguest
                </div>
            </div>

            @php
                $localizer = app('laravellocalization');
                $walletBalance = Auth::check()
                    ? number_format((float) (Auth::user()->wallet?->balanceFloat ?? 0), 0)
                    : null;
            @endphp

            @auth
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <!-- Teams Dropdown -->
                    @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                        @if (Auth::user()->allTeams()->count() > 0)
                            <div class="ms-3 relative">
                                <x-dropdown align="right" width="60">
                                    <x-slot name="trigger">
                                        <span class="inline-flex rounded-md">
                                            <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                                {{ Auth::user()->currentTeam->name ?? 'No Team' }}

                                                <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15L12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" />
                                                </svg>
                                            </button>
                                        </span>
                                    </x-slot>
                                    <x-slot name="content">
                                        <div class="w-60">
                                            <!-- Team Management -->
                                            <div class="block px-4 py-2 text-xs text-gray-400">
                                                {{ __('Manage Team') }}
                                            </div>

                                            <!-- Team Settings -->
                                            <x-dropdown-link href="{{ route('teams.show', Auth::user()->currentTeam?->id) }}">
                                                {{ __('Team Settings') }}
                                            </x-dropdown-link>

                                            @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                                                <x-dropdown-link href="{{ route('teams.create') }}">
                                                    {{ __('Create New Team') }}
                                                </x-dropdown-link>
                                            @endcan

                                            <!-- Team Switcher -->
                                            @if (Auth::user()->allTeams()->count() > 1)
                                                <div class="border-t border-gray-200"></div>

                                                <div class="block px-4 py-2 text-xs text-gray-400">
                                                    {{ __('Switch Teams') }}
                                                </div>

                                                @foreach (Auth::user()->allTeams() as $team)
                                                    <x-switchable-team :team="$team" />
                                                @endforeach
                                            @endif
                                        </div>
                                    </x-slot>
                                </x-dropdown>
                            </div>
                        @endif
                    @endif

                    <!-- Admin Dropdown -->
                    @if (Auth::user()->is_admin)
                        <div class="ms-3 relative">
                            <x-dropdown align="right" width="48">
                                <x-slot name="trigger">
                                    <span class="inline-flex rounded-md">
                                        <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                            {{ __('Admin') }}

                                            <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                            </svg>
                                        </button>
                                    </span>
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link href="{{ route('admin.users.index') }}">
                                        {{ __('User') }}
                                    </x-dropdown-link>
                                    <x-dropdown-link href="{{ route('admin.transactions.index') }}">
                                        {{ __('Transactions') }}
                                    </x-dropdown-link>
                                    <x-dropdown-link href="{{ route('admin.orders.index') }}">
                                        {{ __('Orders') }}
                                    </x-dropdown-link>
                                    <x-dropdown-link href="{{ route('admin.booster-services.index') }}" :active="request()->routeIs('admin.booster-services.*')">
                                        {{ __('Booster Services') }}
                                    </x-dropdown-link>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    @endif

                    <!-- Settings Dropdown -->
                    <div class="ms-3 relative">
                        <x-dropdown align="right" width="48">
                            <x-slot name="trigger">
                                @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                                    <button class="flex text-sm border-2 border-transparent rounded-full focus:outline-none focus:border-gray-300 transition">
                                        <img class="size-8 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                                    </button>
                                @else
                                    <span class="inline-flex rounded-md">
                                        <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150">
                                            {{ Auth::user()->name }} - {{ $walletBalance }} Xu

                                            <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                            </svg>
                                        </button>
                                    </span>
                                @endif
                            </x-slot>

                            <x-slot name="content">
                                <!-- Account Management -->
                                <x-dropdown-link href="{{ route('profile.show') }}">
                                    {{ __('Profile') }}
                                </x-dropdown-link>

                                @if (Laravel\Jetstream\Jetstream::hasApiFeatures())
                                    <x-dropdown-link href="{{ route('api-tokens.index') }}">
                                        {{ __('API Tokens') }}
                                    </x-dropdown-link>
                                @endif

                                <div class="border-t border-gray-200"></div>

                                <x-dropdown-link href="{{ route('wallet.dashboard') }}">
                                    {{ __('Wallet') }}
                                </x-dropdown-link>
                                <div class="border-t border-gray-200"></div>
                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}" x-data>
                                    @csrf

                                    <x-dropdown-link href="{{ route('logout') }}" @click.prevent="$root.submit();">
                                        {{ __('Log Out') }}
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>

                    @if (count($localizer->getSupportedLocales()) > 1)
                        <div class="ms-4 relative">
                            <button
                                type="button"
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150"
                                aria-label="{{ __('Change language') }}"
                                aria-haspopup="true"
                                aria-expanded="false"
                                aria-controls="language-menu-desktop"
                                data-language-toggle
                            >
                                <span style="width:20px;">{{ strtoupper($localizer->getCurrentLocale()) }}</span>
                                <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>

                            <div
                                id="language-menu-desktop"
                                class="hidden absolute right-0 mt-2 w-52 rounded-md shadow-lg bg-white dark:bg-[#1f1f1f] ring-1 ring-black/10 dark:ring-white/10 z-50"
                                role="menu"
                            >
                                <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">
                                    @foreach ($localizer->getSupportedLocales() as $localeCode => $properties)
                                        <li>
                                            <x-dropdown-link
                                                href="{{ $localizer->getLocalizedURL($localeCode, null, [], true) }}"
                                                data-language-option
                                                class="{{ $localeCode === $localizer->getCurrentLocale() ? 'text-[#FF4433] font-semibold' : '' }}"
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
                </div>
            @else
                <div class="hidden sm:flex sm:items-center sm:ms-6">
                    <a href="{{ route('login') }}" class="text-sm text-gray-700 dark:text-gray-500 underline">{{ __('Log in') }}</a>
                    @if (count($localizer->getSupportedLocales()) > 1)
                        <div class="ms-4 relative">
                            <button
                                type="button"
                                class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none focus:bg-gray-50 active:bg-gray-50 transition ease-in-out duration-150"
                                aria-label="{{ __('Change language') }}"
                                aria-haspopup="true"
                                aria-expanded="false"
                                aria-controls="language-menu-desktop"
                                data-language-toggle
                            >
                                <span style="width:20px;">{{ strtoupper($localizer->getCurrentLocale()) }}</span>
                                <svg class="ms-2 -me-0.5 size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                </svg>
                            </button>

                            <div
                                id="language-menu-desktop"
                                class="hidden absolute right-0 mt-2 w-52 rounded-md shadow-lg bg-white dark:bg-[#1f1f1f] ring-1 ring-black/10 dark:ring-white/10 z-50"
                                role="menu"
                            >
                                <ul class="py-1 text-sm text-gray-700 dark:text-gray-200">
                                    @foreach ($localizer->getSupportedLocales() as $localeCode => $properties)
                                        <li>
                                            <x-dropdown-link
                                                href="{{ $localizer->getLocalizedURL($localeCode, null, [], true) }}"
                                                data-language-option
                                                class="{{ $localeCode === $localizer->getCurrentLocale() ? 'text-[#FF4433] font-semibold' : '' }}"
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
                </div>
            @endauth

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="size-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link href="{{ route('home') }}" :active="request()->routeIs('home')">
                {{ __('Home') }}
            </x-responsive-nav-link>

            @auth
                <x-responsive-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link href="{{ route('orders.index') }}" :active="request()->routeIs('orders.index')">
                    {{ __('Order') }}
                </x-responsive-nav-link>

                <x-responsive-nav-link href="{{ route('orders.fast-sampling') }}" :active="request()->routeIs('orders.fast-sampling')" class="nav-shake">
                    {{ __('Fast Sampling') }}
                </x-responsive-nav-link>
                @endauth

                @guest
                <x-responsive-nav-link href="{{ route('orders.fast-sampling') }}" :active="request()->routeIs('orders.fast-sampling')" class="nav-shake">
                    {{ __('Fast Sampling') }}
                </x-responsive-nav-link>
            @endguest
        </div>

        <!-- Responsive Settings Options -->
        @auth
            <div class="pt-4 pb-1 border-t border-gray-200">
                @if (count($localizer->getSupportedLocales()) > 1)
                    <div class="px-4 pb-4">
                        <div class="block px-4 py-2 text-xs text-gray-400">{{ __('Language') }}</div>
                        <div class="space-y-1">
                            @foreach ($localizer->getSupportedLocales() as $localeCode => $properties)
                                <a href="{{ $localizer->getLocalizedURL($localeCode, null, [], true) }}" class="flex items-center justify-between px-4 py-2 text-sm text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-md">
                                    <span>{{ strtoupper($localeCode) }}</span>
                                    @if ($localeCode === $localizer->getCurrentLocale())
                                        <svg class="size-4 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="flex items-center px-4">
                    @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                        <div class="shrink-0 me-3">
                            <img class="size-10 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                        </div>
                    @endif

                    <div>
                        <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }} - {{ $walletBalance }} Xu</div>
                        <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <div class="mt-3 space-y-1">
                    <!-- Account Management -->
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

                    <!-- Authentication -->
                    <form method="POST" action="{{ route('logout') }}" x-data>
                        @csrf

                        <x-responsive-nav-link href="{{ route('logout') }}"
                                       @click.prevent="$root.submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>

                    <!-- Team Management -->
                    @if (Laravel\Jetstream\Jetstream::hasTeamFeatures())
                        @if (Auth::user()->allTeams()->count() > 0)
                        <div class="border-t border-gray-200"></div>

                        <div class="block px-4 py-2 text-xs text-gray-400">
                            {{ __('Manage Team') }}
                        </div>

                        <!-- Team Settings -->
                        <x-responsive-nav-link href="{{ route('teams.show', Auth::user()->currentTeam->id) }}" :active="request()->routeIs('teams.show')">
                            {{ __('Team Settings') }}
                        </x-responsive-nav-link>

                        @can('create', Laravel\Jetstream\Jetstream::newTeamModel())
                            <x-responsive-nav-link href="{{ route('teams.create') }}" :active="request()->routeIs('teams.create')">
                                {{ __('Create New Team') }}
                            </x-responsive-nav-link>
                        @endcan

                        <!-- Team Switcher -->
                        @if (Auth::user()->allTeams()->count() > 1)
                            <div class="border-t border-gray-200"></div>

                            <div class="block px-4 py-2 text-xs text-gray-400">
                                {{ __('Switch Teams') }}
                            </div>

                            @foreach (Auth::user()->allTeams() as $team)
                                <x-switchable-team :team="$team" component="responsive-nav-link" />
                            @endforeach
                        @endif
                        @endif
                    @endif
                </div>
            </div>
        @else
            <div class="pt-4 pb-1 border-t border-gray-200">
                @if (count($localizer->getSupportedLocales()) > 1)
                    <div class="px-4 pb-4">
                        <div class="block px-4 py-2 text-xs text-gray-400">{{ __('Language') }}</div>
                        <div class="space-y-1">
                            @foreach ($localizer->getSupportedLocales() as $localeCode => $properties)
                                <a href="{{ $localizer->getLocalizedURL($localeCode, null, [], true) }}" class="flex items-center justify-between px-4 py-2 text-sm text-gray-700 hover:text-gray-900 hover:bg-gray-100 rounded-md">
                                    <span>{{ strtoupper($localeCode) }}</span>
                                    @if ($localeCode === $localizer->getCurrentLocale())
                                        <svg class="size-4 text-primary-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                <x-responsive-nav-link href="{{ route('login') }}" :active="request()->routeIs('login')">
                    {{ __('Log in') }}
                </x-responsive-nav-link>
            </div>
        @endauth
    </div>
</nav>

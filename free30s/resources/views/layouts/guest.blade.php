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

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles

        <style>
            body.guest-dark {
                background-color: #0a0a0a;
                color: #EDEDEC;
            }

            body.guest-dark .auth-card {
                background-color: #161615;
                color: #EDEDEC;
                border: 1px solid #3E3E3A;
                box-shadow: none;
                border-radius: 0;
            }

            body.guest-dark .auth-input {
                background-color: #111110;
                border-color: #3E3E3A;
                color: #EDEDEC;
            }

            body.guest-dark .auth-input:focus {
                border-color: #FF4433;
                box-shadow: 0 0 0 2px rgba(255, 68, 51, 0.25);
            }

            body.guest-dark input[type='text'],
            body.guest-dark input[type='email'],
            body.guest-dark input[type='password'],
            body.guest-dark input[type='search'],
            body.guest-dark input[type='number'],
            body.guest-dark input[type='url'],
            body.guest-dark input[type='tel'],
            body.guest-dark input[type='date'],
            body.guest-dark input[type='time'],
            body.guest-dark input[type='datetime-local'],
            body.guest-dark input[type='month'],
            body.guest-dark input[type='week'],
            body.guest-dark select,
            body.guest-dark textarea {
                background-color: #111110;
                border: 1px solid #3E3E3A;
                color: #EDEDEC;
                border-radius: 0;
                box-shadow: none;
            }

            body.guest-dark input[type='text']:focus,
            body.guest-dark input[type='email']:focus,
            body.guest-dark input[type='password']:focus,
            body.guest-dark input[type='search']:focus,
            body.guest-dark input[type='number']:focus,
            body.guest-dark input[type='url']:focus,
            body.guest-dark input[type='tel']:focus,
            body.guest-dark input[type='date']:focus,
            body.guest-dark input[type='time']:focus,
            body.guest-dark input[type='datetime-local']:focus,
            body.guest-dark input[type='month']:focus,
            body.guest-dark input[type='week']:focus,
            body.guest-dark select:focus,
            body.guest-dark textarea:focus {
                border-color: #FF4433;
                box-shadow: 0 0 0 2px rgba(255, 68, 51, 0.25);
                outline: none;
            }

            body.guest-dark input::placeholder,
            body.guest-dark textarea::placeholder {
                color: #A1A09A;
            }

            body.guest-dark .auth-label {
                color: #EDEDEC;
            }

            body.guest-dark .auth-muted,
            body.guest-dark .text-gray-600 {
                color: #A1A09A !important;
            }

            body.guest-dark .auth-link {
                color: #FF4433;
            }

            body.guest-dark .auth-link:hover {
                color: #ff6f5d;
            }

            body.guest-dark .auth-checkbox {
                border-color: #3E3E3A;
                background-color: #111110;
            }

            body.guest-dark .auth-checkbox:focus {
                box-shadow: 0 0 0 2px rgba(255, 68, 51, 0.25);
                border-color: #FF4433;
            }

            body.guest-dark .auth-checkbox:checked {
                background-color: #FF4433;
                border-color: #FF4433;
            }

            body.guest-dark .focus\:ring-offset-2:focus {
                --tw-ring-offset-color: #0a0a0a;
            }

            body.app-dark tr, body.app-dark th {
                border-color: #3E3E3A !important;
            }

            body.app-dark {
                background-color: #0a0a0a;
                color: #EDEDEC;
            }

            body.app-dark .app-shell {
                background-color: #0a0a0a;
            }

            body.app-dark .app-header {
                background-color: #161615;
                border-bottom: 1px solid #1f1f1f;
                box-shadow: none;
            }

            body.app-dark .primary-nav {
                background-color: #111110;
                border-bottom: 1px solid #1f1f1f;
                color: #EDEDEC;
            }

            body.app-dark .primary-nav a,
            body.app-dark .primary-nav button,
            body.app-dark .primary-nav span {
                color: #EDEDEC;
            }

            body.app-dark .primary-nav a:hover,
            body.app-dark .primary-nav button:hover {
                color: #EDEDEC;
            }

            body.app-dark .primary-nav .auth-link,
            body.app-dark .primary-nav .auth-muted {
                color: inherit;
            }

            body.app-dark .bg-white {
                background-color: #161615 !important;
                border-color: #3E3E3A !important;
            }

            body.app-dark .bg-gray-50,
            body.app-dark .bg-gray-100 {
                background-color: #121211 !important;
            }

            body.app-dark .text-gray-500,
            body.app-dark .text-gray-600,
            body.app-dark .text-gray-700,
            body.app-dark .text-gray-900 {
                color: #EDEDEC !important;
            }

            body.app-dark main {
                color: #EDEDEC;
            }

            body.app-dark .border-gray-100,
            body.app-dark .border-gray-200,
            body.app-dark .border-gray-300 {
                border-color: #2f2f2c !important;
            }

            body.app-dark .ring-black { 
                --tw-ring-color: rgba(0, 0, 0, 0.4);
            }

            body.app-dark .shadow,
            body.app-dark .shadow-md,
            body.app-dark .shadow-lg,
            body.app-dark .shadow-xl,
            body.app-dark .shadow-sm {
                box-shadow: none !important;
            }

            body.app-dark .rounded-md,
            body.app-dark .rounded-lg,
            body.app-dark .rounded-xl {
                border-radius: 0 !important;
            }

            body.app-dark input[type='text'],
            body.app-dark input[type='email'],
            body.app-dark input[type='password'],
            body.app-dark input[type='search'],
            body.app-dark input[type='number'],
            body.app-dark input[type='url'],
            body.app-dark input[type='tel'],
            body.app-dark input[type='date'],
            body.app-dark input[type='time'],
            body.app-dark input[type='datetime-local'],
            body.app-dark input[type='month'],
            body.app-dark input[type='week'],
            body.app-dark select,
            body.app-dark textarea {
                background-color: #111110;
                border: 1px solid #3E3E3A;
                color: #EDEDEC;
                border-radius: 0;
                box-shadow: none;
            }

            body.app-dark input[type='text']:disabled,
            body.app-dark input[type='email']:disabled,
            body.app-dark input[type='password']:disabled,
            body.app-dark input[type='search']:disabled,
            body.app-dark input[type='number']:disabled,
            body.app-dark input[type='url']:disabled,
            body.app-dark input[type='tel']:disabled,
            body.app-dark input[type='date']:disabled,
            body.app-dark input[type='time']:disabled,
            body.app-dark input[type='datetime-local']:disabled,
            body.app-dark input[type='month']:disabled,
            body.app-dark input[type='week']:disabled,
            body.app-dark select:disabled,
            body.app-dark textarea:disabled {
                background-color: #161615;
                color: #A1A09A;
                cursor: not-allowed;
            }

            body.app-dark input[type='text']:focus,
            body.app-dark input[type='email']:focus,
            body.app-dark input[type='password']:focus,
            body.app-dark input[type='search']:focus,
            body.app-dark input[type='number']:focus,
            body.app-dark input[type='url']:focus,
            body.app-dark input[type='tel']:focus,
            body.app-dark input[type='date']:focus,
            body.app-dark input[type='time']:focus,
            body.app-dark input[type='datetime-local']:focus,
            body.app-dark input[type='month']:focus,
            body.app-dark input[type='week']:focus,
            body.app-dark select:focus,
            body.app-dark textarea:focus {
                border-color: #FF4433;
                outline: none;
                box-shadow: 0 0 0 2px rgba(255, 68, 51, 0.25);
            }

            body.app-dark input::placeholder,
            body.app-dark textarea::placeholder {
                color: #A1A09A;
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
        </style>
    </head>
    <body class="guest-dark app-dark font-sans antialiased">
        <x-banner />

        <div class="min-h-screen flex flex-col app-shell">
            @livewire('navigation-menu')

            @if (isset($header))
                <header class="app-header">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main class="flex-1 flex items-center justify-center px-4 py-10">
                {{ $slot }}
            </main>

            <footer class="py-6 text-center text-sm text-[#A1A09A] border-t border-[#2f2f2c] bg-[#0a0a0a]">
                Copyright <span class="text-[#FF4433]">free30s.com</span>
            </footer>
        </div>

        @include('components.language-switcher-scripts')

        @livewireScripts
    </body>
</html>

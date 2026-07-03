<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        @yield('title', config('celebrity.display_name', 'Celebrity Platform'))
    </title>

    {{-- SEO / Identity --}}
    <meta name="description" content="{{ config('celebrity.meta_description', 'Official verified platform.') }}">
    <meta name="theme-color" content="#ffffff">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
    $theme = config('theme');
@endphp

<body class="font-sans antialiased {{ $theme['backgrounds']['page'] }} {{ $theme['text']['body_primary'] }}">

<div class="min-h-screen flex flex-col relative">

    <!-- =====================================================
        PUBLIC HEADER (ENTERPRISE NAV)
    ====================================================== -->
    <header
        x-data="{ open: false }"
        @click.outside="open = false"
        class="sticky top-0 z-50 bg-white/90 backdrop-blur border-b {{ $theme['colors']['border'] }}"
    >
        <div class="{{ $theme['layout']['container'] }}">
            <div class="flex items-center justify-between h-16">

                <!-- Brand -->
                <a href="{{ url('/') }}"
                   class="flex items-center gap-2 font-semibold tracking-wide {{ $theme['text']['heading_secondary'] }}">
                    <span class="text-lg md:text-xl">
                        {{ config('celebrity.display_name', 'Celebrity Platform') }}
                    </span>
                </a>

                <!-- =========================
                    DESKTOP NAV
                ========================== -->
                <nav class="hidden lg:flex items-center gap-8 text-sm font-medium">

                    <a href="{{ url('/') }}"
                       class="{{ $theme['text']['body_secondary'] }} hover:{{ $theme['text']['heading_secondary'] }}">
                        Home
                    </a>

                    <a href="{{ route('support.index') }}"
                       class="{{ $theme['text']['accent'] }} font-semibold">
                        Support The Mission
                    </a>

                    <a href="{{ route('support.feed') }}"
                       class="{{ $theme['text']['body_secondary'] }} hover:{{ $theme['text']['heading_secondary'] }}">
                        My Community Support
                    </a>
                </nav>

                <!-- =========================
                    DESKTOP ACTIONS
                ========================== -->
                <div class="hidden lg:flex items-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="{{ $theme['buttons']['secondary'] }}">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="{{ $theme['text']['body_secondary'] }} hover:{{ $theme['text']['heading_secondary'] }}">
                            Login
                        </a>

                        <a href="{{ route('register') }}"
                           class="{{ $theme['buttons']['secondary'] }}">
                            Get Started
                        </a>

                        <a href="{{ route('support.index') }}"
                           class="{{ $theme['buttons']['primary'] }}">
                            Support Now
                        </a>
                    @endauth
                </div>

                <!-- Mobile Toggle -->
                <button
                    @click="open = !open"
                    class="lg:hidden inline-flex items-center justify-center rounded-lg p-2 {{ $theme['text']['body_secondary'] }} hover:bg-slate-100"
                >
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

            </div>
        </div>

        <!-- =========================
            MOBILE MENU
        ========================== -->
        <div x-show="open" x-transition x-cloak
             class="lg:hidden bg-white border-t {{ $theme['colors']['border'] }} shadow-sm">

            <nav class="px-4 py-6 space-y-4 text-sm font-medium">

                <a href="{{ url('/') }}" class="block">Home</a>
                <a href="{{ route('support.index') }}" class="block {{ $theme['text']['accent'] }}">Support The Mission</a>
                <a href="{{ route('support.feed') }}" class="block">My Community Support</a>

                <div class="pt-4 border-t {{ $theme['colors']['border'] }} space-y-3">
                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="{{ $theme['buttons']['secondary'] }} w-full justify-center">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="block">Login</a>

                        <a href="{{ route('register') }}"
                           class="{{ $theme['buttons']['secondary'] }} w-full justify-center">
                            Get Started
                        </a>

                        <a href="{{ route('support.index') }}"
                           class="{{ $theme['buttons']['primary'] }} w-full justify-center">
                            Support Now
                        </a>
                    @endauth
                </div>

            </nav>
        </div>
    </header>

    <!-- OPTIONAL HERO -->
    <div class="relative">
        @yield('hero')
    </div>

    <!-- MAIN CONTENT -->
    <main class="flex-1 relative z-10">
        @isset($slot)
            <div class="min-h-[calc(100vh-8rem)] flex items-center justify-center px-4 py-12">
                <div class="w-full max-w-md">
                    {{ $slot }}
                </div>
            </div>
        @else
            @yield('content')
        @endisset
    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t {{ $theme['colors']['border'] }} mt-32">
        <div class="{{ $theme['layout']['container'] }} py-10 text-sm flex flex-col md:flex-row justify-between gap-4">

            <span class="{{ $theme['text']['caption'] }}">
                © {{ date('Y') }} {{ config('celebrity.display_name') }}. All rights reserved.
            </span>

            <span class="{{ $theme['text']['caption'] }}">
                Support • Donations • Gifts • Subscriptions • Merch • Transparency
            </span>
        </div>
    </footer>

</div>
</body>
</html>

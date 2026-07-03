<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>
        @yield('title', 'Supporter · '.config('celebrity.display_name', 'Celebrity Platform'))
    </title>

    <meta name="theme-color" content="#0f172a">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

@php
    $theme = config('theme');
@endphp

<body class="font-sans antialiased {{ $theme['backgrounds']['page'] }} {{ $theme['text']['body_primary'] }}">

<div
    x-data="{ sidebarOpen: false }"
    x-cloak
    class="min-h-screen flex relative"
>

    <!-- Overlay -->
    <div
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 bg-black/50 z-40 lg:hidden"
    ></div>

    <!-- =====================================================
        SIDEBAR
    ====================================================== -->
    <aside
        x-show="sidebarOpen || window.innerWidth >= 1024"
        x-transition
        @click.outside="sidebarOpen = false"
        class="
            fixed lg:static inset-y-0 left-0 z-50
            w-64 shrink-0
            bg-slate-900 text-slate-100
            flex flex-col
        "
    >
        <!-- Brand -->
        <div class="p-5 border-b border-slate-800">
            <h1 class="text-lg font-semibold tracking-wide">
                {{ config('celebrity.display_name', 'Celebrity Platform') }}
            </h1>
            <p class="text-xs text-slate-400 mt-1">
                Supporter Area
            </p>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-3 py-5 text-sm space-y-8">

            <!-- Core -->
            <div>
                <p class="px-2 mb-2 {{ $theme['text']['eyebrow'] }}">
                    Core
                </p>
                <a href="{{ route('supporter.dashboard') }}"
                   class="block px-3 py-2 rounded-lg transition
                   {{ request()->routeIs('supporter.dashboard')
                        ? 'bg-slate-800 text-white'
                        : 'hover:bg-slate-800 text-slate-300' }}">
                    Dashboard
                </a>
            </div>

            <!-- Support -->
            <div>
                <p class="px-2 mb-2 {{ $theme['text']['eyebrow'] }}">
                    Support
                </p>

                <a href="{{ route('supporter.donation.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition text-slate-300">
                    Donate
                </a>

                <a href="{{ route('supporter.gift.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition text-slate-300">
                    Gift
                </a>

                <a href="{{ route('supporter.subscription.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition text-slate-300">
                    Subscription
                </a>

                <a href="{{ route('supporter.merch.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition text-slate-300">
                    Merch
                </a>
            </div>

            <!-- Community -->
            <div>
                <p class="px-2 mb-2 {{ $theme['text']['eyebrow'] }}">
                    Community
                </p>

                <a href="{{ route('supporter.support.feed') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition text-slate-300">
                    Support Feed
                </a>
            </div>

            <!-- Ledger -->
            <div>
                <p class="px-2 mb-2 {{ $theme['text']['eyebrow'] }}">
                    Ledger
                </p>

                <a href="{{ route('supporter.support-transactions.index') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition text-slate-300">
                    Support History
                </a>
            </div>

            <!-- Account -->
            <div>
                <p class="px-2 mb-2 {{ $theme['text']['eyebrow'] }}">
                    Account
                </p>

                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition text-slate-300">
                    Profile
                </a>
            </div>

        </nav>

        <!-- Footer -->
        <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
            Logged in as
            <div class="mt-1 font-medium text-slate-200 break-all">
                {{ auth()->user()->name ?? auth()->user()->email }}
            </div>
        </div>
    </aside>

    <!-- =====================================================
        MAIN AREA
    ====================================================== -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Header -->
        <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b {{ $theme['colors']['border'] }}">
            <div class="{{ $theme['layout']['container'] }} h-16 flex items-center justify-between">

                <div class="flex items-center gap-4">
                    <button
                        @click="sidebarOpen = true"
                        class="lg:hidden text-slate-600 hover:text-slate-900"
                    >
                        ☰
                    </button>

                    <h2 class="{{ $theme['text']['heading_secondary'] }}">
                        @yield('title', 'Supporter')
                    </h2>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm font-medium text-slate-600 hover:text-red-600 transition">
                        Logout
                    </button>
                </form>

            </div>
        </header>

        <!-- Content (NO FORCED PADDING) -->
        <main class="flex-1 relative z-10">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>

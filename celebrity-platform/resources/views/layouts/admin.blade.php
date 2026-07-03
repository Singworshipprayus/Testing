<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin · '.config('celebrity.display_name', 'Celebrity Platform'))</title>

    <meta name="theme-color" content="#0f172a">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-100 text-slate-900">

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
            <p class="text-xs text-slate-400 mt-1">Administration</p>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 overflow-y-auto px-3 py-5 text-sm space-y-8">

            <!-- Core -->
            <div>
                <p class="px-2 mb-2 text-xs uppercase tracking-wide text-slate-400">
                    Core
                </p>
                <a href="/admin"
                   class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                    Dashboard
                </a>
            </div>

            <!-- Content -->
            <div>
                <p class="px-2 mb-2 text-xs uppercase tracking-wide text-slate-400">
                    Content
                </p>
                <a href="/admin/campaigns"
                   class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                    Campaigns
                </a>
            </div>
<div>
 <p class="px-2 mb-2 text-xs uppercase tracking-wide text-slate-400">
                    Supporters
                </p>
<a href="/admin/users"
   class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition">
    Users
</a>
</div>
            <!-- Payments -->
            <div>
                <p class="px-2 mb-2 text-xs uppercase tracking-wide text-slate-400">
                    Payments
                </p>
                <a href="/admin/payment-methods"
                   class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                    Payment Methods
                </a>
                <a href="/admin/payment-details"
                   class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                    Payment Details
                </a>
            </div>

            <!-- Ledger -->
            <div>
                <p class="px-2 mb-2 text-xs uppercase tracking-wide text-slate-400">
                    Support Ledger
                </p>
                <a href="/admin/support-transactions"
                   class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                    All Transactions
                </a>
                <a href="/admin/donations"
                   class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                    Donations
                </a>
                <a href="/admin/gifts"
                   class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                    Gifts
                </a>
            </div>

            <!-- Commerce -->
            <div>
                <p class="px-2 mb-2 text-xs uppercase tracking-wide text-slate-400">
                    Commerce
                </p>
                <a href="/admin/merch"
                   class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                    Merch Items
                </a>
                <a href="/admin/merch-orders"
                   class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                    Merch Orders
                </a>
                <a href="/admin/subscriptions"
                   class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                    Subscriptions
                </a>
            </div>

            <!-- Communication -->
            <div>
                <p class="px-2 mb-2 text-xs uppercase tracking-wide text-slate-400">
                    Communication
                </p>
                <a href="{{ route('admin.emails.compose') }}"
                   class="block px-3 py-2 rounded-lg hover:bg-slate-800 transition">
                    Emails (Bulk)
                </a>
            </div>

        </nav>

        <!-- Footer -->
        <div class="p-4 border-t border-slate-800 text-xs text-slate-400">
            Logged in as
            <div class="mt-1 font-medium text-slate-200">
                {{ auth()->user()->name ?? auth()->user()->email }}
            </div>
        </div>
    </aside>

    <!-- =====================================================
        MAIN AREA
    ====================================================== -->
    <div class="flex-1 flex flex-col min-w-0">

        <!-- Header -->
        <header class="
            bg-white/90 backdrop-blur
            border-b border-slate-200
            px-6 py-4
            flex items-center justify-between
            sticky top-0 z-30
        ">
            <div class="flex items-center gap-4">
                <button
                    @click="sidebarOpen = true"
                    class="lg:hidden text-slate-600 hover:text-slate-900"
                >
                    ☰
                </button>

                <h2 class="text-lg font-semibold tracking-wide">
                    @yield('title', 'Admin')
                </h2>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    class="text-sm font-medium text-slate-600 hover:text-red-600 transition">
                    Logout
                </button>
            </form>
        </header>

        <!-- Content -->
        <main class="flex-1 p-6">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>

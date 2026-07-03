@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')

@php
    use App\Models\SupportTransaction;
    use App\Models\Campaign;
    use App\Models\MerchItem;
    use App\Models\Subscription;

    $totalSupport = SupportTransaction::where('status', 'verified')->sum('amount');

    $pendingCount = SupportTransaction::where('status', 'pending')->count();

    $activeSubscriptions = Subscription::where('status', 'active')->count();

    $activeMerch = MerchItem::where('is_active', true)->count();

    $recentTransactions = SupportTransaction::with(['user'])
        ->latest()
        ->limit(10)
        ->get();
@endphp

<!-- KPI CARDS -->
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 mb-10">

    <div class="bg-white rounded-xl p-5 shadow">
        <p class="text-xs uppercase text-slate-500 tracking-wide">Total Verified Support</p>
        <p class="text-2xl font-bold mt-2">
            {{ number_format($totalSupport, 2) }}
        </p>
        <p class="text-xs text-slate-400 mt-1">Ledger verified</p>
    </div>

    <div class="bg-white rounded-xl p-5 shadow">
        <p class="text-xs uppercase text-slate-500 tracking-wide">Pending Approvals</p>
        <p class="text-2xl font-bold mt-2 text-amber-600">
            {{ $pendingCount }}
        </p>
        <p class="text-xs text-slate-400 mt-1">Requires admin action</p>
    </div>

    <div class="bg-white rounded-xl p-5 shadow">
        <p class="text-xs uppercase text-slate-500 tracking-wide">Active Subscriptions</p>
        <p class="text-2xl font-bold mt-2 text-emerald-600">
            {{ $activeSubscriptions }}
        </p>
        <p class="text-xs text-slate-400 mt-1">Recurring supporters</p>
    </div>

    <div class="bg-white rounded-xl p-5 shadow">
        <p class="text-xs uppercase text-slate-500 tracking-wide">Active Merch Items</p>
        <p class="text-2xl font-bold mt-2">
            {{ $activeMerch }}
        </p>
        <p class="text-xs text-slate-400 mt-1">Available in store</p>
    </div>

</div>

<!-- MAIN GRID -->
<div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

    <!-- PENDING ACTIONS -->
    <div class="bg-white rounded-xl shadow p-6">
        <h3 class="font-semibold text-slate-800 mb-4">
            Pending Actions
        </h3>

        <div class="space-y-3 text-sm">

            <a href="{{ route('admin.support-transactions.index', ['status' => 'pending']) }}"
               class="flex items-center justify-between p-3 rounded hover:bg-slate-50">
                <span>Support Transactions</span>
                <span class="font-semibold text-amber-600">{{ $pendingCount }}</span>
            </a>

            <a href="{{ route('admin.gifts.index') }}"
               class="flex items-center justify-between p-3 rounded hover:bg-slate-50">
                <span>Gifts Moderation</span>
                <span class="text-slate-400">View</span>
            </a>

            <a href="{{ route('admin.merch.orders') }}"
               class="flex items-center justify-between p-3 rounded hover:bg-slate-50">
                <span>Merch Orders</span>
                <span class="text-slate-400">View</span>
            </a>

            <a href="{{ route('admin.subscriptions.index') }}"
               class="flex items-center justify-between p-3 rounded hover:bg-slate-50">
                <span>Subscriptions</span>
                <span class="text-slate-400">Manage</span>
            </a>

        </div>
    </div>

    <!-- RECENT ACTIVITY -->
    <div class="xl:col-span-2 bg-white rounded-xl shadow p-6">
        <h3 class="font-semibold text-slate-800 mb-4">
            Recent Ledger Activity
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs uppercase text-slate-500 border-b">
                        <th class="py-2">Type</th>
                        <th class="py-2">Amount</th>
                        <th class="py-2">User</th>
                        <th class="py-2">Status</th>
                        <th class="py-2">Date</th>
                    </tr>
                </thead>
                <tbody class="divide-y">

                @forelse($recentTransactions as $tx)
                    <tr>
                        <td class="py-2 capitalize">
                            {{ $tx->support_type }}
                        </td>
                        <td class="py-2">
                            {{ number_format($tx->amount, 2) }}
                            {{ $tx->currency }}
                        </td>
                        <td class="py-2 text-slate-600">
                            {{ $tx->user->name ?? 'Guest' }}
                        </td>
                        <td class="py-2">
                            <span class="px-2 py-1 rounded text-xs
                                @if($tx->status === 'verified') bg-emerald-100 text-emerald-700
                                @elseif($tx->status === 'pending') bg-amber-100 text-amber-700
                                @elseif($tx->status === 'rejected') bg-red-100 text-red-700
                                @else bg-slate-100 text-slate-600
                                @endif
                            ">
                                {{ $tx->status }}
                            </span>
                        </td>
                        <td class="py-2 text-slate-500">
                            {{ $tx->created_at->format('M d, Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-6 text-center text-slate-400">
                            No activity yet.
                        </td>
                    </tr>
                @endforelse

                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection

@extends('layouts.admin')

@section('title', 'Support Ledger')

@section('content')

<div class="space-y-6">

    <!-- Filters -->
    <form method="GET"
          class="bg-white rounded-xl p-4 shadow-sm border flex flex-col md:flex-row gap-4">

        <select name="support_type"
                class="border rounded px-3 py-2 text-sm">
            <option value="">All Types</option>
            <option value="donation" {{ request('support_type')==='donation'?'selected':'' }}>Donation</option>
            <option value="gift" {{ request('support_type')==='gift'?'selected':'' }}>Gift</option>
            <option value="merch" {{ request('support_type')==='merch'?'selected':'' }}>Merch</option>
            <option value="subscription" {{ request('support_type')==='subscription'?'selected':'' }}>Subscription</option>
        </select>

        <select name="status"
                class="border rounded px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            @foreach([
                'pending','verified','rejected','refunded','paused','cancelled'
            ] as $status)
                <option value="{{ $status }}" {{ request('status')===$status?'selected':'' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button class="bg-slate-900 text-white px-4 py-2 rounded text-sm">
            Filter
        </button>

        <a href="{{ route('admin.support-transactions.index') }}"
           class="text-sm text-slate-500 self-center hover:underline">
            Reset
        </a>
    </form>

    <!-- Ledger Cards -->
    <div class="space-y-4">

        @forelse($transactions ?? [] as $tx)
        <div x-data="{ open:false }"
             class="bg-white border rounded-xl shadow-sm overflow-hidden">

            <!-- Summary -->
            <div class="p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div class="space-y-1">
                    <p class="text-sm text-slate-500 uppercase tracking-wide">
                        {{ $tx->support_type }}
                    </p>

                    <p class="font-semibold text-slate-800">
                        {{ $tx->currency }} {{ number_format($tx->amount, 2) }}
                    </p>

                    <p class="text-xs text-slate-500">
                        {{ $tx->created_at->toDayDateTimeString() }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <!-- Status Pill -->
                    <span class="px-3 py-1 text-xs rounded-full
                        @class([
                            'bg-yellow-100 text-yellow-800' => $tx->status==='pending',
                            'bg-green-100 text-green-800' => $tx->status==='verified',
                            'bg-red-100 text-red-800' => $tx->status==='rejected',
                            'bg-slate-200 text-slate-700' => in_array($tx->status,['refunded','paused','cancelled']),
                        ])">
                        {{ ucfirst($tx->status) }}
                    </span>

                    <button @click="open=!open"
                            class="text-sm text-indigo-600 hover:underline">
                        Details
                    </button>
                </div>
            </div>

            <!-- Expanded Details -->
            <div x-show="open" x-transition class="border-t bg-slate-50 p-4 space-y-4">

                <!-- Meta -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

                    <div>
                        <p class="text-slate-500">User</p>
                        <p class="font-medium">
                            {{ $tx->user->name ?? 'Guest' }}
                            <span class="text-xs text-slate-400">
                                {{ $tx->user->email ?? '' }}
                            </span>
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500">Payment</p>
                        <p class="font-medium">
                            {{ $tx->paymentMethod->name ?? 'N/A' }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $tx->paymentDetail->label ?? '' }}
                        </p>
                    </div>

                </div>

                <!-- Child Record -->
                <div class="bg-white border rounded-lg p-3 text-sm">
                    <p class="text-xs text-slate-500 uppercase mb-1">
                        {{ ucfirst($tx->support_type) }} Details
                    </p>

                    @if($tx->donation)
                        Campaign: <strong>{{ $tx->donation->campaign->title }}</strong>
                    @elseif($tx->gift)
                        {{ $tx->gift->emoji }} {{ $tx->gift->title }}
                        <p class="text-slate-500 mt-1">{{ $tx->gift->message }}</p>
                    @elseif($tx->merchOrder)
                        Item: <strong>{{ $tx->merchOrder->merchItem->name }}</strong>
                        (x{{ $tx->merchOrder->quantity }})
                    @elseif($tx->subscription)
                        {{ ucfirst($tx->subscription->interval) }} subscription
                    @endif
                </div>

                <!-- Actions -->
                @if($tx->status === 'pending')
                <div class="flex gap-3">
                    <form method="POST"
                          action="{{ route('admin.support-transactions.verify', $tx) }}">
                        @csrf
                        <button class="bg-green-600 text-white px-4 py-2 rounded text-sm">
                            Verify
                        </button>
                    </form>

                    <form method="POST"
                          action="{{ route('admin.support-transactions.reject', $tx) }}">
                        @csrf
                        <button class="bg-red-600 text-white px-4 py-2 rounded text-sm">
                            Reject
                        </button>
                    </form>
                </div>
                @endif

            </div>
        </div>
        @empty
            <p class="text-center text-slate-500 py-10">
                No transactions found.
            </p>
        @endforelse

    </div>

</div>

@endsection

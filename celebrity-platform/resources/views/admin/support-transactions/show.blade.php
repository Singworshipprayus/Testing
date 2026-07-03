@extends('layouts.admin')

@section('title', 'Support Transaction')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.support-transactions.index') }}"
       class="text-sm text-indigo-600 hover:underline">
        ← Back to ledger
    </a>
</div>

<div class="bg-white rounded-xl shadow border border-slate-200 p-6 space-y-6">

    {{-- Header --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div>
            <x-support-type-badge :type="$transaction->support_type" />
            <div class="text-xl font-bold mt-1">
                {{ $transaction->currency }} {{ number_format($transaction->amount, 2) }}
            </div>
            <div class="text-sm text-slate-500">
                {{ $transaction->created_at->toDayDateTimeString() }}
            </div>
        </div>

        <x-support-status-pill :status="$transaction->status" />
    </div>

    {{-- Core Info --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
        <div>
            <p class="text-slate-500">Supporter</p>
            <p class="font-medium">
                {{ $transaction->user?->name ?? 'Guest' }}
            </p>
        </div>

        <div>
            <p class="text-slate-500">Reference</p>
            <p class="font-medium">
                {{ $transaction->reference ?? '—' }}
            </p>
        </div>
    </div>

    {{-- Child Details --}}
    @if($transaction->donation)
        <div class="border-t pt-4">
            <h4 class="font-semibold mb-2">Donation Details</h4>
            <p class="text-sm">
                Campaign:
                <strong>{{ $transaction->donation->campaign->title }}</strong>
            </p>
        </div>
    @endif

    @if($transaction->gift)
        <div class="border-t pt-4">
            <h4 class="font-semibold mb-2">Gift Details</h4>
            <p class="text-sm">
                {{ $transaction->gift->emoji }}
                {{ $transaction->gift->title ?? 'Gift' }}
            </p>
            <p class="text-sm text-slate-600">
                {{ $transaction->gift->message }}
            </p>
        </div>
    @endif

    @if($transaction->merchOrder)
        <div class="border-t pt-4">
            <h4 class="font-semibold mb-2">Merch Order</h4>
            <p class="text-sm">
                Quantity: {{ $transaction->merchOrder->quantity }}
            </p>
        </div>
    @endif

    @if($transaction->subscription)
        <div class="border-t pt-4">
            <h4 class="font-semibold mb-2">Subscription</h4>
            <p class="text-sm">
                Interval: {{ ucfirst($transaction->subscription->interval) }}
            </p>
            <p class="text-sm">
                Status: {{ ucfirst($transaction->subscription->status) }}
            </p>
        </div>
    @endif

    {{-- Actions --}}
    <div class="border-t pt-4 flex gap-3">
        <x-admin-action-buttons :transaction="$transaction" />
    </div>
</div>
@endsection

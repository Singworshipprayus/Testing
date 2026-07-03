@extends('layouts.admin')

@section('title', 'Subscription Details')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold">Subscription</h2>
    <p class="text-sm text-slate-500">Full audit view and billing lifecycle.</p>
</div>

<div class="bg-white rounded-2xl shadow border border-slate-200 p-6 space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
        <div>
            <p class="text-slate-500">Subscriber</p>
            <p class="font-medium">{{ $subscription->user?->name ?? 'Guest' }}</p>
        </div>

        <div>
            <p class="text-slate-500">Campaign</p>
            <p>{{ $subscription->campaign?->title ?? '—' }}</p>
        </div>

        <div>
            <p class="text-slate-500">Amount</p>
            <p>{{ $subscription->currency }} {{ number_format($subscription->amount, 2) }}</p>
        </div>

        <div>
            <p class="text-slate-500">Interval</p>
            <p>{{ ucfirst($subscription->interval) }}</p>
        </div>

        <div>
            <p class="text-slate-500">Subscription Status</p>
            <p>{{ ucfirst($subscription->status) }}</p>
        </div>

        <div>
            <p class="text-slate-500">Ledger Status</p>
            <p>{{ ucfirst($subscription->supportTransaction->status) }}</p>
        </div>
    </div>

    <div class="border-t pt-4 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
        <div>
            <p class="text-slate-500">Started</p>
            <p>{{ optional($subscription->starts_at)->toDayDateTimeString() }}</p>
        </div>
        <div>
            <p class="text-slate-500">Last Charged</p>
            <p>{{ optional($subscription->last_charged_at)->toDayDateTimeString() ?? '—' }}</p>
        </div>
        <div>
            <p class="text-slate-500">Next Charge</p>
            <p>{{ optional($subscription->next_charge_at)->toDayDateTimeString() ?? '—' }}</p>
        </div>
    </div>
</div>
@endsection

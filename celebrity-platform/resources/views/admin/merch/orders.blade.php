@extends('layouts.admin')

@section('title', 'Merch Orders')

@section('content')

<h1 class="text-2xl font-bold mb-6">Merch Orders</h1>

<div x-data="{ open: null }" class="space-y-4">

@forelse($orders as $order)
<div class="bg-white rounded-xl border shadow-sm overflow-hidden">

    <!-- HEADER ROW -->
    <button
        @click="open === {{ $order->id }} ? open = null : open = {{ $order->id }}"
        class="w-full flex justify-between items-center px-5 py-4 hover:bg-slate-50">

        <div class="space-y-1 text-left">
            <p class="font-semibold text-slate-900">
                {{ $order->merchItem->title }}
            </p>
            <p class="text-xs text-slate-500">
                Quantity: {{ $order->quantity }}
            </p>
        </div>

        <span class="text-xs px-3 py-1 rounded-full font-medium
            {{ $order->supportTransaction->status === 'verified'
                ? 'bg-emerald-100 text-emerald-700'
                : ($order->supportTransaction->status === 'pending'
                    ? 'bg-amber-100 text-amber-700'
                    : 'bg-rose-100 text-rose-700') }}">
            {{ ucfirst($order->supportTransaction->status) }}
        </span>
    </button>

    <!-- EXPANDED DETAILS -->
    <div x-show="open === {{ $order->id }}" x-collapse class="px-5 pb-6 space-y-5 text-sm">

        <div class="grid sm:grid-cols-2 gap-4 text-slate-700">

            <div>
                <strong>Buyer:</strong>
                {{ $order->delivery_meta['buyer_name'] ?? 'Guest' }}
            </div>

            <div>
                <strong>Account:</strong>
                {{ $order->supportTransaction->user?->name ?? 'Guest Checkout' }}
            </div>

            <div>
                <strong>Total:</strong>
                {{ $order->supportTransaction->currency }}
                {{ number_format($order->supportTransaction->amount, 2) }}
            </div>

            <div>
                <strong>Payment Method:</strong>
                {{ $order->supportTransaction->paymentMethod?->name ?? '—' }}
            </div>

            <div>
                <strong>Reference:</strong>
                {{ $order->supportTransaction->reference ?? '—' }}
            </div>

            <div>
                <strong>Ordered:</strong>
                {{ $order->created_at->toDayDateTimeString() }}
            </div>

        </div>

        <!-- DELIVERY META (FUTURE-SAFE) -->
        @if(!empty($order->delivery_meta))
            <div>
                <p class="text-xs uppercase tracking-wide text-slate-500 mb-1">
                    Delivery Metadata
                </p>
                <pre class="bg-slate-100 rounded-lg p-3 text-xs overflow-auto">
{{ json_encode($order->delivery_meta, JSON_PRETTY_PRINT) }}
                </pre>
            </div>
        @endif

        <!-- ADMIN ACTIONS -->
        @if($order->supportTransaction->status === 'pending')
            <div class="flex gap-3 pt-2">

                <form method="POST"
                      action="{{ route('admin.merch.orders.verify', $order) }}">
                    @csrf
                    <button
                        class="px-4 py-2 rounded-lg bg-emerald-600 text-white text-sm hover:bg-emerald-700">
                        Verify Order
                    </button>
                </form>

                <form method="POST"
                      action="{{ route('admin.merch.orders.reject', $order) }}">
                    @csrf
                    <button
                        class="px-4 py-2 rounded-lg bg-rose-600 text-white text-sm hover:bg-rose-700">
                        Reject Order
                    </button>
                </form>

            </div>
        @endif

    </div>

</div>
@empty
<div class="text-center text-slate-500 py-10">
    No merch orders found.
</div>
@endforelse

</div>

@endsection

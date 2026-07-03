@extends('layouts.admin')

@section('title', 'Subscriptions')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold">Subscriptions</h2>
    <p class="text-sm text-slate-500">
        Manage recurring supporters, billing eligibility, and lifecycle state.
    </p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
@forelse($subscriptions as $subscription)
    @php
        $tx = $subscription->supportTransaction;

        // === Derived enterprise status (UI only) ===
        if ($subscription->status === 'cancelled') {
            $primaryStatus = ['label' => 'Cancelled', 'class' => 'bg-red-100 text-red-700'];
        } elseif ($subscription->status === 'paused') {
            $primaryStatus = ['label' => 'Paused', 'class' => 'bg-amber-100 text-amber-700'];
        } elseif ($tx && $tx->status !== 'verified') {
            $primaryStatus = ['label' => 'Pending Verification', 'class' => 'bg-slate-100 text-slate-700'];
        } else {
            $primaryStatus = ['label' => 'Active', 'class' => 'bg-emerald-100 text-emerald-700'];
        }
    @endphp

    <div class="bg-white rounded-2xl shadow border border-slate-200">
        <div class="p-5 flex flex-col gap-4">

            {{-- HEADER --}}
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="font-semibold text-lg">
                        {{ $subscription->user?->name ?? 'Guest Subscriber' }}
                    </p>

                    <p class="text-xs text-slate-500">
                        {{ ucfirst($subscription->interval) }} •
                        {{ $subscription->currency }} {{ number_format($subscription->amount, 2) }}
                    </p>

                    @if($subscription->campaign)
                        <p class="text-xs text-slate-400">
                            Campaign: {{ $subscription->campaign->title }}
                        </p>
                    @endif
                </div>

                {{-- STATUS --}}
                <div class="flex flex-col items-end gap-1">
                    <span class="text-xs px-3 py-1 rounded-full font-medium {{ $primaryStatus['class'] }}">
                        {{ $primaryStatus['label'] }}
                    </span>

                    @if($tx)
                        <span class="text-[11px] text-slate-400">
                            Ledger: {{ ucfirst($tx->status) }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- DATES --}}
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-slate-500">Started</p>
                    <p>{{ $subscription->starts_at?->toDateString() ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-slate-500">Next Charge</p>
                    <p>{{ $subscription->next_charge_at?->toDateString() ?? '—' }}</p>
                </div>
            </div>

            {{-- ACTIONS --}}
            <div class="flex flex-wrap gap-3 pt-3 border-t text-sm">
                <a href="{{ route('admin.subscriptions.show', $subscription) }}"
                   class="text-indigo-600 hover:underline">
                    View
                </a>

                @if($tx && $tx->status !== 'verified')
                    <form method="POST" action="{{ route('admin.subscriptions.verify', $subscription) }}">
                        @csrf
                        <button class="text-emerald-600 hover:underline">
                            Verify
                        </button>
                    </form>
                @endif

                @if($subscription->status === 'active')
                    <form method="POST" action="{{ route('admin.subscriptions.pause', $subscription) }}">
                        @csrf
                        <button class="text-amber-600 hover:underline">
                            Pause
                        </button>
                    </form>
                @elseif($subscription->status === 'paused')
                    <form method="POST" action="{{ route('admin.subscriptions.resume', $subscription) }}">
                        @csrf
                        <button class="text-emerald-600 hover:underline">
                            Resume
                        </button>
                    </form>
                @endif

                @if($subscription->status !== 'cancelled')
                    <form method="POST" action="{{ route('admin.subscriptions.cancel', $subscription) }}">
                        @csrf
                        <button class="text-red-600 hover:underline">
                            Cancel
                        </button>
                    </form>
                @endif
            </div>

        </div>
    </div>

@empty
    <div class="col-span-full text-center text-slate-500 py-12">
        No subscriptions found.
    </div>
@endforelse
</div>
@endsection

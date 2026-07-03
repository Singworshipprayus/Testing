@extends('layouts.supporter')

@section('title', 'Supporter Dashboard')

@section('content')

@php
    $theme = config('theme');
@endphp

<div class="space-y-16">

    <!-- Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

        <div class="{{ $theme['cards']['feature'] }} p-6">
            <p class="{{ $theme['text']['caption'] }}">
                Total Supported
            </p>
            <p class="text-3xl {{ $theme['text']['heading_primary'] }} mt-2">
                {{ number_format($totalAmount, 2) }}
            </p>
            <p class="{{ $theme['text']['caption'] }}">
                Verified contributions only
            </p>
        </div>

        <div class="{{ $theme['cards']['feature'] }} p-6">
            <p class="{{ $theme['text']['caption'] }}">
                Donations Made
            </p>
            <p class="text-3xl {{ $theme['text']['heading_primary'] }} mt-2">
                {{ $donationsCount }}
            </p>
            <p class="{{ $theme['text']['caption'] }}">
                Across all campaigns
            </p>
        </div>

        <div class="{{ $theme['cards']['feature'] }} p-6">
            <p class="{{ $theme['text']['caption'] }}">
                Active Subscriptions
            </p>
            <p class="text-3xl {{ $theme['text']['heading_primary'] }} mt-2">
                {{ $activeSubscriptions }}
            </p>
            <p class="{{ $theme['text']['caption'] }}">
                Currently billing
            </p>
        </div>

    </div>

<div class="{{ $theme['cards']['feature'] }} p-6">
    <p class="{{ $theme['text']['caption'] }}">
        Campaign Updates
    </p>
    <p class="{{ $theme['text']['body_secondary'] }} mt-2">
        View updates from campaigns you’ve supported.
    </p>
    <a href="{{ route('supporter.updates.index') }}"
       class="{{ $theme['text']['accent'] }} mt-3 inline-block">
        View updates →
    </a>
</div>

    <!-- Recent Activity -->
    <div class="{{ $theme['cards']['base'] }} overflow-hidden">

        <div class="px-6 py-5 border-b {{ $theme['colors']['divider'] }}">
            <h3 class="{{ $theme['text']['heading_secondary'] }}">
                Recent Support Activity
            </h3>
            <p class="{{ $theme['text']['caption'] }}">
                Latest 5 transactions
            </p>
        </div>

        <div class="divide-y {{ $theme['colors']['divider'] }}">

            @forelse($recentTransactions as $tx)
                <div x-data="{ open:false }"
                     class="px-6 py-5 hover:bg-slate-50 transition">

                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div>
                            <p class="{{ $theme['text']['caption'] }}">
                                {{ ucfirst($tx->support_type) }}
                            </p>
                            <p class="{{ $theme['text']['heading_secondary'] }}">
                                {{ $tx->currency }} {{ number_format($tx->amount, 2) }}
                            </p>
                            <p class="{{ $theme['text']['caption'] }}">
                                {{ $tx->created_at->toDayDateTimeString() }}
                            </p>
                        </div>

                        <button @click="open = !open"
                                class="{{ $theme['text']['accent'] }}">
                            View details
                        </button>
                    </div>

                    <div x-show="open" x-transition
                         class="mt-4 {{ $theme['backgrounds']['soft'] }} p-5 rounded-xl">
                        @include('supporter.support.partials.transaction-details', ['tx' => $tx])
                    </div>

                </div>
            @empty
                <div class="px-6 py-12 text-center {{ $theme['text']['body_secondary'] }}">
                    No recent activity found.
                </div>
            @endforelse

        </div>

        <div class="px-6 py-4 border-t {{ $theme['colors']['divider'] }} text-right">
            <a href="{{ route('supporter.support-transactions.index') }}"
               class="{{ $theme['text']['accent'] }}">
                View full history →
            </a>
        </div>

    </div>

</div>

@endsection

@extends('layouts.supporter')

@section('title', 'My Support History')

@section('content')

@php
    $theme = config('theme');
@endphp

<div class="space-y-12">

    <!-- Filters -->
    <form method="GET"
          class="{{ $theme['cards']['soft'] }} p-6 flex flex-col md:flex-row gap-4">

        <select name="support_type" class="border rounded-lg px-3 py-2 text-sm">
            <option value="">All Types</option>
            @foreach(['donation','gift','merch','subscription'] as $type)
                <option value="{{ $type }}" {{ request('support_type') === $type ? 'selected' : '' }}>
                    {{ ucfirst($type) }}
                </option>
            @endforeach
        </select>

        <select name="status" class="border rounded-lg px-3 py-2 text-sm">
            <option value="">All Statuses</option>
            @foreach(['pending','verified','rejected','refunded','paused','cancelled'] as $status)
                <option value="{{ $status }}" {{ request('status') === $status ? 'selected' : '' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button class="{{ $theme['buttons']['secondary'] }}">
            Filter
        </button>

        <a href="{{ url()->current() }}"
           class="{{ $theme['text']['caption'] }} self-center hover:underline">
            Reset
        </a>
    </form>

    <!-- Transactions -->
    <div class="space-y-6">

        @forelse($transactions as $tx)
            <div x-data="{ open:false }"
                 class="{{ $theme['cards']['interactive'] }} p-6">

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

                <!-- DETAILS (REUSE PUBLIC LOGIC) -->
                <div x-show="open" x-transition
                     class="mt-6 {{ $theme['backgrounds']['soft'] }} p-5 rounded-xl">

                    @include('public.support.partials.transaction-details', [
                        'tx' => $tx
                    ])

                </div>

            </div>
        @empty
            <div class="text-center py-20 {{ $theme['text']['body_secondary'] }}">
                No transactions found.
            </div>
        @endforelse

    </div>

</div>

@endsection

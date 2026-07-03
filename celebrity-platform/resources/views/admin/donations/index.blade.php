@extends('layouts.admin')

@section('title', 'Donations')

@section('content')

<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-slate-800">
            Donations
        </h1>
    </div>

    <!-- Donation Cards -->
    <div class="space-y-4">

        @forelse($donations ?? [] as $donation)
        <div x-data="{ open:false }"
             class="bg-white border rounded-xl shadow-sm overflow-hidden">

            <!-- Summary -->
            <div class="p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div class="space-y-1">
                    <p class="text-sm text-slate-500 uppercase tracking-wide">
                        {{ $donation->campaign->title }}
                    </p>

                    <p class="font-semibold text-slate-800">
                        {{ $donation->currency }}
                        {{ number_format($donation->amount, 2) }}
                    </p>

                    <p class="text-xs text-slate-500">
                        {{ $donation->created_at->toDayDateTimeString() }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <!-- Status -->
                    <span class="px-3 py-1 text-xs rounded-full
                        @class([
                            'bg-yellow-100 text-yellow-800' => $donation->status === 'pending',
                            'bg-green-100 text-green-800' => $donation->status === 'verified',
                            'bg-red-100 text-red-800' => $donation->status === 'rejected',
                        ])">
                        {{ ucfirst($donation->status) }}
                    </span>

                    <button @click="open = !open"
                            class="text-sm text-indigo-600 hover:underline">
                        Details
                    </button>
                </div>
            </div>

            <!-- Expanded -->
            <div x-show="open"
                 x-transition
                 class="border-t bg-slate-50 p-4 space-y-4 text-sm">

                <!-- Donor -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-slate-500">Donor</p>
                        <p class="font-medium">
                            {{ $donation->donor_name }}
                        </p>
                        <p class="text-xs text-slate-400">
                            {{ $donation->donor_email }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500">Payment</p>
                        <p class="font-medium">
                            {{ $donation->paymentMethod->name }}
                        </p>
                        <p class="text-xs text-slate-500">
                            {{ $donation->paymentDetail->label ?? '' }}
                        </p>
                    </div>
                </div>

                <!-- Ledger -->
                <div class="bg-white border rounded-lg p-3 text-sm">
                    <p class="text-xs text-slate-500 uppercase mb-1">
                        Ledger Reference
                    </p>
                    <p class="font-mono text-xs break-all">
                        {{ $donation->supportTransaction->reference ?? 'N/A' }}
                    </p>
                </div>

                <!-- Feed Visibility (VERIFIED ONLY) -->
                @if($donation->status === 'verified')
                    <div class="flex items-center justify-between bg-white border rounded-lg p-3">
                        <div>
                            <p class="text-xs text-slate-500 uppercase">
                                Public Feed Visibility
                            </p>
                            <p class="text-sm font-medium">
                                {{ $donation->show_on_feed ? 'Visible on Community Feed' : 'Hidden from Community Feed' }}
                            </p>
                        </div>

                        <form method="POST"
                              action="{{ route('admin.donations.toggle-feed', $donation) }}">
                            @csrf
                            <button
                                class="px-4 py-2 rounded text-sm
                                {{ $donation->show_on_feed
                                    ? 'bg-slate-200 text-slate-700'
                                    : 'bg-indigo-600 text-white'
                                }}">
                                {{ $donation->show_on_feed ? 'Hide' : 'Show' }}
                            </button>
                        </form>
                    </div>
                @endif

                <!-- Actions -->
                @if($donation->status === 'pending')
                <div class="flex gap-3 pt-2">
                    <form method="POST"
                          action="{{ route('admin.donations.verify', $donation) }}">
                        @csrf
                        <button class="bg-green-600 text-white px-4 py-2 rounded text-sm">
                            Verify
                        </button>
                    </form>

                    <form method="POST"
                          action="{{ route('admin.donations.reject', $donation) }}">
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
                No donations found.
            </p>
        @endforelse

    </div>

</div>

@endsection

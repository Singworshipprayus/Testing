@extends('layouts.supporter')

@section('title', 'Your Support Activity')

@php
    use Illuminate\Support\Facades\Storage;
    $theme = config('theme');
@endphp

@section('content')

<div class="{{ $theme['layout']['container'] }} {{ $theme['layout']['section_padding'] }} space-y-14">

    {{-- HEADER --}}
    <div class="space-y-2">
        <h1 class="text-3xl font-extrabold {{ $theme['text']['heading_primary'] }}">
            Your Support Activity
        </h1>

        <p class="{{ $theme['text']['body_secondary'] }}">
            Verified contributions you have made across campaigns.
        </p>

        <div class="{{ $theme['decorators']['accent_line'] }}"></div>
    </div>

    {{-- FEED --}}
    <div class="space-y-8">

        @forelse($transactions as $tx)

        @php
            $campaign =
                $tx->donation?->campaign ??
                $tx->subscription?->campaign ??
                null;

            $hero = $campaign?->hero_image_path
                ? Storage::url($campaign->hero_image_path)
                : null;
        @endphp

        <div x-data="{ open:false }"
             class="{{ $theme['cards']['interactive'] }} p-6 transition">

            {{-- SUMMARY --}}
            <div class="flex items-start justify-between gap-6">

                {{-- LEFT --}}
                <div class="flex gap-4">

                    {{-- THUMB --}}
                    @if($hero)
                        <img src="{{ $hero }}"
                             class="w-16 h-16 rounded-xl object-cover border flex-shrink-0">
                    @endif

                    <div class="space-y-1">

                        <p class="{{ $theme['text']['caption'] }} uppercase tracking-wide flex items-center gap-2">
                            {{ ucfirst($tx->support_type) }}

                            @if($tx->status === 'verified')
                                <span class="text-xs bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full">
                                    Verified
                                </span>
                            @endif
                        </p>

                        <p class="{{ $theme['text']['heading_secondary'] }}">
                            {{ $tx->currency }}
                            <span class="font-semibold">
                                {{ number_format($tx->amount, 2) }}
                            </span>
                        </p>

                        <p class="text-xs text-slate-500">
                            {{ $tx->created_at->toDayDateTimeString() }}
                        </p>

                        @if($campaign)
                            <a href="{{ route('supporter.campaign.show', $campaign) }}"
                               class="text-sm {{ $theme['text']['accent'] }} font-medium inline-flex items-center gap-1">
                                View campaign →
                            </a>
                        @endif

                    </div>

                </div>

                {{-- TOGGLE --}}
                <button
                    @click="open = !open"
                    class="{{ $theme['text']['accent'] }} text-sm font-medium inline-flex items-center gap-1 hover:underline">

                    <span x-text="open ? 'Hide details' : 'View details'"></span>
                    <span class="text-xs" x-show="!open">→</span>
                    <span class="text-xs" x-show="open">←</span>

                </button>

            </div>

            {{-- DETAILS --}}
            <div x-show="open"
                 x-transition
                 class="mt-6 {{ $theme['backgrounds']['soft'] }} p-5 rounded-xl">

                @include('supporter.support.partials.transaction-details', ['tx' => $tx])

            </div>

        </div>

        @empty

        {{-- EMPTY STATE --}}
        <div class="text-center py-24 space-y-3">
            <p class="{{ $theme['text']['body_secondary'] }}">
                You have no verified support yet.
            </p>
            <p class="text-xs text-slate-400">
                Once you support a campaign, it will appear here.
            </p>
        </div>

        @endforelse

    </div>

</div>

@endsection

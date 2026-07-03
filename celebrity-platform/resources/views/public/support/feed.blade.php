@extends('layouts.guest')

@section('title', 'Community Support')

@php
    use Illuminate\Support\Facades\Storage;
    $theme = config('theme');
@endphp

@section('content')

<section class="{{ $theme['layout']['container'] }} {{ $theme['layout']['section_padding'] }} space-y-14">

    {{-- HEADER --}}
    <div class="text-center space-y-3">
        <h1 class="text-3xl md:text-4xl {{ $theme['text']['heading_primary'] }}">
            Community Support
        </h1>

        <p class="{{ $theme['text']['body_secondary'] }}">
            Verified contributions from supporters worldwide
        </p>

        <div class="{{ $theme['decorators']['accent_line'] }} mx-auto"></div>
    </div>

    {{-- FEED --}}
    <div class="space-y-8">

        @forelse($transactions as $tx)

        @php
            $campaign =
                $tx->donation?->campaign ??
                $tx->gift?->campaign ??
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
                        <p class="{{ $theme['text']['caption'] }} uppercase tracking-wide">
                            {{ ucfirst($tx->support_type) }}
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
                            <a href="{{ route('campaign.show', $campaign) }}"
                               class="text-sm {{ $theme['text']['accent'] }} font-medium inline-flex items-center gap-1">
                                View campaign →
                            </a>
                        @endif
                    </div>

                </div>

                {{-- TOGGLE --}}
                <button
                    @click="open = !open"
                    class="{{ $theme['text']['accent'] }} text-sm font-medium flex items-center gap-1 hover:underline">

                    <span x-text="open ? 'Hide details' : 'View details'"></span>
                    <span class="text-xs" x-show="!open">→</span>
                    <span class="text-xs" x-show="open">←</span>

                </button>

            </div>

            {{-- DETAILS --}}
            <div x-show="open"
                 x-transition
                 class="mt-6 {{ $theme['backgrounds']['soft'] }} p-5 rounded-xl">

                @include('public.support.partials.transaction-details', ['tx' => $tx])

            </div>

        </div>

        @empty

        <div class="text-center py-24 space-y-3">
            <p class="{{ $theme['text']['body_secondary'] }}">
                No verified support yet.
            </p>
            <p class="text-xs text-slate-400">
                Contributions will appear here once verified.
            </p>
        </div>

        @endforelse

    </div>

</section>

@endsection

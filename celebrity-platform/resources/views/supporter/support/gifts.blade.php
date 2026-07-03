@extends('layouts.supporter')

@section('title', 'Public Gifts')

@section('content')

@php $theme = config('theme'); @endphp

<div class="{{ $theme['layout']['container'] }} {{ $theme['layout']['section_padding'] }} space-y-16">

    <div class="text-center space-y-4">
        <h1 class="text-3xl {{ $theme['text']['heading_primary'] }}">
            Community Gifts
        </h1>
        <p class="{{ $theme['text']['body_secondary'] }}">
            Public symbolic gifts shared by supporters
        </p>
        <div class="accent-line"></div>
    </div>

    <div class="space-y-6">

        @forelse($transactions as $tx)
            <div class="{{ $theme['cards']['feature'] }} p-6">
                <p class="text-2xl">
                    {{ $tx->gift->emoji ?? '🎁' }}
                </p>

                <p class="{{ $theme['text']['heading_secondary'] }}">
                    {{ $tx->gift->title }}
                </p>

                @if($tx->gift->message)
                    <p class="{{ $theme['text']['body_primary'] }} italic mt-2">
                        “{{ $tx->gift->message }}”
                    </p>
                @endif

                @if($tx->gift->campaign)
                    <p class="mt-4 text-sm">
                        Campaign:
                        <a href="{{ route('support.feed.campaign', $tx->gift->campaign) }}"
                           class="{{ $theme['text']['accent'] }}">
                            {{ $tx->gift->campaign->title }}
                        </a>
                    </p>
                @endif
            </div>
        @empty
            <div class="text-center py-20 {{ $theme['text']['body_secondary'] }}">
                No public gifts yet.
            </div>
        @endforelse

    </div>

</div>

@endsection

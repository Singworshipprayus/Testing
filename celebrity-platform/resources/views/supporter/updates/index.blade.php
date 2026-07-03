@extends('layouts.supporter')

@section('title', 'Campaign Updates You Funded')

@php
    $theme = config('theme');
@endphp

@section('content')

<div class="{{ $theme['layout']['container'] }} {{ $theme['layout']['section_padding'] }} space-y-12">

    <div>
        <h1 class="text-3xl font-extrabold {{ $theme['text']['heading_primary'] }}">
            Campaign Updates You Funded
        </h1>
        <p class="{{ $theme['text']['body_secondary'] }}">
            Published updates from campaigns you have supported.
        </p>
    </div>

    <div class="space-y-8">

        @forelse($updates as $update)
            <div class="{{ $theme['cards']['feature'] }} p-6 space-y-3">
                <p class="{{ $theme['text']['caption'] }}">
                    {{ $update->campaign->title }}
                </p>

                <h3 class="{{ $theme['text']['heading_secondary'] }}">
                    {{ $update->title }}
                </h3>

                <p class="{{ $theme['text']['body_secondary'] }}">
                    {{ $update->body }}
                </p>

                <p class="{{ $theme['text']['caption'] }}">
                    Published {{ $update->published_at->toFormattedDateString() }}
                </p>
            </div>
        @empty
            <div class="text-center py-16 {{ $theme['text']['body_secondary'] }}">
                No updates available yet.
            </div>
        @endforelse

    </div>

</div>

@endsection

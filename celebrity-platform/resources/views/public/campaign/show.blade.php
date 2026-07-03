@extends('layouts.guest')

@section('title', $campaign->title)

@php
    use Illuminate\Support\Facades\Storage;
    $theme = config('theme');

    $heroImage = $campaign->hero_image_path
        ? Storage::url($campaign->hero_image_path)
        : null;

    $isHeroMp4 = $campaign->hero_video_url
        && preg_match('/\.mp4(\?.*)?$/i', $campaign->hero_video_url);

    $featuredMedia = $campaign->media->firstWhere('is_featured', true);
@endphp

@section('content')

{{-- =====================================================
 HERO — LIGHT, CINEMATIC, HUMAN
====================================================== --}}
<section class="relative h-[45vh] md:h-[55vh] overflow-hidden flex items-center">

    {{-- HERO MEDIA --}}
    @if($campaign->hero_media_type === 'image' && $heroImage)
        <img src="{{ $heroImage }}"
             class="absolute inset-0 w-full h-full object-cover">
    @elseif($campaign->hero_media_type === 'video' && $campaign->hero_video_url)
        @if($isHeroMp4)
            <video autoplay muted loop playsinline
                   class="absolute inset-0 w-full h-full object-cover">
                <source src="{{ $campaign->hero_video_url }}" type="video/mp4">
            </video>
        @else
            <iframe src="{{ $campaign->hero_video_url }}"
                    class="absolute inset-0 w-full h-full"
                    allowfullscreen></iframe>
        @endif
    @endif

    {{-- LIGHT OVERLAY (FIXED) --}}
    {{-- Balanced contrast overlay --}}
<div class="absolute inset-0 bg-black/30"></div>
<div class="absolute inset-0 bg-gradient-to-b from-black/20 via-transparent to-black/40"></div>

    {{-- CONTENT --}}
    <div class="relative z-10 w-full px-6">
        <div class="{{ $theme['layout']['container'] }} text-center space-y-6">

            <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 leading-tight">
                {{ $campaign->title }}
            </h1>

            @if($campaign->hero_tagline)
                <p class="text-lg md:text-xl text-slate-700 max-w-2xl mx-auto">
                    {{ $campaign->hero_tagline }}
                </p>
            @endif

        </div>
    </div>
</section>

{{-- =====================================================
 PROGRESS — CLEAR, TRUST-BUILDING
====================================================== --}}
<section class="py-10">
<div class="{{ $theme['layout']['container'] }} max-w-3xl space-y-5">

    <div class="flex justify-between text-sm text-slate-600">
        <span>
            <strong class="text-slate-900">
                {{ number_format($raised, 2) }}
            </strong>
            raised of {{ number_format($goal, 2) }} {{ $campaign->currency }}
        </span>
        <span class="font-semibold text-slate-900">
            {{ $progressPercent }}%
        </span>
    </div>

    <div class="w-full bg-slate-200 rounded-full h-3 overflow-hidden">
        <div class="h-3 rounded-full transition-all duration-700
            {{ $progressPercent >= 100 ? 'bg-emerald-600' : 'bg-indigo-600' }}"
             style="width: {{ $progressPercent }}%">
        </div>
    </div>

    <div class="flex justify-center gap-4 pt-6 flex-wrap">
        <a href="{{ route('public.donation.index') }}?campaign_id={{ $campaign->id }}"
           class="{{ $theme['buttons']['primary'] }}">
            Donate Now
        </a>

        <a href="{{ route('public.gift.index') }}?campaign_id={{ $campaign->id }}"
           class="{{ $theme['buttons']['secondary'] }}">
            Send a Gift
        </a>
    </div>
</div>
</section>

{{-- =====================================================
 STORY — HUMAN CONTEXT
====================================================== --}}
@if($campaign->problem_body)
<section class="py-14 bg-slate-50">
<div class="{{ $theme['layout']['container'] }} max-w-4xl space-y-6">

    <h2 class="{{ $theme['text']['heading_secondary'] }}">
        The Story
    </h2>

    <p class="text-lg text-slate-700 leading-relaxed">
        {{ $campaign->problem_body }}
    </p>

</div>
</section>
@endif

{{-- =====================================================
 FEATURED MEDIA
====================================================== --}}
@if($featuredMedia)
<section class="py-14">
<div class="{{ $theme['layout']['container'] }} max-w-5xl space-y-6">

    <h2 class="{{ $theme['text']['heading_secondary'] }}">
        Featured
    </h2>

    @if($featuredMedia->type === 'image')
        <img src="{{ Storage::url($featuredMedia->path_or_url) }}"
             class="w-full rounded-3xl border shadow object-cover">
    @else
        <div class="aspect-video rounded-3xl overflow-hidden border shadow">
            @php $isMp4 = preg_match('/\.mp4(\?.*)?$/i', $featuredMedia->path_or_url); @endphp
            @if($isMp4)
                <video controls class="w-full h-full object-cover">
                    <source src="{{ $featuredMedia->path_or_url }}" type="video/mp4">
                </video>
            @else
                <iframe src="{{ $featuredMedia->path_or_url }}"
                        class="w-full h-full"
                        allowfullscreen></iframe>
            @endif
        </div>
    @endif

</div>
</section>
@endif

{{-- =====================================================
 GALLERY
====================================================== --}}
@if($campaign->media->count())
<section class="py-14 bg-slate-50">
<div class="{{ $theme['layout']['container'] }} space-y-6">

    <h2 class="{{ $theme['text']['heading_secondary'] }}">
        Gallery
    </h2>

    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        @foreach($campaign->media as $m)
            @if($m->type === 'image')
                <img src="{{ Storage::url($m->path_or_url) }}"
                     class="rounded-2xl border object-cover h-56 w-full hover:scale-[1.02] transition">
            @endif
        @endforeach
    </div>

</div>
</section>
@endif

{{-- =====================================================
 UPDATES
====================================================== --}}
@if($campaign->updates->count())
<section class="py-14">
<div class="{{ $theme['layout']['container'] }} max-w-3xl space-y-8">

    <h2 class="{{ $theme['text']['heading_secondary'] }} text-center">
        Campaign Updates
    </h2>

    @foreach($campaign->updates as $update)
        <div class="{{ $theme['cards']['feature'] }} p-6 space-y-3">
            <p class="font-semibold text-slate-900">
                {{ $update->title }}
            </p>
            <p class="text-slate-700">
                {{ $update->body }}
            </p>
        </div>
    @endforeach

</div>
</section>
@endif

{{-- =====================================================
 VERIFIED SUPPORT
====================================================== --}}
<section class="py-14 bg-slate-50">
<div class="{{ $theme['layout']['container'] }} max-w-3xl space-y-6">

    <h2 class="{{ $theme['text']['heading_secondary'] }} text-center">
        Verified Support
    </h2>

    @forelse($transactions as $tx)
        <div class="{{ $theme['cards']['interactive'] }} p-5">
            @include('public.support.partials.transaction-details', ['tx' => $tx])
        </div>
    @empty
        <p class="text-center text-slate-500">
            No verified support yet.
        </p>
    @endforelse

</div>
</section>

@endsection

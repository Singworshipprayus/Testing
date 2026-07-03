@extends('layouts.guest')

@section('title', config('celebrity.display_name'))

@section('content')

@php
    $identity = config('celebrity');
    $theme    = config('theme');
    $content  = config('celebrity_content');

    function load_images($path) {
        $dir = public_path($path);
        if (!is_dir($dir)) return [];

        return collect(scandir($dir))
            ->reject(fn ($f) => in_array($f, ['.', '..']))
            ->map(fn ($f) => asset($path.'/'.$f))
            ->values()
            ->toArray();
    }

    $heroImages    = load_images($content['hero']['images_path']);
    $galleryImages = load_images($content['gallery']['images_path']);
@endphp

<div class="{{ $theme['backgrounds']['page'] }}">

    {{-- =====================================================
        HERO / CINEMATIC IDENTITY (LOCKED CONTRAST)
    ====================================================== --}}
    <section class="{{ $theme['backgrounds']['hero'] }} {{ $theme['layout']['hero_padding'] }}">

        {{-- Hero Background Image --}}
        @if(count($heroImages))
            <div class="{{ $theme['hero_overlay']['image_wrapper'] }}">
                <img
                    src="{{ $heroImages[0] }}"
                    class="{{ $theme['hero_overlay']['image'] }}">
            </div>
        @endif

        {{-- Contrast Overlay --}}
        <div class="{{ $theme['hero_overlay']['overlay_light'] }}"></div>

        {{-- Depth Gradient --}}
        <div class="{{ $theme['hero_overlay']['overlay_gradient'] }}"></div>

        {{-- Hero Content --}}
        <div class="{{ $theme['hero_overlay']['content'] }} {{ $theme['layout']['container'] }} text-center space-y-12 fade-up">

            {{-- Eyebrow --}}
            <span class="{{ $theme['text']['eyebrow'] }}">
                {{ $identity['tagline'] }}
            </span>

            {{-- Headline --}}
            <h1 class="text-4xl md:text-6xl xl:text-7xl {{ $theme['text']['heading_primary'] }} text-balance">
                {{ $content['hero']['headline'] }}
            </h1>

            {{-- Accent Divider --}}
            <div class="{{ $theme['decorators']['accent_line'] }}"></div>

            {{-- Subheadline --}}
            <p class="max-w-3xl mx-auto text-lg md:text-xl {{ $theme['text']['body_primary'] }}">
                {{ $content['hero']['subheadline'] }}
            </p>

            {{-- CTAs --}}
            <div class="flex flex-wrap justify-center gap-6 pt-6">
                <a href="{{ route('public.donation.index') }}"
                   class="{{ $theme['buttons']['primary'] }}">
                    {{ $content['hero']['cta_primary'] }}
                </a>

                <a href="{{ route('dashboard') }}"
                   class="{{ $theme['buttons']['secondary'] }}">
                    {{ $content['hero']['cta_secondary'] }}
                </a>
            </div>

        </div>
    </section>

    {{-- =====================================================
        HERO IMAGE STRIP (SECONDARY VISUAL ANCHOR)
    ====================================================== --}}
    @if(count($heroImages) > 1)
        <section class="-mt-24 relative z-20">
            <div class="{{ $theme['layout']['container'] }} scale-in">

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                    @foreach(array_slice($heroImages, 0, 4) as $img)
                        <img
                            src="{{ $img }}"
                            class="{{ $theme['media']['hero_image'] }} {{ $theme['media']['image_hover'] }} h-56 w-full">
                    @endforeach
                </div>

            </div>
        </section>
    @endif

{{-- =====================================================
    HUMANITARIAN IMPACT — CLEAN × HUMAN
====================================================== --}}
@if(isset($campaigns) && $campaigns->count())
<section class="pt-12 pb-6 bg-white">

    <div class="{{ $theme['layout']['container'] }} space-y-10">

        {{-- Header --}}
        <div class="text-center max-w-3xl mx-auto">
            <span class="text-xs tracking-widest uppercase text-indigo-600 font-semibold">
                Humanitarian Impact
            </span>

            <h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-slate-900">
                Real people. Real needs.
                <span class="text-indigo-600">Real impact.</span>
            </h2>

            <p class="mt-4 text-slate-600 text-lg">
                Verified campaigns actively making a difference.
            </p>
        </div>

        {{-- Campaign Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-8">

            @foreach($campaigns->take(5) as $campaign)
                @php
                    $goal = (float) ($campaign->goal_amount ?? 0);

                    $raised = \App\Models\SupportTransaction::verified()
                        ->whereHas('donation', fn ($q) => $q->where('campaign_id', $campaign->id))
                        ->orWhereHas('gift', fn ($q) => $q->where('campaign_id', $campaign->id))
                        ->orWhereHas('subscription', fn ($q) => $q->where('campaign_id', $campaign->id))
                        ->sum('amount');

                    $percent = $goal > 0
                        ? min(100, round(($raised / $goal) * 100))
                        : 0;
                @endphp

                <div class="bg-white border rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition">

                    {{-- Image --}}
                    <div class="h-44 bg-slate-100 overflow-hidden">
                        <img
                            src="{{ $campaign->hero_image_path
                                ? Storage::url($campaign->hero_image_path)
                                : asset('images/placeholder.jpg') }}"
                            class="w-full h-full object-cover">
                    </div>

                    {{-- Content --}}
                    <div class="p-5 space-y-4">

                        <h3 class="text-lg font-semibold text-slate-900 leading-tight">
                            {{ $campaign->title }}
                        </h3>

                        <p class="text-sm text-slate-600 line-clamp-3">
                            {{ Str::limit($campaign->description, 120) }}
                        </p>

                        {{-- Raised --}}
                        <div class="text-sm text-slate-700 font-medium">
                            ${{ number_format($raised, 2) }}
                            <span class="text-slate-500 font-normal">raised</span>
                        </div>

                        {{-- Progress --}}
                        @if($goal > 0)
                        <div class="space-y-1">
                            <div class="flex justify-between text-xs text-slate-500">
                                <span>Progress</span>
                                <span class="font-semibold">{{ $percent }}%</span>
                            </div>

                            <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                                <div
                                    class="h-2 rounded-full transition-all duration-700 ease-out
                                        {{ $percent >= 100 ? 'bg-emerald-600' : 'bg-indigo-600' }}"
                                    style="width: {{ $percent }}%">
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- CTA --}}
                        <a
                            href="{{ route('campaign.show', $campaign) }}"
                            class="inline-flex items-center gap-1 text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                            View campaign →
                        </a>

                    </div>
                </div>
            @endforeach

        </div>

    </div>
</section>
@endif

    {{-- =====================================================
        ABOUT / STORY
    ====================================================== --}}
    <section class="pt-8 pb-8 {{ $theme['backgrounds']['section'] }}">

        <div class="{{ $theme['layout']['container'] }} max-w-4xl text-center space-y-10 fade-up">

            <h2 class="text-3xl md:text-4xl {{ $theme['text']['heading_secondary'] }}">
                {{ $content['about']['title'] }}
            </h2>

            <div class="{{ $theme['decorators']['accent_line'] }}"></div>

            <p class="text-lg {{ $theme['text']['body_primary'] }}">
                {{ $content['about']['description'] }}
            </p>

            <p class="{{ $theme['text']['caption'] }}">
                {{ $identity['bio_long'] }}
            </p>

        </div>
    </section>

{{-- =====================================================
    OFFICIAL MERCH — SUPPORT × STYLE
====================================================== --}}
@if(isset($merchItems) && $merchItems->count())
<section class="pt-12 pb-6 bg-slate-50">

    <div class="{{ $theme['layout']['container'] }} space-y-10">

        {{-- Header --}}
        <div class="text-center max-w-3xl mx-auto">
            <span class="text-xs tracking-widest uppercase text-indigo-600 font-semibold">
                Official Merch
            </span>

            <h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-slate-900">
                Wear the mission.
                <span class="text-indigo-600">Support the cause.</span>
            </h2>

            <p class="mt-4 text-slate-600 text-lg">
                Every purchase directly supports verified humanitarian work.
            </p>
        </div>

        {{-- Merch Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-8">

            @foreach($merchItems->take(5) as $item)
                <div class="bg-white border rounded-2xl shadow-sm overflow-hidden hover:shadow-md transition">

                    {{-- Image --}}
                    <div class="h-44 bg-slate-100 overflow-hidden">
                        <img
                            src="{{ $item->image_url ?? asset('images/placeholder.jpg') }}"
                            class="w-full h-full object-cover"
                            alt="{{ $item->title }}">
                    </div>

                    {{-- Content --}}
                    <div class="p-5 space-y-4">

                        <h3 class="text-lg font-semibold text-slate-900 leading-tight">
                            {{ $item->title }}
                        </h3>

                        @if($item->description)
                            <p class="text-sm text-slate-600 line-clamp-3">
                                {{ Str::limit($item->description, 120) }}
                            </p>
                        @endif

                        {{-- Price --}}
                        <div class="text-sm font-semibold text-slate-800">
                            {{ number_format($item->price, 2) }} {{ $item->currency }}
                        </div>

                        {{-- CTA --}}
                        <a
                            href="{{ route('public.merch') }}"
                            class="inline-flex items-center gap-1 text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                            View item →
                        </a>

                    </div>
                </div>
            @endforeach

        </div>

    </div>
</section>
@endif

{{-- =====================================================
    TAKE ACTION — SUPPORT IN REAL WAYS
====================================================== --}}
<section class="py-12 bg-white">

    <div class="{{ $theme['layout']['container'] }}">

        {{-- Header --}}
        <div class="text-center max-w-3xl mx-auto mb-10">
            <span class="text-xs tracking-widest uppercase text-indigo-600 font-semibold">
                Take Action
            </span>

            <h2 class="mt-3 text-3xl md:text-4xl font-extrabold text-slate-900">
                Choose how you want to
                <span class="text-indigo-600">make impact</span>
            </h2>

            <p class="mt-4 text-slate-600 text-lg">
                Every action below directly supports verified humanitarian work.
            </p>
        </div>

        {{-- Action Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

            {{-- Donate --}}
            <a href="{{ route('public.donation.index') }}"
               class="group bg-white border rounded-2xl p-6 shadow-sm hover:shadow-lg transition transform hover:-translate-y-1">

                <div class="flex items-center justify-center w-14 h-14 rounded-xl bg-indigo-50 text-indigo-600 mb-4">
                    {{-- Heart Icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4.318 6.318a4.5 4.5 0 016.364 0L12 7.636l1.318-1.318a4.5 4.5 0 116.364 6.364L12 21.682 4.318 12.682a4.5 4.5 0 010-6.364z"/>
                    </svg>
                </div>

                <h3 class="text-lg font-semibold text-slate-900">
                    Donate Now
                </h3>

                <p class="mt-2 text-sm text-slate-600">
                    Support urgent causes and verified humanitarian campaigns.
                </p>

                <span class="inline-flex items-center mt-4 text-sm font-semibold text-indigo-600 group-hover:text-indigo-800">
                    Donate →
                </span>
            </a>

            {{-- Subscribe --}}
            <a href="{{ route('subscription.index') }}"
               class="group bg-white border rounded-2xl p-6 shadow-sm hover:shadow-lg transition transform hover:-translate-y-1">

                <div class="flex items-center justify-center w-14 h-14 rounded-xl bg-emerald-50 text-emerald-600 mb-4">
                    {{-- Repeat Icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0A8.001 8.001 0 019.419 15m0 0H15"/>
                    </svg>
                </div>

                <h3 class="text-lg font-semibold text-slate-900">
                    Subscribe
                </h3>

                <p class="mt-2 text-sm text-slate-600">
                    Become a recurring supporter and sustain long-term impact.
                </p>

                <span class="inline-flex items-center mt-4 text-sm font-semibold text-emerald-600 group-hover:text-emerald-800">
                    Subscribe →
                </span>
            </a>

            {{-- Merch --}}
            <a href="{{ route('public.merch') }}"
               class="group bg-white border rounded-2xl p-6 shadow-sm hover:shadow-lg transition transform hover:-translate-y-1">

                <div class="flex items-center justify-center w-14 h-14 rounded-xl bg-amber-50 text-amber-600 mb-4">
                    {{-- Shopping Bag Icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 8h14l-1.5 12h-11L5 8zM9 8V6a3 3 0 016 0v2"/>
                    </svg>
                </div>

                <h3 class="text-lg font-semibold text-slate-900">
                    Buy Merch
                </h3>

                <p class="mt-2 text-sm text-slate-600">
                    Wear the mission and support the cause through merch.
                </p>

                <span class="inline-flex items-center mt-4 text-sm font-semibold text-amber-600 group-hover:text-amber-800">
                    Shop →
                </span>
            </a>

            {{-- Gift --}}
            <a href="{{ route('public.gift.index') }}"
               class="group bg-white border rounded-2xl p-6 shadow-sm hover:shadow-lg transition transform hover:-translate-y-1">

                <div class="flex items-center justify-center w-14 h-14 rounded-xl bg-rose-50 text-rose-600 mb-4">
                    {{-- Gift Icon --}}
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 8c-1.657 0-3-1.343-3-3s1.343-3 3-3 3 1.343 3 3-1.343 3-3 3zM20 12v8H4v-8m16 0H4m16 0l-2-4H6l-2 4"/>
                    </svg>
                </div>

                <h3 class="text-lg font-semibold text-slate-900">
                    Send a Gift
                </h3>

                <p class="mt-2 text-sm text-slate-600">
                    Celebrate someone by giving in their name.
                </p>

                <span class="inline-flex items-center mt-4 text-sm font-semibold text-rose-600 group-hover:text-rose-800">
                    Send Gift →
                </span>
            </a>

        </div>

    </div>
</section>

    {{-- =====================================================
        GALLERY / MOMENTS
    ====================================================== --}}
    <section class="pt-8 pb-16 {{ $theme['backgrounds']['soft'] }}">

        <div class="{{ $theme['layout']['container'] }} space-y-20">

            <div class="text-center space-y-6 fade-up">
                <h2 class="text-3xl {{ $theme['text']['heading_secondary'] }}">
                    {{ $content['gallery']['title'] }}
                </h2>

                <div class="{{ $theme['decorators']['accent_line'] }}"></div>

                <p class="{{ $theme['text']['body_secondary'] }}">
                    {{ $content['gallery']['description'] }}
                </p>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 scale-in">
                @foreach($galleryImages as $img)
                    <img
                        src="{{ $img }}"
                        class="{{ $theme['media']['image'] }} {{ $theme['media']['image_hover'] }} h-64 w-full">
                @endforeach
            </div>

        </div>
    </section>

    {{-- =====================================================
        ENGAGEMENT PATHS
    ====================================================== --}}
    <section class="{{ $theme['layout']['section_padding'] }} {{ $theme['backgrounds']['section'] }}">

        <div class="{{ $theme['layout']['container'] }} space-y-20">

            <div class="text-center space-y-5 fade-up">
                <h2 class="text-3xl {{ $theme['text']['heading_secondary'] }}">
                    Ways to Engage
                </h2>

                <div class="{{ $theme['decorators']['accent_line'] }}"></div>

                <p class="{{ $theme['text']['body_secondary'] }}">
                    Choose how you want to be part of the journey
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($content['engagements'] as $item)
                    <div class="{{ $theme['cards']['feature'] }} p-7 fade-up">
                        <h3 class="text-lg {{ $theme['text']['heading_secondary'] }}">
                            {{ $item['title'] }}
                        </h3>

                        <p class="mt-3 {{ $theme['text']['body_secondary'] }}">
                            {{ $item['description'] }}
                        </p>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    {{-- =====================================================
        OFFICIAL PRESENCE
    ====================================================== --}}

</div>

@endsection

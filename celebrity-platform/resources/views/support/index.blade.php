@extends('layouts.guest')

@section('title', 'Support')

@php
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

    $heroImages = load_images($content['hero']['images_path']);
@endphp

@section('content')

{{-- =====================================================
    HERO — CONSISTENT, READABLE, CONTROLLED HEIGHT
====================================================== --}}
<section class="relative overflow-hidden h-[45vh] md:h-[50vh] flex items-center">

    {{-- Background Image --}}
    @if(count($heroImages))
        <div class="absolute inset-0">
            <img
                src="{{ $heroImages[0] }}"
                class="w-full h-full object-cover">
        </div>
    @endif

    {{-- Dark base (structure) --}}
<div class="absolute inset-0 bg-black/60"></div>

{{-- Gradient (visual control) --}}
<div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/20 to-black/65"></div>

    {{-- Content --}}
    <div class="relative z-10 w-full">
        <div class="{{ $theme['layout']['container'] }} text-center space-y-6">

            <p class="{{ $theme['text']['eyebrow'] }} text-white/80">
                SUPPORT THE MISSION
            </p>

            <h1 class="text-4xl md:text-5xl font-extrabold text-white">
                Choose How You Want to Support
            </h1>

            <p class="max-w-2xl mx-auto text-lg text-white/90">
                Support can take many forms — direct contributions, symbolic gifts,
                recurring commitments, or official merchandise.
                All verified support is transparently recorded and publicly acknowledged.
            </p>

            <div class="{{ $theme['decorators']['accent_line'] }} mx-auto"></div>

        </div>
    </div>

</section>

{{-- =====================================================
    MAIN CONTENT
====================================================== --}}
<div class="{{ $theme['layout']['container'] }} {{ $theme['layout']['section_padding'] }} space-y-24">

    <!-- =========================
        SUPPORT OPTIONS
    ========================== -->
    <section class="grid gap-8 md:grid-cols-2 lg:grid-cols-4">

        <!-- Donate -->
        <div class="{{ $theme['cards']['feature'] }} p-8 text-center {{ $theme['colors']['glow_hover'] }}">
            <h3 class="text-2xl {{ $theme['text']['heading_secondary'] }}">
                Donate
            </h3>

            <p class="mt-4 {{ $theme['text']['body_secondary'] }}">
                Make a direct financial contribution to support campaigns
                and initiatives.
            </p>

            <div class="mt-6 space-y-2">
                <a href="{{ route('public.donation.index') }}"
                   class="{{ $theme['buttons']['primary'] }} w-full justify-center">
                    Make a Donation
                </a>

                <a href="{{ route('support.feed') }}"
                   class="block text-sm {{ $theme['text']['caption'] }} hover:underline">
                    View recent donations
                </a>
            </div>
        </div>

        <!-- Gift -->
        <div class="{{ $theme['cards']['feature'] }} p-8 text-center {{ $theme['colors']['glow_hover'] }}">
            <h3 class="text-2xl {{ $theme['text']['heading_secondary'] }}">
                Send a Gift
            </h3>

            <p class="mt-4 {{ $theme['text']['body_secondary'] }}">
                Share a symbolic public gift with a message of support.
                Gifts appear publicly once verified.
            </p>

            <div class="mt-6 space-y-2">
                <a href="{{ route('public.gift.index') }}"
                   class="{{ $theme['buttons']['primary'] }} w-full justify-center">
                    Send a Gift
                </a>

                <a href="{{ route('support.feed') }}"
                   class="block text-sm {{ $theme['text']['caption'] }} hover:underline">
                    View public gifts
                </a>
            </div>
        </div>

        <!-- Subscribe -->
        <div class="{{ $theme['cards']['feature'] }} p-8 text-center {{ $theme['colors']['glow_hover'] }}">
            <h3 class="text-2xl {{ $theme['text']['heading_secondary'] }}">
                Subscribe
            </h3>

            <p class="mt-4 {{ $theme['text']['body_secondary'] }}">
                Commit ongoing monthly or yearly support to sustain
                long-term work.
            </p>

            <div class="mt-6 space-y-2">
                <a href="{{ route('subscription.index') }}"
                   class="{{ $theme['buttons']['accent'] }} w-full justify-center">
                    Start Subscription
                </a>

                <span class="block text-sm {{ $theme['text']['caption'] }}">
                    Activation begins after verification
                </span>
            </div>
        </div>

        <!-- Merch -->
        <div class="{{ $theme['cards']['interactive'] }} p-8 text-center {{ $theme['colors']['glow_hover'] }}">
            <h3 class="text-2xl {{ $theme['text']['heading_secondary'] }}">
                Support via Merch
            </h3>

            <p class="{{ $theme['text']['body_secondary'] }} mt-4">
                Purchase official merchandise to support the mission
                while receiving something tangible.
            </p>

            <div class="mt-6 space-y-2">
                <a href="{{ route('public.merch') }}"
                   class="{{ $theme['buttons']['secondary'] }} w-full justify-center">
                    View Merchandise
                </a>

                <span class="block text-sm {{ $theme['text']['caption'] }}">
                    Official & verified items only
                </span>
            </div>
        </div>

    </section>

    <!-- =========================
        TRANSPARENCY
    ========================== -->
    <section class="{{ $theme['backgrounds']['soft'] }} rounded-3xl p-12 text-center space-y-6">
        <h2 class="text-3xl {{ $theme['text']['heading_secondary'] }}">
            Transparency & Verification
        </h2>

        <p class="max-w-3xl mx-auto {{ $theme['text']['body_secondary'] }}">
            All support actions are reviewed and verified.
            Verified contributions appear publicly in the community feed,
            ensuring accountability and trust.
        </p>

        <a href="{{ route('support.feed') }}"
           class="{{ $theme['buttons']['secondary'] }}">
            View Community Support
        </a>
    </section>

</div>

@endsection

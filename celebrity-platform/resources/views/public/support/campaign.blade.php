@extends('layouts.guest')

@section('title', $campaign->title . ' — Support')

@php
    $theme = config('theme');
    use Illuminate\Support\Facades\Storage;

    $heroImageUrl = $campaign->hero_image_path ? Storage::url($campaign->hero_image_path) : null;
    $isHeroMp4 = $campaign->hero_video_url && preg_match('/\.mp4(\?.*)?$/i', $campaign->hero_video_url);

    $media = $campaign->media->sortByDesc('is_featured')->values();

    // Progress math (safe)
    $goal = (float) ($campaign->goal_amount ?? 0);
    $raised = (float) (
        $campaign->donations()->where('status','verified')->sum('amount') +
        $campaign->gifts()->where('status','verified')->sum('amount') +
        $campaign->subscriptions()->where('status','active')->sum('amount')
    );
    $percent = $goal > 0 ? min(100, round(($raised / $goal) * 100)) : 0;
@endphp

@section('content')

{{-- =========================
   HERO
========================= --}}
<section class="relative overflow-hidden h-[45vh] md:h-[50vh] flex items-center">

    @if($campaign->hero_media_type === 'image' && $heroImageUrl)
        <img src="{{ $heroImageUrl }}" class="absolute inset-0 w-full h-full object-cover">
    @elseif($campaign->hero_media_type === 'video' && $campaign->hero_video_url)
        @if($isHeroMp4)
            <video class="absolute inset-0 w-full h-full object-cover" autoplay muted loop playsinline controls>
                <source src="{{ $campaign->hero_video_url }}" type="video/mp4">
            </video>
        @else
            <iframe src="{{ $campaign->hero_video_url }}" class="absolute inset-0 w-full h-full" allowfullscreen></iframe>
        @endif
    @endif

    <div class="absolute inset-0 bg-black/60"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-black/40 via-black/30 to-black/70"></div>

    <div class="relative z-10 w-full">
        <div class="{{ $theme['layout']['container'] }} text-center space-y-6">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white">
                {{ $campaign->title }}
            </h1>

            @if($campaign->hero_tagline)
                <p class="text-lg text-white/90 max-w-2xl mx-auto">
                    {{ $campaign->hero_tagline }}
                </p>
            @endif

            <div class="flex flex-wrap justify-center gap-4 pt-4">
                <a href="{{ route('public.donation.index') }}?campaign_id={{ $campaign->id }}"
                   class="{{ $theme['buttons']['primary'] }}">
                    Donate Now
                </a>

                <a href="{{ route('register') }}"
                   class="{{ $theme['buttons']['secondary'] }}">
                    Become a Supporter
                </a>
            </div>
        </div>
    </div>

</section>

{{-- =========================
   STORY + GALLERY
========================= --}}
<section class="{{ $theme['layout']['section_padding'] }}">
<div class="{{ $theme['layout']['container'] }} max-w-4xl space-y-14">

    @if($campaign->problem_body)
        <div class="space-y-4">
            <h2 class="{{ $theme['text']['heading_secondary'] }}">The Story</h2>
            <p class="{{ $theme['text']['body_primary'] }}">
                {{ $campaign->problem_body }}
            </p>
        </div>
    @endif

    {{-- =========================
       GALLERY (POLISHED)
    ========================= --}}
    @if($media->count())
    <div x-data="{ open:false, src:null, type:null }" class="space-y-6">

        <h2 class="{{ $theme['text']['heading_secondary'] }}">Gallery</h2>

        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
            @foreach($media as $m)
                @if($m->type === 'image')
                    <button
                        @click="open=true; src='{{ Storage::url($m->path_or_url) }}'; type='image'"
                        class="group relative overflow-hidden rounded-2xl border focus:outline-none">

                        <img src="{{ Storage::url($m->path_or_url) }}"
                             class="w-full h-48 md:h-56 object-cover transition group-hover:scale-105">

                        @if($m->is_featured)
                            <span class="absolute top-2 left-2 text-xs bg-black/70 text-white px-2 py-1 rounded">
                                FEATURED
                            </span>
                        @endif
                    </button>
                @endif
            @endforeach
        </div>

        <div class="space-y-6">
            @foreach($media as $m)
                @if($m->type === 'video')
                    @php $isMp4 = preg_match('/\.mp4(\?.*)?$/i', $m->path_or_url); @endphp
                    <div class="aspect-video rounded-2xl overflow-hidden border">
                        @if($isMp4)
                            <video class="w-full h-full object-cover" controls>
                                <source src="{{ $m->path_or_url }}" type="video/mp4">
                            </video>
                        @else
                            <iframe src="{{ $m->path_or_url }}" class="w-full h-full" allowfullscreen></iframe>
                        @endif
                    </div>
                @endif
            @endforeach
        </div>

        <div x-show="open" x-transition
             class="fixed inset-0 z-50 bg-black/90 flex items-center justify-center p-6">
            <button @click="open=false"
                    class="absolute top-6 right-6 text-white text-2xl">&times;</button>
            <template x-if="type === 'image'">
                <img :src="src" class="max-h-[90vh] rounded-xl">
            </template>
        </div>

    </div>
    @endif

    {{-- =========================
       CELEBRITY MESSAGE
    ========================= --}}
    @if($campaign->celebrity_message)
        <div class="{{ $theme['cards']['feature'] }} p-6 space-y-4">
            <h3 class="{{ $theme['text']['heading_secondary'] }}">
                From {{ config('celebrity.display_name', config('app.name')) }}
            </h3>
            <p class="{{ $theme['text']['body_primary'] }}">
                {{ $campaign->celebrity_message }}
            </p>
            @if($campaign->celebrity_video_url)
                @php $isMp4C = preg_match('/\.mp4(\?.*)?$/i', $campaign->celebrity_video_url); @endphp
                <div class="aspect-video rounded-2xl overflow-hidden border">
                    @if($isMp4C)
                        <video class="w-full h-full object-cover" controls>
                            <source src="{{ $campaign->celebrity_video_url }}" type="video/mp4">
                        </video>
                    @else
                        <iframe src="{{ $campaign->celebrity_video_url }}" class="w-full h-full" allowfullscreen></iframe>
                    @endif
                </div>
            @endif
        </div>
    @endif

</div>
</section>

{{-- =========================
   IMPACTS (UPGRADED)
========================= --}}
@if($campaign->impacts->count())
<section class="{{ $theme['layout']['section_padding'] }} bg-slate-50">
<div class="{{ $theme['layout']['container'] }} space-y-12">

    <div class="text-center space-y-4">
        <h2 class="{{ $theme['text']['heading_secondary'] }}">Your Impact</h2>
        @if($goal > 0)
            <div class="max-w-xl mx-auto">
                <div class="flex justify-between text-sm text-slate-600 mb-1">
                    <span>Raised</span>
                    <span>{{ $percent }}%</span>
                </div>
                <div class="h-3 rounded-full bg-slate-200 overflow-hidden">
                    <div class="h-full bg-indigo-600 transition-all"
                         style="width: {{ $percent }}%"></div>
                </div>
            </div>
        @endif
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        @foreach($campaign->impacts as $impact)
            <div class="{{ $theme['cards']['interactive'] }} p-6 text-center space-y-4
                        transition transform hover:-translate-y-1 hover:shadow-lg">

                <p class="text-2xl font-extrabold text-indigo-700">
                    {{ $impact->currency }} {{ number_format($impact->amount, 0) }}
                </p>

                <p class="{{ $theme['text']['body_secondary'] }}">
                    {{ $impact->label }}
                </p>

                <a href="{{ route('public.donation.index') }}?campaign_id={{ $campaign->id }}&amount={{ $impact->amount }}"
                   class="{{ $theme['buttons']['secondary'] }} inline-block">
                    Fund this impact
                </a>
            </div>
        @endforeach
    </div>

</div>
</section>
@endif

{{-- =========================
   VERIFIED SUPPORT
========================= --}}
<section class="{{ $theme['layout']['section_padding'] }}">
<div class="{{ $theme['layout']['container'] }} max-w-3xl space-y-6">

    <h2 class="{{ $theme['text']['heading_secondary'] }} text-center">
        Verified Support
    </h2>

    @forelse($transactions as $tx)
        <div class="{{ $theme['cards']['interactive'] }} p-5">
            @include('public.support.partials.transaction-details', ['tx' => $tx])
        </div>
    @empty
        <p class="text-center {{ $theme['text']['body_secondary'] }}">
            No verified support yet.
        </p>
    @endforelse

</div>
</section>

{{-- =========================
   UPDATES
========================= --}}
@if($campaign->updates->count())
<section class="{{ $theme['layout']['section_padding'] }} bg-slate-50">
<div class="{{ $theme['layout']['container'] }} max-w-3xl space-y-8">

    <h2 class="{{ $theme['text']['heading_secondary'] }} text-center">
        Campaign Updates
    </h2>

    @foreach($campaign->updates as $update)
        <div class="{{ $theme['cards']['feature'] }} p-6 space-y-3">
            <p class="font-semibold">{{ $update->title }}</p>
            <p class="{{ $theme['text']['body_secondary'] }}">{{ $update->body }}</p>

            @if($update->media_type === 'image' && $update->image_path)
                <img src="{{ Storage::url($update->image_path) }}" class="rounded-2xl border">
            @elseif($update->media_type === 'video' && $update->video_url)
                @php $isMp4U = preg_match('/\.mp4(\?.*)?$/i', $update->video_url); @endphp
                <div class="aspect-video rounded-2xl overflow-hidden border">
                    @if($isMp4U)
                        <video class="w-full h-full object-cover" controls>
                            <source src="{{ $update->video_url }}" type="video/mp4">
                        </video>
                    @else
                        <iframe src="{{ $update->video_url }}" class="w-full h-full" allowfullscreen></iframe>
                    @endif
                </div>
            @endif
        </div>
    @endforeach

</div>
</section>
@endif

@endsection

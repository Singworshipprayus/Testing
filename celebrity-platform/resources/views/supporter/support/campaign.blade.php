@extends('layouts.supporter')

@section('title', $campaign->title . ' — Campaign')

@php
    $theme = config('theme');
    use Illuminate\Support\Facades\Storage;

    $heroImageUrl = $campaign->hero_image_path ? Storage::url($campaign->hero_image_path) : null;
    $isMp4 = $campaign->hero_video_url && preg_match('/\.mp4(\?.*)?$/i', $campaign->hero_video_url);
@endphp

@section('content')

<section class="relative overflow-hidden h-[45vh] md:h-[50vh] flex items-center">

    @if($campaign->hero_media_type === 'image' && $heroImageUrl)
        <img src="{{ $heroImageUrl }}" class="absolute inset-0 w-full h-full object-cover">
    @elseif($campaign->hero_media_type === 'video' && $campaign->hero_video_url)
        @if($isMp4)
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

@php
    $userDonations = $campaign->donations->where('user_id', auth()->id())->where('status','verified');
    $userSubscription = $campaign->subscriptions->where('user_id', auth()->id())->first();
@endphp

<section class="{{ $theme['layout']['section_padding'] }}">
<div class="{{ $theme['layout']['container'] }} max-w-3xl">

    <div class="{{ $theme['cards']['feature'] }} p-6 space-y-3 text-center">
        <h3 class="{{ $theme['text']['heading_secondary'] }}">
            Your Support Status
        </h3>

        @if($userDonations->count())
            <p class="{{ $theme['text']['body_secondary'] }}">
                You’ve made <strong>{{ $userDonations->count() }}</strong> verified donation(s) to this campaign.
            </p>
        @else
            <p class="{{ $theme['text']['body_secondary'] }}">
                You haven’t supported this campaign yet.
            </p>
        @endif

        @if($userSubscription)
            <p class="text-green-600 font-medium">
                Active {{ ucfirst($userSubscription->interval) }} subscription
            </p>
        @endif
    </div>

</div>
</section>

            <div class="flex flex-wrap justify-center gap-4 pt-4">
                <a href="{{ route('supporter.donation.index') }}?campaign_id={{ $campaign->id }}"
                   class="{{ $theme['buttons']['primary'] }}">
                    Donate Now
                </a>

                <a href="{{ route('supporter.support-transactions.index') }}"
                   class="{{ $theme['buttons']['secondary'] }}">
                    My Support History
                </a>
            </div>
        </div>
    </div>

</section>

<section class="{{ $theme['layout']['section_padding'] }}">
<div class="{{ $theme['layout']['container'] }} max-w-4xl space-y-12">

    @if($campaign->problem_body)
        <div class="space-y-4">
            <h2 class="{{ $theme['text']['heading_secondary'] }}">The Story</h2>
            <p class="{{ $theme['text']['body_primary'] }}">
                {{ $campaign->problem_body }}
            </p>
        </div>
    @endif

    @if($campaign->media()->count())
        <div class="space-y-4">
            <h2 class="{{ $theme['text']['heading_secondary'] }}">Gallery</h2>

            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                @foreach($campaign->media as $m)
                    @if($m->type === 'image')
                        <img
                            src="{{ Storage::url($m->path_or_url) }}"
                            class="rounded-2xl border object-cover w-full h-48 md:h-56">
                    @endif
                @endforeach
            </div>

            <div class="space-y-3">
                @foreach($campaign->media as $m)
                    @if($m->type === 'video')
                        <div class="aspect-video rounded-2xl overflow-hidden border">
                            @php $isMp4Media = preg_match('/\.mp4(\?.*)?$/i', $m->path_or_url); @endphp
                            @if($isMp4Media)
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
        </div>
    @endif

    @if($campaign->celebrity_message)
        <div class="{{ $theme['cards']['feature'] }} p-6 space-y-4">
            <h3 class="{{ $theme['text']['heading_secondary'] }}">Message</h3>
            <p class="{{ $theme['text']['body_primary'] }}">
                {{ $campaign->celebrity_message }}
            </p>

            @if($campaign->celebrity_video_url)
                <div class="aspect-video rounded-2xl overflow-hidden border">
                    @php $isMp4C = preg_match('/\.mp4(\?.*)?$/i', $campaign->celebrity_video_url); @endphp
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

<section class="{{ $theme['layout']['section_padding'] }} bg-slate-50">
<div class="{{ $theme['layout']['container'] }} max-w-3xl space-y-6">

    <h2 class="{{ $theme['text']['heading_secondary'] }} text-center">Verified Support</h2>

    @forelse($transactions as $tx)
        <div class="{{ $theme['cards']['interactive'] }} p-5">
            @include('public.support.partials.transaction-details', ['tx' => $tx])
        </div>
    @empty
        <p class="text-center {{ $theme['text']['body_secondary'] }}">No verified support yet.</p>
    @endforelse

</div>
</section>

@if($campaign->updates->count())
<section class="{{ $theme['layout']['section_padding'] }}">
<div class="{{ $theme['layout']['container'] }} max-w-3xl space-y-8">

    <h2 class="{{ $theme['text']['heading_secondary'] }} text-center">Campaign Updates</h2>

    @foreach($campaign->updates as $update)
        <div class="{{ $theme['cards']['feature'] }} p-6 space-y-3">
            <p class="font-semibold">{{ $update->title }}</p>
            <p class="{{ $theme['text']['body_secondary'] }}">{{ $update->body }}</p>

            @if($update->media_type === 'image' && $update->image_path)
                <img src="{{ Storage::url($update->image_path) }}" class="rounded-2xl border">
            @elseif($update->media_type === 'video' && $update->video_url)
                <div class="aspect-video rounded-2xl overflow-hidden border">
                    @php $isMp4U = preg_match('/\.mp4(\?.*)?$/i', $update->video_url); @endphp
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

<div class="text-center pb-16">
    <a href="{{ route('supporter.support.feed') }}" class="{{ $theme['text']['accent'] }}">
        ← Back to community feed
    </a>
</div>

@endsection

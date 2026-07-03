@extends('layouts.admin')

@section('title', 'Campaigns')

@php
    use Illuminate\Support\Facades\Storage;
    use App\Models\SupportTransaction;
@endphp

@section('content')

<div class="space-y-8">

    {{-- FLASH --}}
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 text-sm">
            {{ session('error') }}
        </div>
    @endif

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-slate-800">Campaigns</h1>

        <a href="{{ route('admin.campaigns.create') }}"
           class="bg-slate-900 text-white px-4 py-2 rounded-lg text-sm hover:bg-slate-800">
            New Campaign
        </a>
    </div>

    {{-- CAMPAIGN CARDS --}}
    <div class="space-y-6">

        @forelse($campaigns as $campaign)

        @php
            $goal = (float) ($campaign->goal_amount ?? 0);

            $raised = $raised = SupportTransaction::verified()
    ->forCampaign($campaign->id)
    ->sum('amount');

            $percent = $goal > 0 ? min(100, round(($raised / $goal) * 100)) : 0;

            $hasHeroImage = !empty($campaign->hero_image_path);
$isVideoHero  = $campaign->hero_media_type === 'video';
            $mediaCount   = $campaign->media()->count();
        @endphp

        <div class="bg-white border rounded-2xl shadow-sm overflow-hidden">

            {{-- TOP --}}
            <div class="flex gap-4 p-4 items-start">

                {{-- HERO THUMB --}}
                <div class="w-28 h-20 rounded-xl overflow-hidden bg-slate-100 flex-shrink-0 border relative">

    @if($hasHeroImage)
        <img
            src="{{ Storage::url($campaign->hero_image_path) }}"
            class="w-full h-full object-cover"
            alt="Campaign hero">
    @else
        <div class="w-full h-full flex items-center justify-center text-[11px] text-slate-400 uppercase tracking-wide">
            No Hero
        </div>
    @endif

    @if($isVideoHero)
        <span class="absolute bottom-1 right-1 text-[10px] bg-black/70 text-white px-1.5 py-0.5 rounded">
            VIDEO
        </span>
    @endif
</div>

                {{-- INFO --}}
                <div class="flex-1 space-y-1">

                    <div class="flex items-center gap-2">
                        <h2 class="font-semibold text-slate-800">
                            {{ $campaign->title }}
                        </h2>

                        <span class="text-xs px-2 py-0.5 rounded-full font-medium
                            {{ $campaign->is_active
                                ? 'bg-emerald-100 text-emerald-800'
                                : 'bg-slate-200 text-slate-600' }}">
                            {{ $campaign->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    <p class="text-xs text-slate-500">
                        Slug: {{ $campaign->slug }} · Created {{ $campaign->created_at->diffForHumans() }}
                    </p>

                    <div class="flex items-center gap-4 text-xs text-slate-500 pt-1">
                        <span>Hero: {{ $hasHeroImage || $isVideoHero ? 'Yes' : 'No' }}</span>
                        <span>Gallery: {{ $mediaCount }}</span>
                        <span>Updates: {{ $campaign->updates()->count() }}</span>
                    </div>

                </div>
            </div>

            {{-- PROGRESS --}}
            <div class="px-4 pb-4 space-y-2">

                <div class="flex justify-between text-xs text-slate-600">
                    <span>
                        {{ number_format($raised, 2) }} / {{ number_format($goal, 2) }} {{ $campaign->currency }}
                    </span>
                    <span class="font-semibold">{{ $percent }}%</span>
                </div>

                <div class="w-full bg-slate-200 rounded-full h-2 overflow-hidden">
                    <div class="h-2 rounded-full transition-all
                        {{ $percent >= 100 ? 'bg-emerald-600' : 'bg-indigo-600' }}"
                        style="width: {{ $percent }}%">
                    </div>
                </div>

            </div>

            {{-- ACTIONS --}}
            <div class="border-t bg-slate-50 px-4 py-3 flex flex-wrap gap-3">

                <a href="{{ route('admin.campaigns.edit', $campaign) }}"
                   class="px-4 py-2 text-sm rounded-lg bg-indigo-600 text-white hover:bg-indigo-500">
                    Edit
                </a>

                <form method="POST"
                      action="{{ route('admin.campaigns.toggle', $campaign) }}">
                    @csrf
                    @method('PATCH')
                    <button class="px-4 py-2 text-sm rounded-lg bg-slate-700 text-white hover:bg-slate-600">
                        {{ $campaign->is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                </form>

                <form method="POST"
                      action="{{ route('admin.campaigns.destroy', $campaign) }}"
                      onsubmit="return confirm('Delete this campaign permanently?')">
                    @csrf
                    @method('DELETE')
                    <button class="px-4 py-2 text-sm rounded-lg bg-red-600 text-white hover:bg-red-500">
                        Delete
                    </button>
                </form>

            </div>

        </div>

        @empty
            <p class="text-center text-slate-500 py-16">
                No campaigns created yet.
            </p>
        @endforelse

    </div>

</div>

@endsection

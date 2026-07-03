@php
    use Illuminate\Support\Facades\Storage;

    $theme = config('theme');

    $campaign =
        $tx->donation?->campaign ??
        $tx->gift?->campaign ??
        $tx->subscription?->campaign ??
        null;

    $hero = $campaign?->hero_image_path
        ? Storage::url($campaign->hero_image_path)
        : null;

    $verified = $tx->status === 'verified';
@endphp

<div class="space-y-5">

    {{-- =========================
       CAMPAIGN CONTEXT (PUBLIC)
    ========================= --}}
    @if($campaign)
        <div class="flex items-center gap-4">

            @if($hero)
                <img
                    src="{{ $hero }}"
                    class="w-14 h-14 rounded-xl object-cover border flex-shrink-0"
                    alt=""
                >
            @endif

            <div class="min-w-0 space-y-1">

                <p class="{{ $theme['text']['caption'] }} uppercase tracking-wide flex items-center gap-2">
                    Campaign
                    @if($verified)
                        <span class="text-[11px] bg-emerald-100 text-emerald-700 px-2 py-0.5 rounded-full">
                            Verified
                        </span>
                    @endif
                </p>

                <a
                    href="{{ route('campaign.show', $campaign) }}"
                    class="block font-semibold text-slate-900 leading-tight hover:underline truncate"
                >
                    {{ $campaign->title }}
                </a>

                <a
                    href="{{ route('campaign.show', $campaign) }}"
                    class="text-sm {{ $theme['text']['accent'] }} font-medium inline-flex items-center gap-1"
                >
                    View campaign →
                </a>

            </div>
        </div>
    @endif

    {{-- =========================
       PUBLIC SUPPORT SNAPSHOT
    ========================= --}}
    <div class="{{ $theme['backgrounds']['soft'] }} rounded-xl p-4 space-y-4">

        {{-- META --}}
        <div class="flex items-center justify-between text-xs text-slate-500">
            <span class="uppercase tracking-wide">
                {{ ucfirst($tx->support_type) }}
            </span>
            <span>
                {{ $tx->created_at->toDayDateTimeString() }}
            </span>
        </div>

        {{-- AMOUNT --}}
        <div class="text-2xl font-extrabold text-slate-900">
            {{ $tx->currency }}
            {{ number_format($tx->amount, 2) }}
        </div>

        {{-- DONOR (PUBLIC ONLY WHEN ALLOWED) --}}
        @if($tx->donation && $tx->donation->donor_name)
            <p class="text-sm text-slate-600">
                Donor:
                <span class="font-medium text-slate-800">
                    {{ $tx->donation->donor_name }}
                </span>
            </p>
        @endif

        {{-- GIFT MESSAGE (PUBLIC VISIBILITY ONLY) --}}
        @if($tx->gift && $tx->gift->visibility === 'public')
            <div class="space-y-2">

                <p class="text-sm text-slate-600">
                    From
                    <span class="font-medium text-slate-800">
                        {{ $tx->gift->donor_name }}
                    </span>
                </p>

                @if($tx->gift->message)
                    <blockquote class="italic text-slate-700 border-l-2 pl-3">
                        “{{ $tx->gift->message }}”
                    </blockquote>
                @endif

            </div>
        @endif

        {{-- SUBSCRIPTION META (PUBLIC SAFE) --}}
        @if($tx->subscription)
            <p class="text-sm text-slate-600">
                Subscription:
                <span class="font-medium">
                    {{ ucfirst($tx->subscription->interval) }}
                </span>
            </p>
        @endif

    </div>

</div>

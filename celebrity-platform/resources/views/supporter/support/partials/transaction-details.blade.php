@php
    use Illuminate\Support\Facades\Storage;

    $theme = config('theme');

    $campaign =
        $tx->donation?->campaign ??
        $tx->subscription?->campaign ??
        null;

    $hero = $campaign?->hero_image_path
        ? Storage::url($campaign->hero_image_path)
        : null;

    $verified = $tx->status === 'verified';
@endphp

<div class="space-y-5">

    {{-- =========================
       CAMPAIGN CONTEXT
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
                    href="{{ route('supporter.campaign.show', $campaign) }}"
                    class="block font-semibold text-slate-900 leading-tight hover:underline truncate"
                >
                    {{ $campaign->title }}
                </a>

                <a
                    href="{{ route('supporter.campaign.show', $campaign) }}"
                    class="text-sm {{ $theme['text']['accent'] }} font-medium inline-flex items-center gap-1"
                >
                    View full campaign →
                </a>

            </div>
        </div>
    @endif

    {{-- =========================
       SUPPORT DETAILS
    ========================= --}}
    <div class="{{ $theme['backgrounds']['soft'] }} rounded-xl p-4 space-y-4">

        {{-- HEADER --}}
        <div class="flex items-center justify-between text-xs text-slate-500">
            <span class="uppercase tracking-wide">
                {{ ucfirst($tx->support_type) }}
            </span>
            <span>
                {{ $tx->created_at->toDayDateTimeString() }}
            </span>
        </div>

        {{-- AMOUNT --}}
        <div class="flex items-baseline gap-2">
            <span class="text-2xl font-extrabold text-slate-900">
                {{ $tx->currency }}
                {{ number_format($tx->amount, 2) }}
            </span>
        </div>

        {{-- STATUS --}}
        <div class="flex items-center gap-2 text-sm">
            <span class="font-medium text-slate-700">Status:</span>

            @if($verified)
                <span class="text-emerald-700 font-semibold">
                    Verified
                </span>
            @else
                <span class="text-amber-600 font-medium">
                    Pending verification
                </span>
            @endif
        </div>

        {{-- SUBSCRIPTION META --}}
        @if($tx->subscription)
            <div class="text-sm text-slate-600">
                Interval:
                <span class="font-medium">
                    {{ ucfirst($tx->subscription->interval) }}
                </span>
            </div>
        @endif

        {{-- PAYMENT PROOF --}}
        <div class="pt-3 border-t text-xs text-slate-500 space-y-1">

            <div>
                <span class="font-medium text-slate-600">Payment method:</span>
                {{ $tx->paymentMethod?->name ?? '—' }}
            </div>

            <div>
                <span class="font-medium text-slate-600">Reference:</span>
                {{ $tx->reference ?? '—' }}
            </div>

        </div>

    </div>

</div>

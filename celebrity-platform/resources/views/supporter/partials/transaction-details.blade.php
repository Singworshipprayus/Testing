@php
    $theme = config('theme');
@endphp

<div class="space-y-6">

    {{-- DONATION --}}
    @if($tx->donation)
        <div class="{{ $theme['cards']['soft'] }} p-5 space-y-3">
            <p class="{{ $theme['text']['caption'] }} uppercase tracking-wide">Donation</p>

            <p class="{{ $theme['text']['heading_secondary'] }}">
                {{ $tx->currency }} {{ number_format($tx->amount, 2) }}
            </p>

            <p class="{{ $theme['text']['body_secondary'] }}">
                Supported by
                <span class="font-medium">{{ $tx->donation->donor_name }}</span>
            </p>

            @if($tx->donation->campaign)
                <p class="{{ $theme['text']['body_secondary'] }}">
                    Campaign:
                    <a href="{{ route('support.feed.campaign', $tx->donation->campaign) }}"
                       class="{{ $theme['text']['accent'] }} hover:underline">
                        {{ $tx->donation->campaign->title }}
                    </a>
                </p>
            @endif

            <p class="{{ $theme['text']['caption'] }}">
                Donated on {{ $tx->created_at->toDayDateTimeString() }}
            </p>
        </div>
    @endif

    {{-- GIFT --}}
    @if($tx->gift && $tx->gift->visibility === 'public')
        <div class="{{ $theme['cards']['soft'] }} p-5 space-y-3">

            <p class="{{ $theme['text']['caption'] }} uppercase tracking-wide">Gift</p>

            <p class="text-2xl">
                {{ $tx->gift->emoji ?: '🎁' }}
            </p>

            <p class="{{ $theme['text']['body_secondary'] }}">
                Gifted by
                <span class="font-medium">{{ $tx->gift->donor_name }}</span>
            </p>

            @if($tx->gift->message)
                <p class="{{ $theme['text']['body_primary'] }} italic">
                    “{{ $tx->gift->message }}”
                </p>
            @endif

            @if($tx->gift->campaign)
                <p class="{{ $theme['text']['body_secondary'] }}">
                    Campaign:
                    <a href="{{ route('support.feed.campaign', $tx->gift->campaign) }}"
                       class="{{ $theme['text']['accent'] }} hover:underline">
                        {{ $tx->gift->campaign->title }}
                    </a>
                </p>
            @endif

            <p class="{{ $theme['text']['caption'] }}">
                Shared on {{ $tx->created_at->toDayDateTimeString() }}
            </p>
        </div>
    @endif

    {{-- MERCH --}}
    @if($tx->merchOrder && $tx->merchOrder->merchItem)
        <div class="{{ $theme['cards']['soft'] }} p-5 space-y-3">

            <p class="{{ $theme['text']['caption'] }} uppercase tracking-wide">
                Merchandise Purchase
            </p>

            <p class="{{ $theme['text']['heading_secondary'] }}">
                {{ $tx->merchOrder->merchItem->name }}
            </p>

            <p class="{{ $theme['text']['body_secondary'] }}">
                Purchased by
                <span class="font-medium">
                    {{ $tx->merchOrder->delivery_meta['buyer_name'] ?? 'Guest' }}
                </span>
            </p>

            <p class="{{ $theme['text']['body_secondary'] }}">
                {{ $tx->currency }} {{ number_format($tx->amount, 2) }}
            </p>

            <p class="{{ $theme['text']['caption'] }}">
                Purchased on {{ $tx->created_at->toDayDateTimeString() }}
            </p>

        </div>
    @endif

</div>

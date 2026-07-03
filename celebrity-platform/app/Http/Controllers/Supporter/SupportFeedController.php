<?php

namespace App\Http\Controllers\Supporter;

use App\Http\Controllers\Controller;
use App\Models\SupportTransaction;
use App\Models\Campaign;

class SupportFeedController extends Controller
{
    /**
     * Supporter feed (all verified activity by this supporter)
     */
    public function index()
    {
        return view('supporter.support.feed', [
            'transactions' => SupportTransaction::verified()
                ->with([
                    'donation.campaign',
                    'gift.campaign',
                    'subscription.campaign',
                    'merchOrder.merchItem',
                ])
                ->latest()
                ->paginate(10),
        ]);
    }

    /**
     * Supporter feed scoped to a campaign
     */
    public function campaign(Campaign $campaign)
    {
        return view('supporter.support.campaign', [
            'campaign' => $campaign,
            'transactions' => SupportTransaction::verified()
                ->with([
                    'donation.campaign',
                    'gift.campaign',
                    'subscription.campaign',
                    'merchOrder.merchItem',
                ])
                ->where(function ($q) use ($campaign) {
                    $q->whereHas('donation', fn ($q) => $q->where('campaign_id', $campaign->id))
                      ->orWhereHas('gift', fn ($q) => $q->where('campaign_id', $campaign->id))
                      ->orWhereHas('subscription', fn ($q) => $q->where('campaign_id', $campaign->id));
                })
                ->latest()
                ->paginate(10),
        ]);
    }

    /**
     * Supporter gifts feed
     */
    public function gifts()
    {
        return view('supporter.support.gifts', [
            'transactions' => SupportTransaction::verified()
                ->with([
                    'gift.campaign',
                ])
                ->where('support_type', 'gift')
                ->latest()
                ->paginate(10),
        ]);
    }
}

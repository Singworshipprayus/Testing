<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\SupportTransaction;
use App\Models\Campaign;
use Illuminate\Http\Request;

class SupportFeedController extends Controller
{
    /**
     * Public community feed
     */
    public function index(Request $request)
    {
        $limit = min((int) $request->get('limit', 20), 50);

        $transactions = SupportTransaction::verified()
            ->with([
                'donation.campaign',
                'gift.campaign',
                'subscription.campaign',
                'merchOrder.merchItem',
            ])
            ->where(function ($q) {
                $q->whereHas('donation', fn ($q) =>
                        $q->where('show_on_feed', true)
                  )
                  ->orWhereHas('gift', fn ($q) =>
                        $q->where('visibility', 'public')
                  )
                  ->orWhereHas('subscription') // ✅ no visibility column
                  ->orWhereHas('merchOrder');
            })
            ->latest()
            ->limit($limit)
            ->get();

        return view('public.support.feed', compact('transactions'));
    }

    /**
     * Public feed scoped to a campaign
     */
    public function campaign(Campaign $campaign, Request $request)
    {
        $limit = min((int) $request->get('limit', 20), 50);

        $transactions = SupportTransaction::verified()
            ->with([
                'donation.campaign',
                'gift.campaign',
                'subscription.campaign',
                'merchOrder.merchItem',
            ])
            ->where(function ($q) use ($campaign) {
                $q->whereHas('donation', fn ($q) =>
                        $q->where('campaign_id', $campaign->id)
                          ->where('show_on_feed', true)
                  )
                  ->orWhereHas('gift', fn ($q) =>
                        $q->where('campaign_id', $campaign->id)
                          ->where('visibility', 'public')
                  )
                  ->orWhereHas('subscription', fn ($q) =>
                        $q->where('campaign_id', $campaign->id)
                  );
            })
            ->latest()
            ->limit($limit)
            ->get();

        return view('public.support.campaign', [
            'campaign'     => $campaign,
            'transactions' => $transactions,
        ]);
    }

    /**
     * Public gifts feed
     */
    public function gifts(Request $request)
    {
        $limit = min((int) $request->get('limit', 20), 50);

        $transactions = SupportTransaction::verified()
            ->with([
                'gift.campaign',
            ])
            ->whereHas('gift', fn ($q) =>
                $q->where('visibility', 'public')
            )
            ->latest()
            ->limit($limit)
            ->get();

        return view('public.support.gifts', compact('transactions'));
    }
}

<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\SupportTransaction;
use Illuminate\Http\Request;

class CampaignController extends Controller
{
    /**
     * Canonical public campaign page
     */
    public function show(Campaign $campaign)
    {
        abort_unless($campaign->is_active, 404);

        // =========================
        // Load campaign relations
        // =========================
        $campaign->load([
            'media' => fn ($q) => $q->orderByDesc('is_featured')->orderBy('sort_order'),
            'impacts' => fn ($q) => $q->orderBy('sort_order'),
            'updates' => fn ($q) =>
                $q->whereNotNull('published_at')
                  ->orderByDesc('published_at'),
        ]);

        // =========================
        // Verified support for campaign
        // =========================
        $transactions = SupportTransaction::verified()
            ->with([
                'donation:id,support_transaction_id,campaign_id,show_on_feed',
                'gift:id,support_transaction_id,campaign_id,visibility',
                'subscription:id,support_transaction_id,campaign_id',
                'user:id,name',
            ])
            ->where(function ($q) use ($campaign) {
                $q->whereHas('donation', fn ($q) =>
                        $q->where('campaign_id', $campaign->id)
                )
                ->orWhereHas('gift', fn ($q) =>
                        $q->where('campaign_id', $campaign->id)
                )
                ->orWhereHas('subscription', fn ($q) =>
                        $q->where('campaign_id', $campaign->id)
                );
            })
            ->latest()
            ->get();

        // =========================
        // Progress calculation (CANONICAL)
        // =========================
        $raised = $transactions->sum('amount');
        $goal   = (float) ($campaign->goal_amount ?? 0);

        $progressPercent = $goal > 0
            ? min(100, round(($raised / $goal) * 100))
            : 0;

        return view('public.campaign.show', [
            'campaign'         => $campaign,
            'transactions'     => $transactions,
            'raised'           => $raised,
            'goal'             => $goal,
            'progressPercent'  => $progressPercent,
        ]);
    }
}

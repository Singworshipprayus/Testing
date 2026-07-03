<?php

namespace App\Http\Controllers\Supporter;

use App\Http\Controllers\Controller;
use App\Models\SupportTransaction;
use App\Models\Donation;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;
use App\Models\CampaignUpdate;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        return view('supporter.dashboard', [
            'totalAmount' => SupportTransaction::where('user_id', $userId)
                ->where('status', 'verified')
                ->sum('amount'),

            'donationsCount' => Donation::where('user_id', $userId)->count(),

            'activeSubscriptions' => Subscription::where('user_id', $userId)
                ->where('status', 'active')
                ->count(),

            'recentTransactions' => SupportTransaction::with([
                    'donation.campaign',
                    'gift',
                    'merchOrder.merchItem',
                    'subscription',
                ])
                ->where('user_id', $userId)
                ->latest()
                ->limit(5)
                ->get(),
        ]);
    }


public function updates()
{
    $userId = auth()->id();

    $updates = CampaignUpdate::whereHas('campaign.donations', function ($q) use ($userId) {
            $q->where('user_id', $userId)
              ->where('status', 'verified');
        })
        ->whereNotNull('published_at')
        ->orderByDesc('published_at')
        ->get();

    return view('supporter.updates.index', compact('updates'));
}
}

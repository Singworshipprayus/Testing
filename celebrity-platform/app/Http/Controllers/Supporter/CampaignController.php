<?php

namespace App\Http\Controllers\Supporter;

use App\Http\Controllers\Controller;
use App\Models\Campaign;

class CampaignController extends Controller
{
    public function show(Campaign $campaign)
    {
        $user = auth()->user();

        $userDonations = $campaign->donations()
            ->where('user_id', $user->id)
            ->where('status', 'verified')
            ->count();

        $userSubscription = $campaign->subscriptions()
            ->where('user_id', $user->id)
            ->first();

        return view('supporter.campaign.show', compact(
            'campaign',
            'userDonations',
            'userSubscription'
        ));
    }
}

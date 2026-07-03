<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignImpact;
use Illuminate\Http\Request;

class CampaignImpactController extends Controller
{
    public function store(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0',
            'label' => 'required|string|max:255',
        ]);

        $campaign->impacts()->create([
            ...$data,
            'currency' => $campaign->currency,
            'sort_order' => ($campaign->impacts()->max('sort_order') ?? 0) + 1,
        ]);

        return back()->with('success', 'Impact added.');
    }

    public function update(Request $request, CampaignImpact $impact)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:0',
            'label' => 'required|string|max:255',
        ]);

        $impact->update($data);

        return back()->with('success', 'Impact updated.');
    }

    public function destroy(CampaignImpact $impact)
    {
        $impact->delete();

        return back()->with('success', 'Impact removed.');
    }
}

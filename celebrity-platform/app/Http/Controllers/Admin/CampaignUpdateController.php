<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignUpdate;
use Illuminate\Http\Request;

class CampaignUpdateController extends Controller
{
    public function store(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'media_type' => ['nullable', 'in:,image,video'],
            'video_url' => ['nullable', 'string', 'max:2048'],
            'image' => ['nullable', 'image', 'max:8192'],
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('campaign-updates', 'public');
            $data['media_type'] = 'image';
        }

        if (! empty($data['video_url'])) {
            $data['media_type'] = 'video';
        }

        $data['campaign_id'] = $campaign->id;
        $data['sort_order'] = (int) (CampaignUpdate::where('campaign_id', $campaign->id)->max('sort_order') ?? 0) + 1;

        CampaignUpdate::create($data);

        return back()->with('success', 'Campaign update added.');
    }

    public function update(Request $request, CampaignUpdate $update)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'media_type' => ['nullable', 'in:,image,video'],
            'video_url' => ['nullable', 'string', 'max:2048'],
            'image' => ['nullable', 'image', 'max:8192'],
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('campaign-updates', 'public');
            $data['media_type'] = 'image';
        }

        if (! empty($data['video_url'])) {
            $data['media_type'] = 'video';
        }

        $update->update($data);

        return back()->with('success', 'Campaign update updated.');
    }

    public function destroy(CampaignUpdate $update)
    {
        $update->delete();
        return back()->with('success', 'Campaign update deleted.');
    }

    public function togglePublish(CampaignUpdate $update)
    {
        $update->update([
            'published_at' => $update->published_at ? null : now(),
        ]);

        return back()->with('success', 'Publish status updated.');
    }
}

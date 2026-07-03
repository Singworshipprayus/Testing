<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CampaignController extends Controller
{
    public function index()
    {
        $campaigns = Campaign::latest()->paginate(20);
        return view('admin.campaigns.index', compact('campaigns'));
    }

    public function create()
    {
        return view('admin.campaigns.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'description' => 'nullable|string',
            'goal_amount' => 'nullable|numeric|min:0',
            'currency' => 'required|string|max:10',
            'hero_media_type' => 'nullable|string',
            'hero_tagline' => 'nullable|string',
            'hero_video_url' => 'nullable|string',
            'problem_body' => 'nullable|string',
            'celebrity_message' => 'nullable|string',
            'celebrity_video_url' => 'nullable|string',
            'hero_image' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('hero_image')) {
            $data['hero_image_path'] = $request->file('hero_image')
                ->store('campaigns', 'public');
        }

        Campaign::create([
            ...$data,
            'slug' => Str::slug($data['title']),
            'is_active' => true,
            'created_by_admin_id' => auth()->id(),
        ]);

        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign created successfully.');
    }

    public function edit(Campaign $campaign)
    {
        return view('admin.campaigns.edit', compact('campaign'));
    }

    public function update(Request $request, Campaign $campaign)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'summary' => 'nullable|string',
            'description' => 'nullable|string',
            'goal_amount' => 'nullable|numeric|min:0',
            'currency' => 'required|string|max:10',
            'is_active' => 'required|boolean',
            'hero_media_type' => 'nullable|string',
            'hero_tagline' => 'nullable|string',
            'hero_video_url' => 'nullable|string',
            'problem_body' => 'nullable|string',
            'celebrity_message' => 'nullable|string',
            'celebrity_video_url' => 'nullable|string',
            'hero_image' => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('hero_image')) {
            $data['hero_image_path'] = $request->file('hero_image')
                ->store('campaigns', 'public');
        }

        $campaign->update([
            ...$data,
            'slug' => Str::slug($data['title']),
        ]);

        return back()->with('success', 'Campaign updated.');
    }

    public function toggle(Campaign $campaign)
    {
        $campaign->update(['is_active' => ! $campaign->is_active]);
        return back()->with('success', 'Campaign status updated.');
    }

    public function destroy(Campaign $campaign)
    {
        if ($campaign->donations()->exists() || $campaign->gifts()->exists() || $campaign->subscriptions()->exists()) {
            return back()->with('error', 'Campaign cannot be deleted because it has activity.');
        }

        $campaign->delete();
        return redirect()->route('admin.campaigns.index')->with('success', 'Campaign deleted.');
    }
}

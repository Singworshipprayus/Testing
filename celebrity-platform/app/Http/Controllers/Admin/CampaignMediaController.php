<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Campaign;
use App\Models\CampaignMedia;
use Illuminate\Http\Request;

class CampaignMediaController extends Controller
{
    public function store(Request $request, Campaign $campaign)
{
    $data = $request->validate([
        'type' => ['required', 'in:image,video'],
        'caption' => ['nullable', 'string', 'max:255'],
        'is_featured' => ['nullable', 'boolean'],
        'video_url' => ['nullable', 'string', 'max:2048'],
        'image' => ['nullable', 'image', 'max:8192'],
    ]);

    if ($data['type'] === 'image') {
        if (! $request->hasFile('image')) {
            return back()->with('error', 'Please choose an image file.');
        }

        $pathOrUrl = $request->file('image')->store('campaign-media', 'public');
    } else {
        if (empty($data['video_url'])) {
            return back()->with('error', 'Please provide a video URL.');
        }

        $pathOrUrl = $data['video_url'];
    }

    // 🔒 FEATURE ENFORCEMENT
    if (!empty($data['is_featured'])) {
        $campaign->media()->update(['is_featured' => false]);
    }

    $sortOrder = (int) ($campaign->media()->max('sort_order') ?? 0) + 1;

    $campaign->media()->create([
        'type' => $data['type'],
        'path_or_url' => $pathOrUrl,
        'caption' => $data['caption'] ?? null,
        'is_featured' => (bool) ($data['is_featured'] ?? false),
        'sort_order' => $sortOrder,
    ]);

    return back()->with('success', 'Media added.');
}

    public function update(Request $request, CampaignMedia $media)
{
    $data = $request->validate([
        'caption' => ['nullable', 'string', 'max:255'],
        'is_featured' => ['nullable', 'boolean'],
        'sort_order' => ['nullable', 'integer', 'min:0'],
        'video_url' => ['nullable', 'string', 'max:2048'],
        'image' => ['nullable', 'image', 'max:8192'],
    ]);

    // 🔒 FEATURE ENFORCEMENT
    if (!empty($data['is_featured'])) {
        $media->campaign->media()->update(['is_featured' => false]);
    }

    $update = [
        'caption' => $data['caption'] ?? null,
        'is_featured' => (bool) ($data['is_featured'] ?? false),
    ];

    if (isset($data['sort_order'])) {
        $update['sort_order'] = (int) $data['sort_order'];
    }

    if ($media->type === 'image' && $request->hasFile('image')) {
        $update['path_or_url'] = $request->file('image')->store('campaign-media', 'public');
    }

    if ($media->type === 'video' && ! empty($data['video_url'])) {
        $update['path_or_url'] = $data['video_url'];
    }

    $media->update($update);

    return back()->with('success', 'Media updated.');
}

    public function destroy(CampaignMedia $media)
    {
        $media->delete();
        return back()->with('success', 'Media deleted.');
    }

    public function toggleFeatured(CampaignMedia $media)
    {
        $media->update(['is_featured' => ! $media->is_featured]);
        return back()->with('success', 'Featured status updated.');
    }
}

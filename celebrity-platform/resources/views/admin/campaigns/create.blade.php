@extends('layouts.admin')

@section('title', 'Create Campaign')

@section('content')

<div class="max-w-3xl space-y-6">

    <h1 class="text-xl font-semibold text-slate-800">New Campaign</h1>

    <form method="POST" action="{{ route('admin.campaigns.store') }}" enctype="multipart/form-data"
          class="bg-white border rounded-xl p-6 space-y-5 shadow-sm">
        @csrf

        <div>
            <label class="text-sm text-slate-600">Title</label>
            <input name="title" required class="w-full border rounded px-3 py-2 mt-1">
        </div>

        <div>
            <label class="text-sm text-slate-600">Hero Tagline</label>
            <input name="hero_tagline" class="w-full border rounded px-3 py-2 mt-1">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-slate-600">Hero Media Type</label>
                <select name="hero_media_type" class="w-full border rounded px-3 py-2 mt-1">
                    <option value="image">Image</option>
                    <option value="video">Video</option>
                </select>
            </div>

            <div>
                <label class="text-sm text-slate-600">Hero Image</label>
                <input type="file" name="hero_image" class="w-full border rounded px-3 py-2 mt-1">
            </div>
        </div>

        <div>
            <label class="text-sm text-slate-600">Hero Video URL</label>
            <input name="hero_video_url" class="w-full border rounded px-3 py-2 mt-1">
        </div>

        <div>
            <label class="text-sm text-slate-600">Problem Story</label>
            <textarea name="problem_body" rows="4"
                      class="w-full border rounded px-3 py-2 mt-1"></textarea>
        </div>

        <div>
            <label class="text-sm text-slate-600">Celebrity Message</label>
            <textarea name="celebrity_message" rows="3"
                      class="w-full border rounded px-3 py-2 mt-1"></textarea>
        </div>

        <div>
            <label class="text-sm text-slate-600">Celebrity Video URL</label>
            <input name="celebrity_video_url" class="w-full border rounded px-3 py-2 mt-1">
        </div>

        <div>
            <label class="text-sm text-slate-600">Summary</label>
            <textarea name="summary" class="w-full border rounded px-3 py-2 mt-1"></textarea>
        </div>

        <div>
            <label class="text-sm text-slate-600">Description</label>
            <textarea name="description" class="w-full border rounded px-3 py-2 mt-1"></textarea>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-slate-600">Goal Amount</label>
                <input name="goal_amount" type="number" step="0.01"
                       class="w-full border rounded px-3 py-2 mt-1">
            </div>

            <div>
                <label class="text-sm text-slate-600">Currency</label>
                <input name="currency" required
                       class="w-full border rounded px-3 py-2 mt-1">
            </div>
        </div>

        <div class="flex gap-3 pt-4">
            <button class="bg-slate-900 text-white px-5 py-2 rounded text-sm">
                Create Campaign
            </button>
            <a href="{{ route('admin.campaigns.index') }}"
               class="px-5 py-2 rounded text-sm text-slate-600 hover:underline">
                Cancel
            </a>
        </div>

    </form>

</div>

@endsection

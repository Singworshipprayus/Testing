@extends('layouts.admin')

@section('title', 'Edit Campaign')

@section('content')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

<div class="max-w-3xl space-y-6">

    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-4 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border border-red-200 text-red-800 rounded-xl p-4 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <h1 class="text-xl font-semibold text-slate-800">Edit Campaign</h1>

    <form method="POST"
          action="{{ route('admin.campaigns.update', $campaign) }}"
          enctype="multipart/form-data"
          class="bg-white border rounded-xl p-6 space-y-5 shadow-sm">
        @csrf
        @method('PATCH')

        <input type="hidden" name="is_active" value="{{ $campaign->is_active ? 1 : 0 }}">

        <div>
            <label class="text-sm text-slate-600">Title</label>
            <input name="title" value="{{ $campaign->title }}" required class="w-full border rounded px-3 py-2 mt-1">
        </div>

        <div>
            <label class="text-sm text-slate-600">Hero Tagline</label>
            <input name="hero_tagline" value="{{ $campaign->hero_tagline }}" class="w-full border rounded px-3 py-2 mt-1">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-slate-600">Hero Media Type</label>
                <select name="hero_media_type" class="w-full border rounded px-3 py-2 mt-1">
                    <option value="image" @selected($campaign->hero_media_type === 'image')>Image</option>
                    <option value="video" @selected($campaign->hero_media_type === 'video')>Video</option>
                </select>
            </div>

            <div>
                <label class="text-sm text-slate-600">Replace Hero Image</label>
                <input type="file" name="hero_image" class="w-full border rounded px-3 py-2 mt-1">
            </div>
        </div>

        @if($campaign->hero_image_path)
            <div class="bg-slate-50 border rounded-xl p-4">
                <p class="text-xs text-slate-500 mb-2">Current Hero Image</p>
                <img src="{{ Storage::url($campaign->hero_image_path) }}" class="w-full rounded-xl border object-cover max-h-64">
            </div>
        @endif

        <div>
            <label class="text-sm text-slate-600">Hero Video URL</label>
            <input name="hero_video_url" value="{{ $campaign->hero_video_url }}" class="w-full border rounded px-3 py-2 mt-1">
        </div>

        <div>
            <label class="text-sm text-slate-600">Problem Story</label>
            <textarea name="problem_body" rows="4" class="w-full border rounded px-3 py-2 mt-1">{{ $campaign->problem_body }}</textarea>
        </div>

        <div>
            <label class="text-sm text-slate-600">Celebrity Message</label>
            <textarea name="celebrity_message" rows="3" class="w-full border rounded px-3 py-2 mt-1">{{ $campaign->celebrity_message }}</textarea>
        </div>

        <div>
            <label class="text-sm text-slate-600">Celebrity Video URL</label>
            <input name="celebrity_video_url" value="{{ $campaign->celebrity_video_url }}" class="w-full border rounded px-3 py-2 mt-1">
        </div>

        <div>
            <label class="text-sm text-slate-600">Summary</label>
            <textarea name="summary" class="w-full border rounded px-3 py-2 mt-1">{{ $campaign->summary }}</textarea>
        </div>

        <div>
            <label class="text-sm text-slate-600">Description</label>
            <textarea name="description" class="w-full border rounded px-3 py-2 mt-1">{{ $campaign->description }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="text-sm text-slate-600">Goal Amount</label>
                <input name="goal_amount" type="number" step="0.01" value="{{ $campaign->goal_amount }}" class="w-full border rounded px-3 py-2 mt-1">
            </div>

            <div>
                <label class="text-sm text-slate-600">Currency</label>
                <input name="currency" value="{{ $campaign->currency }}" class="w-full border rounded px-3 py-2 mt-1">
            </div>
        </div>

        <div class="flex gap-3 pt-4">
            <button class="bg-indigo-600 text-white px-5 py-2 rounded text-sm">Save Changes</button>
            <a href="{{ route('admin.campaigns.index') }}" class="px-5 py-2 rounded text-sm text-slate-600 hover:underline">Back</a>
        </div>
    </form>

    <div class="border-t pt-8 space-y-6">
        <h2 class="text-lg font-semibold text-slate-800">Gallery / Media</h2>

        <form method="POST"
              action="{{ route('admin.campaign-media.store', $campaign) }}"
              enctype="multipart/form-data"
              class="bg-slate-50 border rounded-xl p-4 space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <select name="type" class="border rounded px-3 py-2">
                    <option value="image">Image</option>
                    <option value="video">Video URL</option>
                </select>

                <input name="caption" placeholder="Caption (optional)" class="border rounded px-3 py-2 md:col-span-2">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <input type="file" name="image" class="border rounded px-3 py-2">
                <input name="video_url" placeholder="Video URL (only if type=video)" class="border rounded px-3 py-2">
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-600">
                <input type="checkbox" name="is_featured" value="1">
                Mark as featured
            </label>

            <button class="bg-slate-900 text-white px-4 py-2 rounded text-sm">
                Add Media
            </button>
        </form>

        <div class="space-y-3">
            @foreach($campaign->media as $m)
                <div class="bg-white border rounded-xl p-4 space-y-3">
                    <div class="flex items-center justify-between gap-3">
                        <div class="text-sm">
                            <div class="font-semibold text-slate-800">
                                {{ strtoupper($m->type) }}
                                @if($m->is_featured)
                                    <span class="ml-2 text-xs px-2 py-1 rounded bg-indigo-100 text-indigo-700">FEATURED</span>
                                @endif
                            </div>
                            <div class="text-xs text-slate-500">Sort: {{ $m->sort_order }}</div>
                        </div>

                        <div class="flex items-center gap-2">
                            <form method="POST" action="{{ route('admin.campaign-media.feature', $m) }}">
                                @csrf
                                @method('PATCH')
                                <button class="text-xs px-3 py-2 rounded bg-slate-200 text-slate-800">
                                    Toggle Featured
                                </button>
                            </form>

                            <form method="POST"
                                  action="{{ route('admin.campaign-media.destroy', $m) }}"
                                  onsubmit="return confirm('Delete this media?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs px-3 py-2 rounded bg-red-600 text-white">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>

                    @if($m->type === 'image')
                        <img src="{{ Storage::url($m->path_or_url) }}" class="w-full rounded-xl border object-cover max-h-80">
                    @else
                        <div class="text-sm text-slate-600 break-all">
                            {{ $m->path_or_url }}
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('admin.campaign-media.update', $m) }}"
                          enctype="multipart/form-data"
                          class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        @csrf
                        @method('PATCH')

                        <input name="caption" value="{{ $m->caption }}" placeholder="Caption" class="border rounded px-3 py-2 md:col-span-2">

                        <input name="sort_order" type="number" value="{{ $m->sort_order }}" class="border rounded px-3 py-2">

                        <button class="bg-indigo-600 text-white px-4 py-2 rounded text-sm">
                            Save
                        </button>

                        @if($m->type === 'image')
                            <input type="file" name="image" class="border rounded px-3 py-2 md:col-span-2">
                        @else
                            <input name="video_url" value="{{ $m->path_or_url }}" class="border rounded px-3 py-2 md:col-span-2">
                        @endif

                        <label class="flex items-center gap-2 text-sm text-slate-600 md:col-span-2">
                            <input type="checkbox" name="is_featured" value="1" {{ $m->is_featured ? 'checked' : '' }}>
                            Featured
                        </label>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <div class="border-t pt-8 space-y-6">
        <h2 class="text-lg font-semibold text-slate-800">Impact Breakdown</h2>

        <form method="POST"
              action="{{ route('admin.campaign-impacts.store', $campaign) }}"
              class="grid grid-cols-1 md:grid-cols-3 gap-4 bg-slate-50 p-4 rounded-xl">
            @csrf
            <input name="amount" type="number" step="0.01" placeholder="Amount" class="border rounded px-3 py-2">
            <input name="label" placeholder="Impact description" class="border rounded px-3 py-2 md:col-span-2">
            <button class="bg-indigo-600 text-white rounded px-4 py-2 text-sm md:col-span-3">Add Impact</button>
        </form>

        <div class="space-y-3">
            @foreach($campaign->impacts as $impact)
                <div class="bg-white border p-4 rounded-xl">
                    <form method="POST"
                          action="{{ route('admin.campaign-impacts.update', $impact) }}"
                          class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        @csrf
                        @method('PATCH')

                        <input name="amount" type="number" step="0.01" value="{{ $impact->amount }}" class="border rounded px-3 py-2">
                        <input name="label" value="{{ $impact->label }}" class="border rounded px-3 py-2 md:col-span-2">

                        <button class="bg-slate-800 text-white px-3 py-2 rounded text-sm">Save</button>
                    </form>

                    <form method="POST"
                          action="{{ route('admin.campaign-impacts.destroy', $impact) }}"
                          onsubmit="return confirm('Delete this impact?')"
                          class="mt-2">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 text-white px-3 py-2 rounded text-sm">
                            Delete
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>

    <div class="border-t pt-8 space-y-6">
        <h2 class="text-lg font-semibold text-slate-800">Campaign Updates</h2>

        <form method="POST"
              action="{{ route('admin.campaign-updates.store', $campaign) }}"
              enctype="multipart/form-data"
              class="bg-slate-50 border rounded-xl p-4 space-y-3">
            @csrf

            <input name="title" placeholder="Update title" class="w-full border rounded px-3 py-2">
            <textarea name="body" rows="3" placeholder="What happened?" class="w-full border rounded px-3 py-2"></textarea>

            <select name="media_type" class="w-full border rounded px-3 py-2">
                <option value="">No media</option>
                <option value="image">Image</option>
                <option value="video">Video</option>
            </select>

            <input type="file" name="image" class="w-full border rounded px-3 py-2">
            <input name="video_url" placeholder="Video URL (optional)" class="w-full border rounded px-3 py-2">

            <button class="bg-indigo-600 text-white px-4 py-2 rounded text-sm">Add Update</button>
        </form>

        <div class="space-y-3">
            @foreach($campaign->updates()->withoutGlobalScopes()->orderBy('created_at','desc')->get() as $update)
                <div class="bg-white border rounded-xl p-4 space-y-2">
                    <div class="flex justify-between items-center gap-3">
                        <p class="font-medium">{{ $update->title }}</p>

                        <div class="flex gap-2">
                            <form method="POST" action="{{ route('admin.campaign-updates.publish', $update) }}">
                                @csrf
                                @method('PATCH')
                                <button class="text-xs px-3 py-1 rounded {{ $update->published_at ? 'bg-green-600 text-white' : 'bg-slate-300 text-slate-700' }}">
                                    {{ $update->published_at ? 'Published' : 'Draft' }}
                                </button>
                            </form>

                            <form method="POST"
                                  action="{{ route('admin.campaign-updates.destroy', $update) }}"
                                  onsubmit="return confirm('Delete this update?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-xs px-3 py-1 rounded bg-red-600 text-white">
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>

                    <p class="text-sm text-slate-600">{{ $update->body }}</p>

                    @if($update->media_type === 'image' && $update->image_path)
                        <img src="{{ Storage::url($update->image_path) }}" class="rounded-xl border">
                    @elseif($update->media_type === 'video' && $update->video_url)
                        <div class="aspect-video">
                            <iframe src="{{ $update->video_url }}" class="w-full h-full rounded-xl border" allowfullscreen></iframe>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

</div>

@endsection

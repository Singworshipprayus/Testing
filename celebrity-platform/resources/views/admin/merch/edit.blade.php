@extends('layouts.admin')

@section('title', 'Edit Merch Item')

@section('content')

<div class="max-w-xl space-y-6">

    <h1 class="text-xl font-semibold">Edit Merch Item</h1>

    <form method="POST"
          action="{{ route('admin.merch.update', $item) }}"
          enctype="multipart/form-data"
          class="bg-white border rounded-xl p-6 space-y-5">
        @csrf
        @method('PATCH')

        {{-- TITLE --}}
        <div class="space-y-1">
            <label class="text-sm font-medium text-slate-700">
                Title
            </label>
            <input name="title"
                   value="{{ $item->title }}"
                   required
                   class="w-full border rounded-lg px-3 py-2">
        </div>

        {{-- DESCRIPTION --}}
        <div class="space-y-1">
            <label class="text-sm font-medium text-slate-700">
                Description
            </label>
            <textarea name="description"
                      rows="3"
                      class="w-full border rounded-lg px-3 py-2">{{ $item->description }}</textarea>
        </div>

        {{-- IMAGE --}}
        <div class="space-y-2">
            <label class="text-sm font-medium text-slate-700">
                Merch Image
            </label>

            @if($item->image_url)
                <div class="flex items-center gap-4">
                    <img src="{{ $item->image_url }}"
                         class="w-24 h-24 rounded-lg object-cover border">
                    <p class="text-xs text-slate-500 leading-snug">
                        Uploading a new image will replace the current one.
                    </p>
                </div>
            @else
                <p class="text-xs text-slate-400">
                    No image uploaded yet.
                </p>
            @endif

            <input type="file"
                   name="image"
                   accept="image/*"
                   class="w-full border rounded-lg px-3 py-2 text-sm">
        </div>

        {{-- PRICE / CURRENCY --}}
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-1">
                <label class="text-sm font-medium text-slate-700">
                    Price
                </label>
                <input name="price"
                       value="{{ $item->price }}"
                       type="number"
                       step="0.01"
                       required
                       class="w-full border rounded-lg px-3 py-2">
            </div>

            <div class="space-y-1">
                <label class="text-sm font-medium text-slate-700">
                    Currency
                </label>
                <input name="currency"
                       value="{{ $item->currency }}"
                       required
                       class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>

        {{-- TYPE --}}
        <div class="space-y-1">
            <label class="text-sm font-medium text-slate-700">
                Type
            </label>
            <select name="type"
                    class="w-full border rounded-lg px-3 py-2">
                <option value="physical" {{ $item->type === 'physical' ? 'selected' : '' }}>
                    Physical
                </option>
                <option value="digital" {{ $item->type === 'digital' ? 'selected' : '' }}>
                    Digital
                </option>
            </select>
        </div>

        {{-- STATUS --}}
        <div class="space-y-1">
            <label class="text-sm font-medium text-slate-700">
                Status
            </label>
            <select name="is_active"
                    class="w-full border rounded-lg px-3 py-2">
                <option value="1" {{ $item->is_active ? 'selected' : '' }}>
                    Active
                </option>
                <option value="0" {{ ! $item->is_active ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        {{-- ACTIONS --}}
        <div class="flex gap-3 pt-4 border-t">
            <button class="bg-slate-900 text-white px-5 py-2 rounded-lg text-sm font-medium">
                Save Changes
            </button>

            <a href="{{ route('admin.merch.index') }}"
               class="px-5 py-2 rounded-lg text-sm text-slate-600 hover:bg-slate-100">
                Back
            </a>
        </div>

    </form>

</div>

@endsection

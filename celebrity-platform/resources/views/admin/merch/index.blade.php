@extends('layouts.admin')

@section('title', 'Merch Items')

@section('content')

<div class="space-y-8">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold">Merch Items</h1>
        <p class="text-sm text-slate-500">
            Manage official merchandise available for supporters.
        </p>
    </div>

    {{-- CREATE FORM --}}
    <form method="POST"
          action="{{ route('admin.merch.store') }}"
          enctype="multipart/form-data"
          class="bg-white border rounded-2xl p-5 shadow-sm space-y-4">
        @csrf

        {{-- ROW 1 --}}
        <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <input name="title"
                   placeholder="Title"
                   required
                   class="md:col-span-2 border rounded-lg px-4 py-2.5 text-sm">

            <input name="price"
                   type="number"
                   step="0.01"
                   placeholder="Price"
                   required
                   class="border rounded-lg px-4 py-2.5 text-sm">

            <input name="currency"
                   value="USD"
                   required
                   class="border rounded-lg px-4 py-2.5 text-sm">

            <select name="type"
                    class="border rounded-lg px-4 py-2.5 text-sm">
                <option value="physical">Physical</option>
                <option value="digital">Digital</option>
            </select>
        </div>

        {{-- ROW 2 --}}
        <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
            <input type="file"
                   name="image"
                   accept="image/*"
                   class="md:col-span-3 border rounded-lg px-4 py-2.5 text-sm">

            <textarea name="description"
                      placeholder="Description (optional)"
                      rows="2"
                      class="md:col-span-3 border rounded-lg px-4 py-2.5 text-sm"></textarea>
        </div>

        {{-- ACTION --}}
        <div class="pt-2">
            <button class="w-full md:w-auto bg-slate-900 text-white rounded-lg px-6 py-2.5 text-sm font-medium">
                + Add Item
            </button>
        </div>
    </form>

    {{-- ITEMS GRID --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse($items as $item)
            <div class="bg-white rounded-2xl shadow border overflow-hidden flex flex-col">

                {{-- IMAGE --}}
                <div class="h-48 bg-slate-100 flex items-center justify-center">
                    @if($item->image_url)
                        <img src="{{ $item->image_url }}"
                             class="w-full h-full object-cover">
                    @else
                        <span class="text-xs text-slate-400">
                            No image
                        </span>
                    @endif
                </div>

                {{-- BODY --}}
                <div class="p-5 flex flex-col flex-1">

                    <div class="flex-1 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="font-semibold text-lg leading-snug">
                                {{ $item->title }}
                            </h3>
                            <span class="text-xs px-2 py-1 rounded-full whitespace-nowrap
                                {{ $item->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' }}">
                                {{ $item->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>

                        @if($item->description)
                            <p class="text-sm text-slate-600">
                                {{ $item->description }}
                            </p>
                        @endif

                        <p class="text-sm pt-2">
                            <strong>Price:</strong>
                            {{ number_format($item->price, 2) }} {{ $item->currency }}
                        </p>
                    </div>

                    {{-- ACTIONS --}}
                    <div class="flex flex-wrap gap-2 pt-4 border-t mt-4">
                        <form method="POST" action="{{ route('admin.merch.toggle', $item) }}">
                            @csrf
                            <button class="px-3 py-1.5 text-xs rounded bg-slate-800 text-white">
                                Toggle
                            </button>
                        </form>

                        <a href="{{ route('admin.merch.edit', $item) }}"
                           class="px-3 py-1.5 text-xs rounded border hover:bg-slate-100">
                            Edit
                        </a>

                        <form method="POST"
                              action="{{ route('admin.merch.destroy', $item) }}"
                              onsubmit="return confirm('Delete this merch item?')">
                            @csrf
                            @method('DELETE')

                            <button class="px-3 py-1.5 text-xs rounded bg-red-600 text-white hover:bg-red-700">
                                Delete
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        @empty
            <div class="col-span-full text-center text-slate-500 py-12">
                No merch items yet.
            </div>
        @endforelse

    </div>

</div>

@endsection

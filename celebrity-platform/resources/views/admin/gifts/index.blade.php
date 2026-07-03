@extends('layouts.admin')

@section('title', 'Gifts')

@section('content')

<div class="space-y-6">

    <!-- Filters -->
    <form method="GET"
          class="bg-white rounded-xl p-4 shadow-sm border flex flex-col md:flex-row gap-4">

        <select name="visibility" class="border rounded px-3 py-2 text-sm">
            <option value="">All Visibility</option>
            <option value="public" {{ request('visibility')==='public'?'selected':'' }}>Public</option>
            <option value="private" {{ request('visibility')==='private'?'selected':'' }}>Private</option>
        </select>

        <select name="status" class="border rounded px-3 py-2 text-sm">
            <option value="">All Ledger Status</option>
            @foreach(['pending','verified','rejected'] as $status)
                <option value="{{ $status }}" {{ request('status')===$status?'selected':'' }}>
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button class="bg-slate-900 text-white px-4 py-2 rounded text-sm">
            Filter
        </button>

        <a href="{{ route('admin.gifts.index') }}"
           class="text-sm text-slate-500 self-center hover:underline">
            Reset
        </a>
    </form>

    <!-- Gift Cards -->
    <div class="space-y-4">

        @forelse($gifts ?? [] as $gift)
        <div x-data="{ open:false }"
             class="bg-white border rounded-xl shadow-sm overflow-hidden">

            <!-- Summary -->
            <div class="p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                <div class="space-y-1">
                    <p class="text-sm text-slate-500 uppercase tracking-wide">
                        Gift
                    </p>

                    <p class="font-semibold text-slate-800">
                        {{ $gift->emoji }} {{ $gift->title ?? 'Untitled Gift' }}
                    </p>

                    <p class="text-xs text-slate-500">
                        {{ $gift->created_at->toDayDateTimeString() }}
                    </p>
                </div>

                <div class="flex items-center gap-3">

                    <!-- Ledger Status -->
                    <span class="px-3 py-1 text-xs rounded-full
                        @class([
                            'bg-yellow-100 text-yellow-800' => $gift->supportTransaction->status === 'pending',
                            'bg-green-100 text-green-800' => $gift->supportTransaction->status === 'verified',
                            'bg-red-100 text-red-800' => $gift->supportTransaction->status === 'rejected',
                        ])">
                        {{ ucfirst($gift->supportTransaction->status) }}
                    </span>

                    <!-- Visibility -->
                    <span class="px-3 py-1 text-xs rounded-full
                        {{ $gift->visibility === 'public'
                            ? 'bg-indigo-100 text-indigo-800'
                            : 'bg-slate-200 text-slate-700' }}">
                        {{ ucfirst($gift->visibility) }}
                    </span>

                    <button @click="open=!open"
                            class="text-sm text-indigo-600 hover:underline">
                        Details
                    </button>
                </div>
            </div>

            <!-- Expanded -->
            <div x-show="open" x-transition
                 class="border-t bg-slate-50 p-4 space-y-4">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

                    <div>
                        <p class="text-slate-500">Supporter</p>
                        <p class="font-medium">
                            {{ $gift->donor_name }}
                            <span class="text-xs text-slate-400">
                                {{ $gift->supportTransaction->user->email ?? '' }}
                            </span>
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500">Campaign</p>
                        <p class="font-medium">
                            {{ $gift->campaign->title ?? '—' }}
                        </p>
                    </div>

                </div>

                <div class="bg-white border rounded-lg p-3 text-sm">
                    <p class="text-xs text-slate-500 uppercase mb-1">
                        Message
                    </p>
                    <p class="text-slate-700">
                        {{ $gift->message ?? 'No message provided.' }}
                    </p>
                </div>

                <!-- Actions -->
                <div class="flex flex-wrap gap-3">

                    <form method="POST"
                          action="{{ route('admin.gifts.toggle-visibility', $gift) }}">
                        @csrf
                        <button class="px-4 py-2 text-sm rounded bg-slate-700 text-white">
                            Toggle Visibility
                        </button>
                    </form>

                    @if($gift->supportTransaction->status === 'pending')
                        <form method="POST"
                              action="{{ route('admin.gifts.verify', $gift) }}">
                            @csrf
                            <button class="px-4 py-2 text-sm rounded bg-green-600 text-white">
                                Verify
                            </button>
                        </form>

                        <form method="POST"
                              action="{{ route('admin.gifts.reject', $gift) }}">
                            @csrf
                            <button class="px-4 py-2 text-sm rounded bg-red-600 text-white">
                                Reject
                            </button>
                        </form>
                    @endif

                </div>

            </div>
        </div>
        @empty
            <p class="text-center text-slate-500 py-10">
                No gifts found.
            </p>
        @endforelse

    </div>

</div>

@endsection

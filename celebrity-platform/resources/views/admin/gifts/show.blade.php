@extends('layouts.admin')

@section('title', 'Gift Audit')

@section('content')

<div class="max-w-3xl mx-auto bg-white border rounded-xl shadow-sm p-6 space-y-6">

    <div>
        <h3 class="text-xl font-semibold">
            {{ $gift->emoji }} {{ $gift->title ?? 'Gift' }}
        </h3>
        <p class="text-slate-500 text-sm">
            Created {{ $gift->created_at->toDayDateTimeString() }}
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">

        <div>
            <p class="text-slate-500">Supporter</p>
            <p class="font-medium">
                {{ $gift->supportTransaction->user->name ?? 'Guest' }}
            </p>
        </div>

        <div>
            <p class="text-slate-500">Campaign</p>
            <p class="font-medium">
                {{ $gift->campaign->title ?? '—' }}
            </p>
        </div>

        <div>
            <p class="text-slate-500">Visibility</p>
            <p class="font-medium">{{ ucfirst($gift->visibility) }}</p>
        </div>

        <div>
            <p class="text-slate-500">Ledger Status</p>
            <p class="font-medium">{{ ucfirst($gift->supportTransaction->status) }}</p>
        </div>

    </div>

    <div>
        <p class="text-slate-500 text-sm mb-1">Message</p>
        <p class="text-slate-700">
            {{ $gift->message ?? 'No message provided.' }}
        </p>
    </div>

    <a href="{{ route('admin.gifts.index') }}"
       class="text-sm text-indigo-600 hover:underline">
        ← Back to Gifts
    </a>

</div>

@endsection

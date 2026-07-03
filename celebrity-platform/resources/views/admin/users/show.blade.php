@extends('layouts.admin')

@section('title','User Details')

@section('content')
<div class="space-y-6 max-w-6xl">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-semibold">{{ $user->name }}</h1>
            <p class="text-sm text-slate-500">{{ $user->email }}</p>
        </div>

        <div class="flex flex-wrap gap-2">
    <a href="{{ route('admin.users.edit', $user) }}"
       class="px-4 py-2 text-sm rounded bg-slate-200 hover:bg-slate-300">
        Edit
    </a>

    @if(! $user->hasRole('admin'))
        <form method="POST"
              action="{{ route('admin.users.toggle', $user) }}"
              onsubmit="return confirm('Toggle user status?')">
            @csrf
            @method('PATCH')
            <button class="px-4 py-2 text-sm rounded
                {{ $user->is_active ? 'bg-orange-100 text-orange-700' : 'bg-emerald-100 text-emerald-700' }}">
                {{ $user->is_active ? 'Disable' : 'Enable' }}
            </button>
        </form>
    @else
        <span class="px-4 py-2 text-sm rounded bg-slate-100 text-slate-500 cursor-not-allowed">
            Admin account locked
        </span>
    @endif
</div>

    {{-- User Meta --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border rounded-xl p-4">
            <p class="text-xs text-slate-500">Status</p>
            <span class="inline-block mt-1 px-2 py-1 rounded text-xs
                {{ $user->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                {{ $user->is_active ? 'Active' : 'Disabled' }}
            </span>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-xs text-slate-500">Roles</p>
            <p class="font-medium text-sm">
                {{ $user->roles->pluck('name')->implode(', ') ?: '—' }}
            </p>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-xs text-slate-500">Email Verified</p>
            <p class="text-sm">
                {{ $user->email_verified_at ? $user->email_verified_at->format('Y-m-d H:i') : 'No' }}
            </p>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <p class="text-xs text-slate-500">Joined</p>
            <p class="text-sm">
                {{ $user->created_at->format('Y-m-d H:i') }}
            </p>
        </div>
    </div>

    {{-- Activity Tabs --}}
    <div class="bg-white border rounded-xl p-4">
        <h2 class="text-sm font-semibold mb-4">User Activity</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

            {{-- Donations --}}
            <div class="border rounded-lg p-4">
                <p class="text-xs uppercase text-slate-500 mb-2">Donations</p>

                @forelse($transactions['donation'] ?? [] as $tx)
                    <div class="text-sm mb-2">
                        <strong>{{ number_format($tx->amount, 2) }} {{ $tx->currency }}</strong><br>
                        <span class="text-xs text-slate-500">
                            {{ optional($tx->donation?->campaign)->title ?? '—' }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No donations</p>
                @endforelse
            </div>

            {{-- Gifts --}}
            <div class="border rounded-lg p-4">
                <p class="text-xs uppercase text-slate-500 mb-2">Gifts</p>

                @forelse($transactions['gift'] ?? [] as $tx)
                    <div class="text-sm mb-2">
                        <strong>{{ number_format($tx->amount, 2) }} {{ $tx->currency }}</strong><br>
                        <span class="text-xs text-slate-500">
                            {{ optional($tx->gift?->campaign)->title ?? '—' }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No gifts</p>
                @endforelse
            </div>

            {{-- Merch --}}
            <div class="border rounded-lg p-4">
                <p class="text-xs uppercase text-slate-500 mb-2">Merch</p>

                @forelse($transactions['merch'] ?? [] as $tx)
                    <div class="text-sm mb-2">
                        <strong>{{ number_format($tx->amount, 2) }} {{ $tx->currency }}</strong><br>
                        <span class="text-xs text-slate-500">
                            {{ optional($tx->merchOrder?->merchItem)->name ?? '—' }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No merch orders</p>
                @endforelse
            </div>

            {{-- Subscriptions --}}
            <div class="border rounded-lg p-4">
                <p class="text-xs uppercase text-slate-500 mb-2">Subscriptions</p>

                @forelse($transactions['subscription'] ?? [] as $tx)
                    <div class="text-sm mb-2">
                        <strong>{{ number_format($tx->amount, 2) }} {{ $tx->currency }}</strong><br>
                        <span class="text-xs text-slate-500">
                            {{ optional($tx->subscription?->campaign)->title ?? '—' }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">No subscriptions</p>
                @endforelse
            </div>

        </div>
    </div>

</div>
@endsection

@extends('layouts.admin')

@section('title','Edit User')

@section('content')
<div class="max-w-2xl space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-xl font-semibold">Edit User</h1>
        <p class="text-sm text-slate-500">
            Update user identity details and account status.
        </p>
    </div>

    {{-- Feedback --}}
    @if(session('success'))
        <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-3 text-sm text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Form --}}
    <form method="POST"
          action="{{ route('admin.users.update', $user) }}"
          class="bg-white border rounded-xl p-6 space-y-5">
        @csrf
        @method('PUT')

        {{-- Name --}}
        <div>
            <label class="text-xs text-slate-500">Full Name</label>
            <input
                name="name"
                value="{{ old('name', $user->name) }}"
                required
                placeholder="Enter full name"
                class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200"
            >
        </div>

        {{-- Email --}}
        <div>
            <label class="text-xs text-slate-500">Email Address</label>
            <input
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                placeholder="user@example.com"
                class="mt-1 w-full border rounded-lg px-3 py-2 focus:ring focus:ring-indigo-200"
            >
            <p class="text-xs text-slate-400 mt-1">
                Changing email does not affect existing transactions or history.
            </p>
        </div>

        {{-- Status --}}
        <div class="flex items-center justify-between rounded-lg border bg-slate-50 p-4">
            <div class="text-sm">
                <p class="text-slate-500">Account Status</p>
                <p class="font-medium">
                    {{ $user->is_active ? 'Active' : 'Disabled' }}
                </p>
            </div>

            <span class="inline-block px-2 py-1 rounded text-xs font-medium
                {{ $user->is_active
                    ? 'bg-emerald-100 text-emerald-700'
                    : 'bg-red-100 text-red-700' }}">
                {{ $user->is_active ? 'Active' : 'Disabled' }}
            </span>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4 pt-2">

            <a href="{{ route('admin.users.show', $user) }}"
               class="text-sm text-slate-600 hover:text-slate-900">
                ← Back to profile
            </a>

            <button
                class="inline-flex items-center justify-center rounded-lg
                       bg-indigo-600 px-5 py-2 text-sm font-medium
                       text-white hover:bg-indigo-700 transition">
                Save Changes
            </button>
        </div>

    </form>

</div>
@endsection

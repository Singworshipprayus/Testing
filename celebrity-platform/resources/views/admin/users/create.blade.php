@extends('layouts.admin')

@section('title','Create User')

@section('content')
<div class="max-w-2xl space-y-6">

    <div>
        <h1 class="text-xl font-semibold">Create New User</h1>
        <p class="text-sm text-slate-500">
            This user will be created as an active supporter by default.
        </p>
    </div>

    @if($errors->any())
        <div class="rounded-lg bg-red-50 border border-red-200 p-3 text-sm text-red-700">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.users.store') }}"
          class="bg-white border rounded-xl p-6 space-y-5">
        @csrf

        <div>
            <label class="text-xs text-slate-500">Full Name</label>
            <input name="name"
                   required
                   placeholder="e.g. John Doe"
                   class="mt-1 w-full border rounded-lg px-3 py-2">
        </div>

        <div>
            <label class="text-xs text-slate-500">Email Address</label>
            <input name="email"
                   type="email"
                   required
                   placeholder="user@example.com"
                   class="mt-1 w-full border rounded-lg px-3 py-2">
        </div>

        <div>
            <label class="text-xs text-slate-500">Temporary Password</label>
            <input name="password"
                   type="password"
                   required
                   placeholder="Minimum 8 characters"
                   class="mt-1 w-full border rounded-lg px-3 py-2">
            <p class="text-xs text-slate-400 mt-1">
                User can reset password after first login.
            </p>
        </div>

        <div class="flex justify-end pt-2">
            <button
                class="inline-flex items-center justify-center rounded-lg
                       bg-indigo-600 px-5 py-2 text-sm font-medium
                       text-white hover:bg-indigo-700 transition">
                Create User
            </button>
        </div>

    </form>

</div>
@endsection

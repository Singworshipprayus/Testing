@extends('layouts.admin')

@section('title','Users')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h1 class="text-xl font-semibold">Users</h1>

        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center justify-center rounded-lg
                  bg-indigo-600 px-4 py-2 text-sm font-medium text-white
                  hover:bg-indigo-700 transition">
            + Create User
        </a>
    </div>

    {{-- Users List --}}
    <div class="space-y-4">

        @foreach($users as $user)
            <div class="bg-white border rounded-xl p-4 sm:p-5 shadow-sm">

                {{-- Top Row --}}
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                    {{-- User Info --}}
                    <div>
                        <p class="font-medium text-slate-900">
                            {{ $user->name }}
                        </p>

                        <p class="text-sm text-slate-500 break-all">
                            {{ $user->email }}
                        </p>
                    </div>

                    {{-- Status + Roles --}}
                    <div class="flex flex-wrap items-center gap-2">

                        {{-- Status --}}
                        <span class="px-2 py-1 rounded text-xs font-medium
                            {{ $user->is_active
                                ? 'bg-emerald-100 text-emerald-700'
                                : 'bg-red-100 text-red-700' }}">
                            {{ $user->is_active ? 'Active' : 'Disabled' }}
                        </span>

                        {{-- Roles --}}
                        @foreach($user->roles as $role)
                            <span class="px-2 py-1 rounded text-xs bg-slate-100 text-slate-700">
                                {{ ucfirst($role->name) }}
                            </span>
                        @endforeach
                    </div>
                </div>

                {{-- Actions --}}
                <div class="mt-4 flex flex-wrap gap-2">

                    {{-- View --}}
                    <a href="{{ route('admin.users.show', $user) }}"
                       class="inline-flex items-center rounded-lg
                              bg-indigo-50 px-3 py-1.5 text-sm font-medium text-indigo-700
                              hover:bg-indigo-100 transition">
                        View
                    </a>

                    {{-- Edit --}}
                    <a href="{{ route('admin.users.edit', $user) }}"
                       class="inline-flex items-center rounded-lg
                              bg-slate-100 px-3 py-1.5 text-sm font-medium text-slate-700
                              hover:bg-slate-200 transition">
                        Edit
                    </a>

                    {{-- Admin protection --}}
                    @if($user->hasRole('admin'))

                        <span class="inline-flex items-center rounded-lg
                                     bg-slate-200 px-3 py-1.5 text-sm font-medium
                                     text-slate-500 cursor-not-allowed">
                            Admin locked
                        </span>

                    @else
                        {{-- Enable / Disable --}}
                        <form method="POST"
                              action="{{ route('admin.users.toggle', $user) }}"
                              onsubmit="return confirm('Are you sure you want to change this user status?')">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                    class="inline-flex items-center rounded-lg px-3 py-1.5 text-sm font-medium transition
                                           {{ $user->is_active
                                                ? 'bg-orange-100 text-orange-700 hover:bg-orange-200'
                                                : 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' }}">
                                {{ $user->is_active ? 'Disable' : 'Enable' }}
                            </button>
                        </form>

                        {{-- Delete --}}
                        <form method="POST"
                              action="{{ route('admin.users.destroy', $user) }}"
                              onsubmit="return confirm('This will permanently delete the user. Continue?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="inline-flex items-center rounded-lg
                                           bg-red-100 px-3 py-1.5 text-sm font-medium text-red-700
                                           hover:bg-red-200 transition">
                                Delete
                            </button>
                        </form>
                    @endif

                </div>

            </div>
        @endforeach

    </div>

    {{-- Pagination --}}
    <div>
        {{ $users->links() }}
    </div>

</div>
@endsection

@extends('layouts.admin')

@section('title', 'Payment Methods')

@section('content')

<div class="space-y-6">

    <!-- Header -->
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-slate-800">Payment Methods</h1>
    </div>

    <!-- Create -->
    <form method="POST"
          action="{{ route('admin.payment-methods.store') }}"
          class="bg-white border rounded-xl p-4 shadow-sm flex flex-col md:flex-row gap-3">
        @csrf

        <input name="name"
               placeholder="New payment method (e.g. Crypto, Bank Transfer)"
               required
               class="flex-1 border rounded px-3 py-2 text-sm">

        <button class="bg-slate-900 text-white px-4 py-2 rounded text-sm">
            Add Method
        </button>
    </form>

    <!-- Methods -->
    <div class="space-y-4">

        @forelse($methods ?? [] as $method)
        <div x-data="{ open:false }"
             class="bg-white border rounded-xl shadow-sm overflow-hidden">

            <!-- Summary -->
            <div class="p-4 flex items-center justify-between gap-4">

                <div class="space-y-1">
                    <p class="font-semibold text-slate-800">{{ $method->name }}</p>
                    <p class="text-xs text-slate-500">Slug: {{ $method->slug }}</p>
                </div>

                <div class="flex items-center gap-3">
                    <span class="px-3 py-1 text-xs rounded-full
                        {{ $method->is_active ? 'bg-green-100 text-green-800' : 'bg-slate-200 text-slate-600' }}">
                        {{ $method->is_active ? 'Active' : 'Inactive' }}
                    </span>

                    <button @click="open=!open"
                            class="text-sm text-indigo-600 hover:underline">
                        Manage
                    </button>
                </div>
            </div>

            <!-- Expanded -->
            <div x-show="open" x-transition class="border-t bg-slate-50 p-4 flex gap-3">

                <a href="{{ route('admin.payment-methods.edit', $method) }}"
                   class="px-4 py-2 text-sm rounded bg-indigo-600 text-white hover:bg-indigo-500">
                    Edit
                </a>

                <form method="POST"
                      action="{{ route('admin.payment-methods.destroy', $method) }}"
                      onsubmit="return confirm('Delete this payment method?')">
                    @csrf
                    @method('DELETE')

                    <button class="px-4 py-2 text-sm rounded bg-red-600 text-white hover:bg-red-500">
                        Delete
                    </button>
                </form>

            </div>

        </div>
        @empty
            <p class="text-center text-slate-500 py-10">
                No payment methods created yet.
            </p>
        @endforelse

    </div>

</div>

@endsection

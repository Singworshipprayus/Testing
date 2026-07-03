@extends('layouts.admin')

@section('title', 'Payment Details')

@section('content')

<div class="space-y-6">

    <div class="flex items-center justify-between">
        <h1 class="text-xl font-semibold text-slate-800">Payment Details</h1>
    </div>

    <!-- Create -->
    <form method="POST"
          action="{{ route('admin.payment-details.store') }}"
          class="bg-white border rounded-xl p-4 shadow-sm space-y-3">
        @csrf

        <div class="grid md:grid-cols-2 gap-3">
            <select name="payment_method_id" required class="border rounded px-3 py-2 text-sm">
                <option value="">Select Payment Method</option>
                @foreach($methods as $method)
                    <option value="{{ $method->id }}">{{ $method->name }}</option>
                @endforeach
            </select>

            <input name="label"
                   placeholder="Label (e.g. BTC Wallet, Bank Account)"
                   required
                   class="border rounded px-3 py-2 text-sm">
        </div>

        <input name="value"
               placeholder="Value (address / account / email)"
               required
               class="w-full border rounded px-3 py-2 text-sm">

        <button class="bg-slate-900 text-white px-4 py-2 rounded text-sm">
            Add Payment Detail
        </button>
    </form>

    <!-- Details -->
    <div class="space-y-4">

        @forelse($methods as $method)
            @foreach($method->details as $detail)
            <div x-data="{ open:false }"
                 class="bg-white border rounded-xl shadow-sm overflow-hidden">

                <!-- Summary -->
                <div class="p-4 flex justify-between items-center">
                    <div>
                        <p class="font-semibold text-slate-800">{{ $detail->label }}</p>
                        <p class="text-xs text-slate-500">{{ $method->name }}</p>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="px-3 py-1 text-xs rounded-full
                            {{ $detail->is_active ? 'bg-green-100 text-green-800' : 'bg-slate-200 text-slate-600' }}">
                            {{ $detail->is_active ? 'Active' : 'Inactive' }}
                        </span>

                        <button @click="open = !open"
                                class="text-sm text-indigo-600 hover:underline">
                            Manage
                        </button>
                    </div>
                </div>

                <!-- Expanded -->
                <div x-show="open" x-transition class="border-t bg-slate-50 p-4 flex flex-wrap gap-3">

                    <a href="{{ route('admin.payment-details.edit', $detail) }}"
                       class="px-4 py-2 text-xs rounded bg-indigo-600 text-white hover:bg-indigo-500">
                        Edit
                    </a>

                    <form method="POST"
                          action="{{ route('admin.payment-details.destroy', $detail) }}"
                          onsubmit="return confirm('Delete this payment detail permanently?')">
                        @csrf
                        @method('DELETE')

                        <button class="px-4 py-2 text-xs rounded bg-red-600 text-white hover:bg-red-500">
                            Delete
                        </button>
                    </form>

                </div>

            </div>
            @endforeach
        @empty
            <p class="text-center text-slate-500 py-10">
                No payment details created yet.
            </p>
        @endforelse

    </div>

</div>

@endsection

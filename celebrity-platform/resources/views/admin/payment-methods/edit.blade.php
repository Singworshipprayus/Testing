@extends('layouts.admin')

@section('title', 'Edit Payment Method')

@section('content')

<div class="max-w-xl space-y-6">

    <h1 class="text-xl font-semibold text-slate-800">Edit Payment Method</h1>

    <form method="POST"
          action="{{ route('admin.payment-methods.update', $paymentMethod) }}"
          class="bg-white border rounded-xl p-6 space-y-4 shadow-sm">
        @csrf
        @method('PATCH')

        <div>
            <label class="text-sm text-slate-600">Name</label>
            <input name="name"
                   value="{{ $paymentMethod->name }}"
                   required
                   class="w-full border rounded px-3 py-2 mt-1">
        </div>

        <div>
            <label class="text-sm text-slate-600">Status</label>
            <select name="is_active"
                    class="w-full border rounded px-3 py-2 mt-1">
                <option value="1" {{ $paymentMethod->is_active ? 'selected' : '' }}>
                    Active
                </option>
                <option value="0" {{ ! $paymentMethod->is_active ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        <div class="flex gap-3 pt-4">
            <button class="bg-indigo-600 text-white px-5 py-2 rounded text-sm">
                Save Changes
            </button>

            <a href="{{ route('admin.payment-methods.index') }}"
               class="px-5 py-2 rounded text-sm text-slate-600 hover:underline">
                Back
            </a>
        </div>

    </form>

</div>

@endsection

@extends('layouts.admin')

@section('title', 'Edit Payment Detail')

@section('content')

<div class="max-w-xl space-y-6">

    <h1 class="text-xl font-semibold text-slate-800">
        Edit Payment Detail
    </h1>

    <form method="POST"
          action="{{ route('admin.payment-details.update', $paymentDetail) }}"
          class="bg-white border rounded-xl p-6 space-y-4 shadow-sm">
        @csrf
        @method('PATCH')

        <div>
            <label class="text-sm text-slate-600">Label</label>
            <input name="label"
                   value="{{ $paymentDetail->label }}"
                   required
                   class="w-full border rounded px-3 py-2 mt-1">
        </div>

        <div>
            <label class="text-sm text-slate-600">Value</label>
            <input name="value"
                   value="{{ $paymentDetail->value }}"
                   required
                   class="w-full border rounded px-3 py-2 mt-1">
        </div>

        <div>
            <label class="text-sm text-slate-600">Extra (JSON)</label>
            <textarea name="extra"
                      rows="4"
                      class="w-full border rounded px-3 py-2 mt-1 text-xs font-mono">{{ $paymentDetail->extra ? json_encode($paymentDetail->extra) : '' }}</textarea>
        </div>

        <div>
            <label class="text-sm text-slate-600">Status</label>
            <select name="is_active"
                    class="w-full border rounded px-3 py-2 mt-1">
                <option value="1" {{ $paymentDetail->is_active ? 'selected' : '' }}>
                    Active
                </option>
                <option value="0" {{ ! $paymentDetail->is_active ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        <div class="flex gap-3 pt-4">
            <button class="bg-indigo-600 text-white px-5 py-2 rounded text-sm">
                Save
            </button>

            <a href="{{ route('admin.payment-details.index') }}"
               class="px-5 py-2 rounded text-sm text-slate-600 hover:underline">
                Back
            </a>
        </div>

    </form>

</div>

@endsection

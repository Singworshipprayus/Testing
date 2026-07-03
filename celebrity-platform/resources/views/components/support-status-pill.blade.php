@props(['status'])

@php
$map = [
    'pending' => 'bg-yellow-100 text-yellow-800',
    'verified' => 'bg-emerald-100 text-emerald-800',
    'rejected' => 'bg-red-100 text-red-800',
    'refunded' => 'bg-slate-200 text-slate-800',
    'paused' => 'bg-orange-100 text-orange-800',
    'cancelled' => 'bg-slate-300 text-slate-700',
];
@endphp

<span class="px-3 py-1 rounded-full text-xs font-medium {{ $map[$status] ?? 'bg-slate-100' }}">
    {{ ucfirst($status) }}
</span>

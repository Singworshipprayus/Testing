@props(['type'])

@php
$map = [
    'donation' => 'bg-indigo-100 text-indigo-800',
    'gift' => 'bg-pink-100 text-pink-800',
    'merch' => 'bg-blue-100 text-blue-800',
    'subscription' => 'bg-purple-100 text-purple-800',
];
@endphp

<span class="px-3 py-1 rounded-full text-xs font-semibold {{ $map[$type] ?? 'bg-slate-100' }}">
    {{ strtoupper($type) }}
</span>

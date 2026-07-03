@extends('vendor.notifications.email')

@php
$subject = 'Gift Update';

$introLines = [
    'Hello ' . ($gift->supportTransaction->user->name ?? 'Supporter') . ',',
    'Your recent gift could not be approved after review.',
];

$actionText = null;
$actionUrl  = null;

$outroLines = [
    'Gift: ' . ($gift->emoji ?? '🎁') . ' ' . ($gift->title ?? 'Symbolic Gift'),
    'If you believe this was an error, please contact our support team.',
];
@endphp

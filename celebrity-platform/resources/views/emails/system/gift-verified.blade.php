@extends('vendor.notifications.email')

@php
$subject = 'Gift Approved';

$introLines = [
    'Hello ' . ($gift->supportTransaction->user->name ?? 'Supporter') . ',',
    'Your gift has been successfully reviewed and approved.',
];

$actionText = null;
$actionUrl  = null;

$outroLines = [
    'Gift: ' . ($gift->emoji ?? '🎁') . ' ' . ($gift->title ?? 'Symbolic Gift'),
    $gift->message ? 'Message: "' . $gift->message . '"' : null,
    'Thank you for your meaningful support.',
];
@endphp

@extends('vendor.notifications.email')

@php
    $subject = 'Subscription Verified';

    $introLines = [
        'Hello ' . ($subscription->user->name ?? 'Supporter') . ',',
        'Your subscription has been successfully verified and is now active.',
    ];

    $actionText = null;
    $actionUrl  = null;

    $outroLines = [
        'Billing Interval: ' . ucfirst($subscription->interval),
        'Amount: ' . number_format($subscription->amount, 2) . ' ' . strtoupper($subscription->currency),
        'Thank you for your continued support.',
    ];
@endphp

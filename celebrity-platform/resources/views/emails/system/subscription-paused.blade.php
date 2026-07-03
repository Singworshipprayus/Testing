@extends('vendor.notifications.email')

@php
    $subject = 'Subscription Paused';

    $introLines = [
        'Hello ' . ($subscription->user->name ?? 'Supporter') . ',',
        'Your subscription has been temporarily paused.',
    ];

    $actionText = null;
    $actionUrl  = null;

    $outroLines = [
        'Billing Interval: ' . ucfirst($subscription->interval),
        'No further charges will occur until it is resumed.',
        'Thank you for being part of our community.',
    ];
@endphp

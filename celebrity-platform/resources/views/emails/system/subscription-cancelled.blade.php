@extends('vendor.notifications.email')

@php
    $subject = 'Subscription Cancelled';

    $introLines = [
        'Hello ' . ($subscription->user->name ?? 'Supporter') . ',',
        'Your subscription has been cancelled successfully.',
    ];

    $actionText = null;
    $actionUrl  = null;

    $outroLines = [
        'Billing Interval: ' . ucfirst($subscription->interval),
        'You will not be charged again.',
        'We appreciate your past support.',
    ];
@endphp

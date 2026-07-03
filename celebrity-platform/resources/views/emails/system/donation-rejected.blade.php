@extends('vendor.notifications.email')

@php
    $subject = 'Donation Update';
    $introLines = [
        'Hello ' . ($donation->donor_name ?? 'Supporter') . ',',
        'We regret to inform you that your recent donation could not be verified.',
    ];

    $actionText = null;
    $actionUrl  = null;

    $outroLines = [
        'Donation Amount: ' . number_format($donation->amount, 2) . ' ' . strtoupper($donation->currency),
        'Reference: ' . ($donation->reference ?? 'N/A'),
        'If you believe this is an error, please contact our support team.',
    ];
@endphp

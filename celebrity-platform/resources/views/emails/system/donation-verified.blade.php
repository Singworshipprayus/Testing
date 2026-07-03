@extends('vendor.notifications.email')

@php
    $subject = 'Donation Verified';
    $introLines = [
        'Hello ' . ($donation->donor_name ?? 'Supporter') . ',',
        'We are pleased to inform you that your donation has been successfully verified.',
    ];

    $actionText = null;
    $actionUrl  = null;

    $outroLines = [
        'Donation Amount: ' . number_format($donation->amount, 2) . ' ' . strtoupper($donation->currency),
        'Reference: ' . ($donation->reference ?? 'N/A'),
        'Thank you for your support. Your contribution is truly appreciated.',
    ];
@endphp

@extends('vendor.notifications.email')

@php
$subject = 'Merch Order Approved';

$introLines = [
    'Hello ' . ($order->supportTransaction->user->name ?? 'Supporter') . ',',
    'Your merch order has been successfully verified.',
];

$actionText = null;
$actionUrl  = null;

$outroLines = [
    'Item: ' . $order->merchItem->name,
    'Quantity: ' . $order->quantity,
    'Thank you for supporting us.',
];
@endphp

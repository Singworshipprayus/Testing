@extends('vendor.notifications.email')

@php
$subject = 'Merch Order Update';

$introLines = [
    'Hello ' . ($order->supportTransaction->user->name ?? 'Supporter') . ',',
    'Unfortunately, your merch order could not be approved.',
];

$actionText = null;
$actionUrl  = null;

$outroLines = [
    'Item: ' . $order->merchItem->name,
    'If you believe this is an error, please contact support.',
];
@endphp

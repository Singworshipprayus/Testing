@extends('vendor.notifications.email')

@php
    $subject = 'Admin Message';
    $introLines = [];
    $actionText = null;
    $actionUrl  = null;
    $outroLines = [];
@endphp

{!! $content !!}

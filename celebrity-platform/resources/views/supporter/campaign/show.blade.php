@extends('layouts.supporter')

@section('title', $campaign->title)

@section('content')

{{-- SUPPORTER STATUS --}}
<section class="py-8 bg-indigo-50 border-b">
    <div class="container max-w-4xl space-y-3 text-center">

        <h3 class="text-lg font-semibold">Your Support Status</h3>

        @if($userDonations)
            <p class="text-slate-700">
                You’ve made <strong>{{ $userDonations }}</strong> verified donation(s).
            </p>
        @else
            <p class="text-slate-500">
                You haven’t supported this campaign yet.
            </p>
        @endif

        @if($userSubscription)
            <p class="text-green-700 font-medium">
                Active {{ ucfirst($userSubscription->interval) }} subscription
            </p>
        @endif

    </div>
</section>

{{-- CANONICAL PUBLIC CAMPAIGN --}}
@include('public.support.campaign', [
    'campaign' => $campaign,
    'transactions' => collect(), {{-- supporter page does not render feed --}}
])

@endsection

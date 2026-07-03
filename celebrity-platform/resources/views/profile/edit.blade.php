@extends('layouts.supporter')

@section('title', 'Profile')

@section('content')
<div class="{{ config('theme.layout.container') }} space-y-12">

    <div class="{{ config('theme.cards.base') }} p-8">
        @include('profile.partials.update-profile-information-form')
    </div>

    <div class="{{ config('theme.cards.base') }} p-8">
        @include('profile.partials.update-password-form')
    </div>

    <div class="{{ config('theme.cards.base') }} p-8 border-red-200">
        @include('profile.partials.delete-user-form')
    </div>

</div>
@endsection

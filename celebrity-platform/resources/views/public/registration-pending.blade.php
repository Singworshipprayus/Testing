@extends('layouts.guest')

@section('title', 'Account Pending Verification')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-slate-50 px-6">

    <div class="max-w-md w-full bg-white border rounded-2xl p-6 space-y-5 text-center">

        <h1 class="text-2xl font-semibold text-slate-900">
            Account Pending Verification
        </h1>

        <p class="text-slate-600">
            Thank you for registering.
        </p>

        <div class="bg-slate-100 rounded-xl p-4 text-sm">
            <p class="text-slate-500">Registered Email</p>
            <p class="font-medium break-all">{{ $email }}</p>
        </div>

        <p class="text-sm text-slate-600">
            Your account is currently under review by our team.
            You will be able to log in once your account is verified.
        </p>

        <p class="text-sm text-slate-500">
            If you believe this is taking too long, contact:
        </p>

        <p class="font-medium text-indigo-600">
            {{ $adminEmail }}
        </p>

        <a href="{{ route('login') }}"
           class="inline-block mt-4 text-sm font-medium text-slate-600 hover:underline">
            Back to login
        </a>

    </div>

</div>
@endsection

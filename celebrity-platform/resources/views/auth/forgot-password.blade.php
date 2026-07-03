@extends('layouts.guest')

@section('title', 'Reset Password')

@section('content')
@php
    $theme    = config('theme');
    $identity = config('celebrity');
    $content  = config('celebrity_content');

    function load_images($path) {
        $dir = public_path($path);
        if (!is_dir($dir)) return [];

        return collect(scandir($dir))
            ->reject(fn ($f) => in_array($f, ['.', '..']))
            ->map(fn ($f) => asset($path.'/'.$f))
            ->values()
            ->toArray();
    }

    $heroImages = load_images($content['hero']['images_path']);
@endphp

<div class="min-h-[calc(100vh-8rem)] grid grid-cols-1 lg:grid-cols-2">

    {{-- =====================================================
        LEFT — CINEMATIC HERO
    ====================================================== --}}
    <div class="hidden lg:block relative">

        @if(count($heroImages))
            <div class="{{ $theme['hero_overlay']['image_wrapper'] }}">
                <img src="{{ $heroImages[0] }}"
                     class="{{ $theme['hero_overlay']['image'] }}">
            </div>
        @endif

        <div class="{{ $theme['hero_overlay']['overlay_dark'] }}"></div>
        <div class="{{ $theme['hero_overlay']['overlay_gradient'] }}"></div>

        <div class="{{ $theme['hero_overlay']['content'] }} h-full flex items-center px-16">
            <div class="space-y-8 max-w-lg">
                <span class="{{ $theme['text']['eyebrow'] }}">
                    Secure Access
                </span>

                <h2 class="text-4xl {{ $theme['text']['inverse'] }} font-extrabold">
                    Account Recovery
                </h2>

                <p class="text-lg text-slate-200">
                    Password resets are protected and verified.
                    Only the rightful owner regains access.
                </p>
            </div>
        </div>
    </div>

    {{-- =====================================================
        RIGHT — RESET FORM
    ====================================================== --}}
    <div class="flex items-center justify-center px-6 py-16">

        <div class="w-full max-w-md space-y-8">

            <div class="text-center space-y-2">
                <h1 class="text-2xl {{ $theme['text']['heading_secondary'] }}">
                    Forgot your password?
                </h1>
                <p class="{{ $theme['text']['body_secondary'] }}">
                    Enter your email and we’ll send a secure reset link.
                </p>
            </div>

            {{-- Session Status --}}
            @if (session('status'))
                <div class="bg-green-50 border border-green-200 rounded-lg p-3 text-sm text-green-700">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Errors --}}
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-lg p-3 text-sm text-red-700">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                @csrf

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium {{ $theme['text']['body_secondary'] }}">
                        Email address
                    </label>

                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           autofocus
                           class="mt-1 w-full border rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500">
                </div>

                {{-- Submit --}}
                <button type="submit"
                        class="w-full {{ $theme['buttons']['primary'] }}">
                    Send password reset link
                </button>
            </form>

            <div class="text-center text-sm {{ $theme['text']['caption'] }}">
                Remembered your password?
                <a href="{{ route('login') }}" class="{{ $theme['text']['accent'] }}">
                    Back to login
                </a>
            </div>

        </div>

    </div>

</div>
@endsection

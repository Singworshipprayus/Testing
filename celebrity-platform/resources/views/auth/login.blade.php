@extends('layouts.guest')

@section('title', 'Login')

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

<div class="min-h-screen {{ $theme['backgrounds']['page'] }}">

    {{-- =====================================================
        HERO + FORM CONTAINER
    ====================================================== --}}
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">

        {{-- =====================================================
            HERO (ALWAYS RENDERED)
        ====================================================== --}}
        <section class="relative {{ $theme['backgrounds']['hero'] }}">

            {{-- Background Image --}}
            @if(count($heroImages))
                <div class="{{ $theme['hero_overlay']['image_wrapper'] }}">
                    <img src="{{ $heroImages[0] }}"
                         class="{{ $theme['hero_overlay']['image'] }}">
                </div>
            @endif

            {{-- Overlays --}}
            <div class="{{ $theme['hero_overlay']['overlay_dark'] }}"></div>
            <div class="{{ $theme['hero_overlay']['overlay_gradient'] }}"></div>

            {{-- Content --}}
            <div class="{{ $theme['hero_overlay']['content'] }}
                        h-full
                        flex
                        items-center
                        px-6
                        py-24
                        lg:px-20">

                <div class="max-w-xl space-y-8">

                    <span class="{{ $theme['text']['eyebrow'] }}">
                        Official Access
                    </span>

                    <h1 class="text-4xl lg:text-5xl xl:text-6xl {{ $theme['text']['inverse'] }} font-extrabold leading-tight">
                        Verified Supporter Login
                    </h1>

                    <p class="text-lg text-slate-200 max-w-md">
                        Secure access to your verified contributions,
                        subscriptions, and full support history.
                    </p>

                </div>
            </div>
        </section>

        {{-- =====================================================
            LOGIN FORM
        ====================================================== --}}
        <section class="flex items-center justify-center px-6 py-20">

            <div class="w-full max-w-md space-y-8"
                 x-data="loginForm()">

                <div class="text-center space-y-2">
                    <h2 class="text-2xl {{ $theme['text']['heading_secondary'] }}">
                        Welcome Back
                    </h2>
                    <p class="{{ $theme['text']['body_secondary'] }}">
                        Login to continue
                    </p>
                </div>

                {{-- Session Status --}}
                @if (session('status'))
                    <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-sm text-green-700">
                        {{ session('status') }}
                    </div>
                @endif

                {{-- Errors --}}
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm text-red-700">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm {{ $theme['text']['body_secondary'] }}">
                            Email address
                        </label>
                        <input type="email"
                               name="email"
                               x-model="email"
                               required
                               autofocus
                               autocomplete="username"
                               class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500">
                    </div>

                    {{-- Password --}}
                    <div>
                        <label class="block text-sm {{ $theme['text']['body_secondary'] }}">
                            Password
                        </label>

                        <div class="relative mt-1">
                            <input :type="showPassword ? 'text' : 'password'"
                                   name="password"
                                   x-model="password"
                                   required
                                   autocomplete="current-password"
                                   class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm pr-12 focus:ring-2 focus:ring-indigo-500">

                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-4 text-xs text-slate-500">
                                <span x-show="!showPassword">SHOW</span>
                                <span x-show="showPassword">HIDE</span>
                            </button>
                        </div>
                    </div>

                    {{-- Remember / Reset --}}
                    <div class="flex items-center justify-between text-sm">
                        <label class="flex items-center gap-2">
                            <input type="checkbox"
                                   name="remember"
                                   class="rounded border-slate-300 text-indigo-600">
                            <span class="{{ $theme['text']['body_secondary'] }}">
                                Remember me
                            </span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}"
                               class="{{ $theme['text']['accent'] }}">
                                Forgot password?
                            </a>
                        @endif
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                            :disabled="!canSubmit"
                            class="w-full {{ $theme['buttons']['primary'] }} disabled:opacity-50 disabled:cursor-not-allowed">
                        Log in
                    </button>
                </form>

                <p class="text-center text-sm {{ $theme['text']['caption'] }}">
                    New here?
                    <a href="{{ route('register') }}" class="{{ $theme['text']['accent'] }}">
                        Create an account
                    </a>
                </p>

            </div>

        </section>

    </div>
</div>

<script>
function loginForm() {
    return {
        email: '',
        password: '',
        showPassword: false,

        get canSubmit() {
            return this.email.length > 3 && this.password.length >= 8;
        }
    }
}
</script>
@endsection

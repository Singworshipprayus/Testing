@extends('layouts.guest')

@section('title', 'Create Account')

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
        Mobile: stacked
        Desktop: split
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
                        Official Platform
                    </span>

                    <h1 class="text-4xl lg:text-5xl xl:text-6xl {{ $theme['text']['inverse'] }} font-extrabold leading-tight">
                        Become a Verified Supporter
                    </h1>

                    <p class="text-lg text-slate-200 max-w-md">
                        Join the official platform for verified engagement,
                        subscriptions, and transparent support history.
                    </p>

                </div>
            </div>
        </section>

        {{-- =====================================================
            REGISTER FORM
        ====================================================== --}}
        <section class="flex items-center justify-center px-6 py-20">

            <div class="w-full max-w-md space-y-8"
                 x-data="registerForm()">

                <div class="text-center space-y-2">
                    <h2 class="text-2xl {{ $theme['text']['heading_secondary'] }}">
                        Create Your Account
                    </h2>
                    <p class="{{ $theme['text']['body_secondary'] }}">
                        Secure, verified, and official
                    </p>
                </div>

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

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    {{-- Name --}}
                    <div>
                        <label class="block text-sm {{ $theme['text']['body_secondary'] }}">
                            Full name
                        </label>
                        <input type="text"
                               name="name"
                               x-model="name"
                               required
                               autocomplete="name"
                               class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500">
                    </div>

                    {{-- Email --}}
                    <div>
                        <label class="block text-sm {{ $theme['text']['body_secondary'] }}">
                            Email address
                        </label>
                        <input type="email"
                               name="email"
                               x-model="email"
                               required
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
                                   minlength="8"
                                   autocomplete="new-password"
                                   class="w-full rounded-xl border border-slate-300 px-4 py-3 text-sm pr-12 focus:ring-2 focus:ring-indigo-500">

                            <button type="button"
                                    @click="showPassword = !showPassword"
                                    class="absolute inset-y-0 right-4 text-xs text-slate-500">
                                <span x-show="!showPassword">SHOW</span>
                                <span x-show="showPassword">HIDE</span>
                            </button>
                        </div>

                        <p class="mt-1 text-xs"
                           :class="strengthColor"
                           x-text="strengthLabel"></p>
                    </div>

                    {{-- Confirm --}}
                    <div>
                        <label class="block text-sm {{ $theme['text']['body_secondary'] }}">
                            Confirm password
                        </label>
                        <input :type="showConfirm ? 'text' : 'password'"
                               name="password_confirmation"
                               x-model="confirm"
                               required
                               autocomplete="new-password"
                               class="mt-1 w-full rounded-xl border border-slate-300 px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500">

                        <p x-show="confirm && !passwordsMatch"
                           class="text-xs text-red-600 mt-1">
                            Passwords do not match
                        </p>
                    </div>

                    {{-- Terms --}}
                    <label class="flex items-start gap-3 text-sm">
                        <input type="checkbox"
                               x-model="agreed"
                               class="mt-1 rounded border-slate-300 text-indigo-600">
                        <span class="{{ $theme['text']['body_secondary'] }}">
                            I agree to the
                            <a href="#" class="{{ $theme['text']['accent'] }}">Terms of Service</a>
                            and
                            <a href="#" class="{{ $theme['text']['accent'] }}">Privacy Policy</a>
                        </span>
                    </label>

                    {{-- Submit --}}
                    <button type="submit"
                            :disabled="!canSubmit"
                            class="w-full {{ $theme['buttons']['primary'] }} disabled:opacity-50 disabled:cursor-not-allowed">
                        Create account
                    </button>
                </form>

                <p class="text-center text-sm {{ $theme['text']['caption'] }}">
                    Already registered?
                    <a href="{{ route('login') }}" class="{{ $theme['text']['accent'] }}">
                        Log in
                    </a>
                </p>

            </div>
        </section>

    </div>
</div>

<script>
function registerForm() {
    return {
        name: '',
        email: '',
        password: '',
        confirm: '',
        agreed: false,
        showPassword: false,
        showConfirm: false,

        get passwordsMatch() {
            return this.password && this.password === this.confirm;
        },

        get strength() {
            let score = 0;
            if (this.password.length >= 8) score++;
            if (/[A-Z]/.test(this.password)) score++;
            if (/[0-9]/.test(this.password)) score++;
            if (/[^A-Za-z0-9]/.test(this.password)) score++;
            return score;
        },

        get strengthLabel() {
            return ['Very weak', 'Weak', 'Good', 'Strong', 'Excellent'][this.strength] || '';
        },

        get strengthColor() {
            return [
                'text-red-500',
                'text-red-500',
                'text-yellow-600',
                'text-green-600',
                'text-green-700'
            ][this.strength] || '';
        },

        get canSubmit() {
            return this.name.length >= 2
                && this.email.includes('@')
                && this.password.length >= 8
                && this.passwordsMatch
                && this.agreed;
        }
    }
}
</script>
@endsection

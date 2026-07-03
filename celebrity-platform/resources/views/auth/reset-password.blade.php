@extends('layouts.guest')

@section('title', 'Set New Password')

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
        LEFT — CINEMATIC SECURITY HERO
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
                    Security Update
                </span>

                <h2 class="text-4xl {{ $theme['text']['inverse'] }} font-extrabold">
                    Set a New Password
                </h2>

                <p class="text-lg text-slate-200">
                    Choose a strong password to protect your verified account.
                </p>
            </div>
        </div>
    </div>

    {{-- =====================================================
        RIGHT — RESET FORM
    ====================================================== --}}
    <div class="flex items-center justify-center px-6 py-16">

        <div class="w-full max-w-md space-y-8"
             x-data="passwordResetForm()">

            <div class="text-center space-y-2">
                <h1 class="text-2xl {{ $theme['text']['heading_secondary'] }}">
                    Create a new password
                </h1>
                <p class="{{ $theme['text']['body_secondary'] }}">
                    Minimum 8 characters. Keep it secure.
                </p>
            </div>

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

            <form method="POST"
                  action="{{ route('password.store') }}"
                  class="space-y-6">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium {{ $theme['text']['body_secondary'] }}">
                        Email address
                    </label>
                    <input type="email"
                           name="email"
                           value="{{ old('email', $request->email) }}"
                           required
                           readonly
                           class="mt-1 w-full border rounded-lg px-4 py-3 text-sm bg-slate-100 cursor-not-allowed">
                </div>

                {{-- Password --}}
                <div>
                    <label class="block text-sm font-medium {{ $theme['text']['body_secondary'] }}">
                        New password
                    </label>

                    <div class="relative">
                        <input type="password"
                               name="password"
                               x-model="password"
                               minlength="8"
                               required
                               class="mt-1 w-full border rounded-lg px-4 py-3 text-sm pr-12">

                        <button type="button"
                                @click="toggle('password')"
                                class="absolute inset-y-0 right-3 text-xs {{ $theme['text']['accent'] }}">
                            Show
                        </button>
                    </div>

                    <p class="text-xs {{ $theme['text']['caption'] }} mt-1">
                        At least 8 characters
                    </p>
                </div>

                {{-- Confirm --}}
                <div>
                    <label class="block text-sm font-medium {{ $theme['text']['body_secondary'] }}">
                        Confirm password
                    </label>

                    <div class="relative">
                        <input type="password"
                               name="password_confirmation"
                               x-model="confirm"
                               required
                               class="mt-1 w-full border rounded-lg px-4 py-3 text-sm pr-12">

                        <button type="button"
                                @click="toggle('confirm')"
                                class="absolute inset-y-0 right-3 text-xs {{ $theme['text']['accent'] }}">
                            Show
                        </button>
                    </div>

                    <p x-show="confirm && password !== confirm"
                       class="text-xs text-red-600 mt-1">
                        Passwords do not match
                    </p>
                </div>

                {{-- Submit --}}
                <button type="submit"
                        :disabled="!valid"
                        class="w-full {{ $theme['buttons']['primary'] }} disabled:opacity-50">
                    Reset password
                </button>
            </form>

            <div class="text-center text-sm {{ $theme['text']['caption'] }}">
                Secured by verified systems
            </div>

        </div>
    </div>

</div>

<script>
function passwordResetForm() {
    return {
        password: '',
        confirm: '',

        get valid() {
            return this.password.length >= 8 && this.password === this.confirm;
        },

        toggle(which) {
            const input = document.querySelector(
                `input[name="${which === 'password' ? 'password' : 'password_confirmation'}"]`
            );
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    }
}
</script>
@endsection

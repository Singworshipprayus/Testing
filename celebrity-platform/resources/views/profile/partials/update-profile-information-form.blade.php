<section class="space-y-8">

    <header class="space-y-2">
        <h2 class="{{ config('theme.text.heading_secondary') }}">
            Profile Information
        </h2>

        <p class="{{ config('theme.text.body_secondary') }}">
            Update your account’s profile information and email address.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="name" value="Name" />
            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-1 block w-full"
                :value="old('name', $user->name)"
                required
                autofocus
            />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input
    id="email"
    name="email"
    type="email"
    class="mt-1 block w-full bg-slate-100 cursor-not-allowed"
    :value="old('email', $user->email)"
    readonly
/>
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 {{ config('theme.text.caption') }}">
                    Your email address is unverified.

                    <button
                        form="send-verification"
                        class="{{ config('theme.text.accent') }} underline ml-1"
                    >
                        Re-send verification email
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <div class="mt-2 text-green-600">
                            Verification link sent.
                        </div>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <button class="{{ config('theme.buttons.primary') }}">
                Save Changes
            </button>

            @if (session('status') === 'profile-updated')
                <span class="{{ config('theme.text.caption') }}">
                    Saved successfully.
                </span>
            @endif
        </div>
    </form>
</section>

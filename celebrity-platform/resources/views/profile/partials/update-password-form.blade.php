<section class="space-y-8">

    <header class="space-y-2">
        <h2 class="{{ config('theme.text.heading_secondary') }}">
            Update Password
        </h2>

        <p class="{{ config('theme.text.body_secondary') }}">
            Use a strong, unique password to keep your account secure.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-6">
        @csrf
        @method('put')

        <div>
            <x-input-label for="current_password" value="Current Password" />
            <x-text-input
                id="current_password"
                name="current_password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="current-password"
            />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password" value="New Password" />
            <x-text-input
                id="password"
                name="password"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
            />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="password_confirmation" value="Confirm Password" />
            <x-text-input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-1 block w-full"
                autocomplete="new-password"
            />
        </div>

        <div class="flex items-center gap-4">
            <button class="{{ config('theme.buttons.primary') }}">
                Update Password
            </button>

            @if (session('status') === 'password-updated')
                <span class="{{ config('theme.text.caption') }}">
                    Password updated.
                </span>
            @endif
        </div>
    </form>
</section>

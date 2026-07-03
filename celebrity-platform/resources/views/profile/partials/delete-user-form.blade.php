<section class="space-y-6">

    <header class="space-y-2">
        <h2 class="text-red-600 font-bold tracking-tight">
            Delete Account
        </h2>

        <p class="{{ config('theme.text.body_secondary') }}">
            This action is irreversible. All your data will be permanently deleted.
        </p>
    </header>

    <button
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="{{ config('theme.buttons.secondary') }} border-red-300 text-red-600"
    >
        Delete Account
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8 space-y-6">
            @csrf
            @method('delete')

            <h2 class="{{ config('theme.text.heading_secondary') }}">
                Confirm Account Deletion
            </h2>

            <p class="{{ config('theme.text.body_secondary') }}">
                Enter your password to permanently delete your account.
            </p>

            <div>
                <x-input-label for="password" value="Password" class="sr-only" />
                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="block w-full"
                    placeholder="Password"
                />
                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="flex justify-end gap-4">
                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="{{ config('theme.buttons.secondary') }}"
                >
                    Cancel
                </button>

                <button class="{{ config('theme.buttons.primary') }} bg-red-600 hover:bg-red-500">
                    Permanently Delete
                </button>
            </div>
        </form>
    </x-modal>
</section>

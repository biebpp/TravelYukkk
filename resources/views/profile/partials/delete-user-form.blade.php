<section class="space-y-6">
    <header>
        <h2 class="text-xl font-bold text-rose-600 dark:text-rose-400 flex items-center gap-2">
            <x-lucide-alert-triangle class="w-5 h-5 text-rose-500" />
            {{ __('Danger Zone: Delete Account') }}
        </h2>

        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            {{ __('Once your account is deleted, all associated profile data and resources will be permanently removed. Before deleting your account, please ensure you have downloaded any needed information.') }}
        </p>
    </header>

    <x-button variant="danger" size="md" type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    >
        <x-lucide-trash-2 class="w-4 h-4" />
        {{ __('Delete Account') }}
    </x-button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100">
            @csrf
            @method('delete')

            <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <x-lucide-alert-circle class="w-5 h-5 text-rose-500" />
                {{ __('Are you sure you want to delete your account?') }}
            </h2>

            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                {{ __('Once your account is deleted, all of its data in the user and profile database will be permanently deleted. Please enter your password to confirm.') }}
            </p>

            <div class="mt-5">
                <x-input-label for="password" value="{{ __('Password') }}" class="sr-only" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full sm:w-3/4"
                    placeholder="{{ __('Enter your current password') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-6 flex justify-end gap-3">
                <x-button variant="secondary" size="md" type="button" x-on:click="$dispatch('close')">
                    {{ __('Cancel') }}
                </x-button>

                <x-button variant="danger" size="md" type="submit">
                    {{ __('Permanently Delete Account') }}
                </x-button>
            </div>
        </form>
    </x-modal>
</section>

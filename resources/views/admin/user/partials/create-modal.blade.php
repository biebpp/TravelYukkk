<x-modal name="create-user-modal" focusable>
    <form method="POST" action="{{ route('admin.users.store') }}" class="p-6 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100">
        @csrf

        <h2 class="text-xl font-bold text-slate-900 dark:text-white">
            {{ __('Create New User') }}
        </h2>

        <div class="mt-4 space-y-4">
            <div>
                <x-input-label for="create_name" :value="__('Name')" />
                <x-text-input id="create_name" name="name" type="text" class="mt-1 block w-full" :value="old('name')"
                    required />
                <div class="validation-error-container">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="create_email" :value="__('Email')" />
                <x-text-input id="create_email" name="email" type="email" class="mt-1 block w-full"
                    :value="old('email')" required />
                <div class="validation-error-container">
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="create_role" :value="__('Role')" />
                <select id="create_role" name="role"
                    class="mt-1 block w-full border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-ocean-4 focus:ring-ocean-4 rounded-xl shadow-sm text-sm"
                    required>
                    <option value="client">{{ __('Client') }}</option>
                    <option value="admin">{{ __('Admin') }}</option>
                </select>
                <div class="validation-error-container">
                    <x-input-error :messages="$errors->get('role')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="create_password" :value="__('Password')" />
                <x-text-input id="create_password" name="password" type="password" class="mt-1 block w-full" required
                    placeholder="••••••••" />
                <div class="validation-error-container">
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <x-button variant="secondary" type="button" x-on:click="$dispatch('close')">
                {{ __('Cancel') }}
            </x-button>

            <x-button variant="primary" type="submit">
                {{ __('Create User') }}
            </x-button>
        </div>
    </form>
</x-modal>

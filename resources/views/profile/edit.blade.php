<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="font-bold text-2xl text-slate-900 dark:text-white leading-tight">
                    {{ __('Settings & Profile') }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                    {{ __('Manage your dashboard theme, personal profile, and security preferences.') }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6 max-w-5xl mx-auto py-2">
        <!-- 1. Theme & Appearance Setting -->
        <div class="p-6 sm:p-8 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm rounded-2xl">
            @include('profile.partials.theme-setting-form')
        </div>

        <!-- 2. Profile Information (Client / Admin Database) -->
        <div class="p-6 sm:p-8 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm rounded-2xl">
            @include('profile.partials.update-profile-information-form')
        </div>

        <!-- 3. Update Password -->
        <div class="p-6 sm:p-8 bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800 shadow-sm rounded-2xl">
            <div class="max-w-2xl">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- 4. Delete Account -->
        <div class="p-6 sm:p-8 bg-white dark:bg-slate-900 border border-rose-100 dark:border-rose-950/50 shadow-sm rounded-2xl">
            <div class="max-w-2xl">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>

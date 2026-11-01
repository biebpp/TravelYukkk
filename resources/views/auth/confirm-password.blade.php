<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Confirm Password</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1 leading-relaxed">
            This is a secure area of the application. Please confirm your password before continuing.
        </p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
        @csrf

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <x-lucide-lock class="w-4 h-4" />
                </div>
                <x-text-input id="password" class="block w-full pl-10"
                    type="password" name="password" placeholder="••••••••" required autocomplete="current-password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="pt-2">
            <x-button variant="primary" class="w-full">
                <x-lucide-shield-alert class="w-4 h-4" />
                <span>{{ __('Confirm') }}</span>
            </x-button>
        </div>
    </form>
</x-guest-layout>

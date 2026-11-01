<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Create an Account</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Join TravelYuk to start booking curated tour packages.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Full Name')" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <x-lucide-user class="w-4 h-4" />
                </div>
                <x-text-input id="name" class="block w-full pl-10" type="text" name="name" :value="old('name')"
                    placeholder="John Doe" required autofocus autocomplete="name" />
            </div>
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <x-lucide-mail class="w-4 h-4" />
                </div>
                <x-text-input id="email" class="block w-full pl-10" type="email" name="email" :value="old('email')"
                    placeholder="name@example.com" required autocomplete="username" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <x-input-label for="password" :value="__('Password')" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <x-lucide-lock class="w-4 h-4" />
                </div>
                <x-text-input id="password" class="block w-full pl-10" type="password" name="password"
                    placeholder="••••••••" required autocomplete="new-password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Confirm Password -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <x-lucide-shield-check class="w-4 h-4" />
                </div>
                <x-text-input id="password_confirmation" class="block w-full pl-10" type="password"
                    name="password_confirmation" placeholder="••••••••" required autocomplete="new-password" />
            </div>
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="pt-2">
            <x-button variant="primary" class="w-full">
                <x-lucide-user-plus class="w-4 h-4" />
                <span>{{ __('Register') }}</span>
            </x-button>
        </div>

        <div class="text-center pt-4 border-t border-slate-100 text-xs sm:text-sm text-slate-500">
            <span>{{ __('Already have an account?') }}</span>
            <a href="{{ route('login') }}" class="font-bold text-ocean-4 hover:text-ocean-5 transition ml-1">
                {{ __('Log in instead') }}
            </a>
        </div>
    </form>
</x-guest-layout>

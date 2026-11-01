<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Welcome Back!</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Sign in to your account to continue your travel plans.</p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <x-lucide-mail class="w-4 h-4" />
                </div>
                <x-text-input id="email" class="block w-full pl-10" type="email" name="email" :value="old('email')"
                    placeholder="name@example.com" required autofocus autocomplete="username" />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <!-- Password -->
        <div>
            <div class="flex items-center justify-between mb-1">
                <x-input-label for="password" :value="__('Password')" class="text-xs font-bold text-slate-700 uppercase tracking-wider" />
                @if (Route::has('password.request'))
                    <a class="text-xs font-medium text-ocean-4 hover:text-ocean-5 transition"
                        href="{{ route('password.request') }}">
                        {{ __('Forgot password?') }}
                    </a>
                @endif
            </div>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <x-lucide-lock class="w-4 h-4" />
                </div>
                <x-text-input id="password" class="block w-full pl-10" type="password" name="password"
                    placeholder="••••••••" required autocomplete="current-password" />
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center cursor-pointer">
                <input id="remember_me" type="checkbox"
                    class="rounded border-slate-300 text-ocean-4 shadow-sm focus:ring-ocean-4 cursor-pointer" name="remember">
                <span class="ms-2 text-xs sm:text-sm text-slate-600 select-none">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="pt-2">
            <x-button variant="primary" class="w-full">
                <x-lucide-log-in class="w-4 h-4" />
                <span>{{ __('Log in') }}</span>
            </x-button>
        </div>

        <div class="text-center pt-4 border-t border-slate-100 text-xs sm:text-sm text-slate-500">
            <span>{{ __("Don't have an account?") }}</span>
            <a href="{{ route('register') }}" class="font-bold text-ocean-4 hover:text-ocean-5 transition ml-1">
                {{ __('Create an Account') }}
            </a>
        </div>
    </form>
</x-guest-layout>

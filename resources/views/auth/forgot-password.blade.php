<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Forgot Password?</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1 leading-relaxed">
            No worries! Enter your account email address and we'll send you a password reset link.
        </p>
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email Address')" class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" />
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <x-lucide-mail class="w-4 h-4" />
                </div>
                <x-text-input id="email" class="block w-full pl-10" type="email" name="email" :value="old('email')"
                    placeholder="name@example.com" required autofocus />
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div class="pt-2">
            <x-button variant="primary" class="w-full">
                <x-lucide-send class="w-4 h-4" />
                <span>{{ __('Send Reset Link') }}</span>
            </x-button>
        </div>

        <div class="text-center pt-4 border-t border-slate-100 text-xs sm:text-sm text-slate-500">
            <span>{{ __('Remembered your password?') }}</span>
            <a href="{{ route('login') }}" class="font-bold text-ocean-4 hover:text-ocean-5 transition ml-1">
                {{ __('Back to Login') }}
            </a>
        </div>
    </form>
</x-guest-layout>

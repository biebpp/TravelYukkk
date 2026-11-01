<x-guest-layout>
    <div class="mb-6">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Verify Your Email</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1 leading-relaxed">
            Thanks for signing up! Before getting started, please verify your email address by clicking the link we just sent you.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-700 leading-relaxed">
            A new verification link has been sent to the email address you provided during registration.
        </div>
    @endif

    <div class="space-y-4 pt-2">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-button variant="primary" class="w-full">
                <x-lucide-mail class="w-4 h-4" />
                <span>{{ __('Resend Verification Email') }}</span>
            </x-button>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center pt-2">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-500 hover:text-rose-600 transition">
                <x-lucide-log-out class="w-3.5 h-3.5" />
                <span>{{ __('Log Out') }}</span>
            </button>
        </form>
    </div>
</x-guest-layout>

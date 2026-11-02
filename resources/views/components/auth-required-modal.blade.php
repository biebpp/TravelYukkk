<x-modal name="auth-required-modal" class="!z-[70]" focusable maxWidth="md">
    <div class="p-6 sm:p-7 text-center">
        <div class="w-16 h-16 rounded-2xl bg-amber-50 text-summer-1 flex items-center justify-center mx-auto mb-4 border border-amber-200/60 shadow-sm">
            <x-lucide-user-plus class="w-8 h-8" />
        </div>

        <h3 class="text-xl font-bold text-slate-900 leading-snug">
            {{ __('Sign In to Continue Booking') }}
        </h3>
        
        <p class="text-xs sm:text-sm text-slate-500 max-w-sm mx-auto mt-2 leading-relaxed">
            {{ __('You need an active TravelYuk account to reserve and complete your tour booking.') }}
        </p>

        <div class="mt-6 flex flex-col sm:flex-row items-center justify-center gap-3">
            <a href="{{ route('login') }}"
               class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-ocean-4 hover:bg-ocean-5 text-white text-xs sm:text-sm font-bold shadow-md shadow-ocean-4/20 transition">
                {{ __('Sign In') }}
            </a>
            <a href="{{ route('register') }}"
               class="w-full sm:w-auto px-6 py-2.5 rounded-xl bg-summer-1 hover:bg-orange-600 text-white text-xs sm:text-sm font-bold shadow-md shadow-orange-500/20 transition">
                {{ __('Create Account') }}
            </a>
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100">
            <button type="button" x-on:click="$dispatch('close')"
                    class="text-xs text-slate-400 hover:text-slate-600 font-medium transition">
                {{ __('Continue Browsing') }}
            </button>
        </div>
    </div>
</x-modal>


<x-modal name="decline-booking-modal" focusable maxWidth="md">
    <form 
        method="post" 
        x-bind:action="`/admin/booking/${selectedBooking.id}`"
        class="p-6 sm:p-7"
    >
        @csrf
        @method('patch')
        <input type="hidden" name="status" value="declined">

        <div class="flex items-start justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <x-lucide-x-circle class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-rose-600 uppercase">Reservation Decision</span>
                    <h2 class="text-xl font-bold text-slate-900 leading-snug">{{ __('Decline Booking') }}</h2>
                </div>
            </div>
            <button type="button" x-on:click="$dispatch('close')"
                class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>

        <div class="mt-5 space-y-4">
            <div class="p-4 bg-slate-50 border border-slate-100 rounded-xl space-y-2 text-xs sm:text-sm text-slate-700">
                <div class="flex items-center justify-between">
                    <span class="text-slate-400">{{ __('Customer Name:') }}</span>
                    <span class="font-bold text-slate-900" x-text="selectedBooking.name"></span>
                </div>
                <template x-if="selectedBooking.bundle">
                    <div class="flex items-center justify-between border-t border-slate-100 pt-2">
                        <span class="text-slate-400">{{ __('Tour Package:') }}</span>
                        <span class="font-bold text-slate-700" x-text="selectedBooking.bundle ? selectedBooking.bundle.name : ''"></span>
                    </div>
                </template>
                <template x-if="selectedBooking.date">
                    <div class="flex items-center justify-between border-t border-slate-100 pt-2">
                        <span class="text-slate-400">{{ __('Booking Date:') }}</span>
                        <span class="font-semibold text-slate-800" x-text="selectedBooking.date"></span>
                    </div>
                </template>
            </div>

            <p class="text-xs text-rose-600 font-medium leading-relaxed">
                {{ __('This will decline the booking request and release any reserved slots back into the bundle.') }}
            </p>
        </div>

        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <button 
                type="button" 
                x-on:click="$dispatch('close')" 
                class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold transition"
            >
                {{ __('Cancel') }}
            </button>

            <button 
                type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold tracking-wide shadow-md shadow-rose-600/25 transition"
            >
                <x-lucide-x class="w-4 h-4" />
                <span>{{ __('Decline Booking') }}</span>
            </button>
        </div>
    </form>
</x-modal>

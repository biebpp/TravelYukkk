<x-modal name="decline-booking-modal" focusable maxWidth="md">
    <form 
        method="post" 
        x-bind:action="`/admin/booking/${selectedBooking.id}`"
        class="p-6 sm:p-7 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100"
    >
        @csrf
        @method('patch')
        <input type="hidden" name="status" value="declined">

        <div class="flex items-start justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                    <x-lucide-x-circle class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-rose-600 dark:text-rose-400 uppercase">Reservation Decision</span>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white leading-snug">{{ __('Decline Booking') }}</h2>
                </div>
            </div>
            <button type="button" x-on:click="$dispatch('close')"
                class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>

        <div class="mt-5 space-y-4">
            <div class="p-4 bg-slate-50 dark:bg-slate-800/80 border border-slate-100 dark:border-slate-700/80 rounded-xl space-y-2 text-xs sm:text-sm text-slate-700 dark:text-slate-200">
                <div class="flex items-center justify-between">
                    <span class="text-slate-400">{{ __('Customer Name:') }}</span>
                    <span class="font-bold text-slate-900 dark:text-white" x-text="selectedBooking.name"></span>
                </div>
                <template x-if="selectedBooking.bundle">
                    <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-700/60 pt-2">
                        <span class="text-slate-400">{{ __('Tour Package:') }}</span>
                        <span class="font-bold text-slate-700 dark:text-slate-300" x-text="selectedBooking.bundle ? selectedBooking.bundle.name : ''"></span>
                    </div>
                </template>
                <template x-if="selectedBooking.date">
                    <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-700/60 pt-2">
                        <span class="text-slate-400">{{ __('Booking Date:') }}</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200" x-text="selectedBooking.date"></span>
                    </div>
                </template>
            </div>

            <p class="text-xs text-rose-600 dark:text-rose-400 font-medium leading-relaxed">
                {{ __('This will decline the booking request and release any reserved slots back into the bundle.') }}
            </p>
        </div>

        <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
            <x-button variant="secondary" type="button" x-on:click="$dispatch('close')">
                {{ __('Cancel') }}
            </x-button>

            <x-button variant="danger" type="submit">
                <x-lucide-x class="w-4 h-4" />
                {{ __('Decline Request') }}
            </x-button>
        </div>
    </form>
</x-modal>

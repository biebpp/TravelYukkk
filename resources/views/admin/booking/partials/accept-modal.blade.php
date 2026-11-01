<x-modal name="accept-booking-modal" focusable maxWidth="2xl">
    <form 
        method="post" 
        x-bind:action="`/admin/booking/${selectedBooking.id}`"
        class="p-6 sm:p-7 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100"
    >
        @csrf
        @method('patch')
        <input type="hidden" name="status" value="accepted">

        <div class="flex items-start justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                    <x-lucide-check-circle class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-emerald-600 dark:text-emerald-400 uppercase">Reservation Approval</span>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white leading-snug">{{ __('Accept Booking') }}</h2>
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
                        <span class="font-bold text-ocean-4 dark:text-ocean-3" x-text="selectedBooking.bundle ? selectedBooking.bundle.name : ''"></span>
                    </div>
                </template>
                <template x-if="selectedBooking.date">
                    <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-700/60 pt-2">
                        <span class="text-slate-400">{{ __('Travel Date:') }}</span>
                        <span class="font-semibold text-slate-800 dark:text-slate-200" x-text="selectedBooking.date"></span>
                    </div>
                </template>
                <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-700/60 pt-2">
                    <span class="text-slate-400">{{ __('Slots Booked:') }}</span>
                    <span class="font-bold text-slate-800 dark:text-slate-200"><span x-text="selectedBooking.slots_count || 1"></span> seat(s)</span>
                </div>
                <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-700/60 pt-2">
                    <span class="text-slate-400">{{ __('Standard Total:') }}</span>
                    <span class="font-semibold text-slate-700 dark:text-slate-300">Rp <span x-text="new Intl.NumberFormat('id-ID').format((selectedBooking.bundle ? selectedBooking.bundle.price : 0) * (selectedBooking.slots_count || 1))"></span></span>
                </div>
                <template x-if="selectedBooking.discount_amount > 0">
                    <div class="flex items-center justify-between border-t border-slate-100 dark:border-slate-700/60 pt-2 text-emerald-600 dark:text-emerald-400">
                        <span class="font-medium">{{ __('Special Offer Discount:') }}</span>
                        <span class="font-bold">-Rp <span x-text="new Intl.NumberFormat('id-ID').format(selectedBooking.discount_amount)"></span></span>
                    </div>
                </template>
            </div>

            <!-- Financial Arrangement (Side-by-side row) -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Deal Price Field -->
                <div class="p-4 rounded-xl border border-amber-200 dark:border-amber-900/60 bg-amber-50/50 dark:bg-amber-950/30">
                    <div class="flex items-center gap-2 mb-1.5">
                        <x-lucide-tag class="w-4 h-4 text-amber-600 dark:text-amber-400" />
                        <label for="accept_custom_price" class="block text-xs font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wider">
                            {{ __('Custom Deal Price (Optional)') }}
                        </label>
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-2.5">
                        {{ __('Special agreed price with client. Overrides the transaction nominal.') }}
                    </p>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-bold text-slate-400 pointer-events-none">Rp</span>
                        <x-text-input 
                            id="accept_custom_price" 
                            name="custom_price" 
                            type="number" 
                            step="1" 
                            class="pl-9 w-full text-sm font-bold bg-white dark:bg-slate-900" 
                            x-model="selectedBooking.custom_price" 
                            placeholder="Leave empty for standard" 
                        />
                    </div>
                </div>

                <!-- Outcome / Operational Cost Field -->
                <div class="p-4 rounded-xl border border-rose-200 dark:border-rose-900/60 bg-rose-50/50 dark:bg-rose-950/30">
                    <div class="flex items-center gap-2 mb-1.5">
                        <x-lucide-receipt class="w-4 h-4 text-rose-600 dark:text-rose-400" />
                        <label for="accept_outcome" class="block text-xs font-bold text-slate-800 dark:text-slate-100 uppercase tracking-wider">
                            {{ __('Outcome / Operational Cost') }}
                        </label>
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mb-2.5">
                        {{ __('Direct operational cost. Must be at least 50% of bundle price.') }}
                    </p>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-xs font-bold text-slate-400 pointer-events-none">Rp</span>
                        <x-text-input 
                            id="accept_outcome" 
                            name="outcome" 
                            type="number" 
                            step="1" 
                            x-bind:min="selectedBooking.bundle ? Math.round(selectedBooking.bundle.price * 0.5 * (selectedBooking.slots_count || 1)) : 0"
                            class="pl-9 w-full text-sm font-bold bg-white dark:bg-slate-900" 
                            x-model="selectedBooking.outcome" 
                            required 
                        />
                    </div>
                    <template x-if="selectedBooking.bundle">
                        <p class="text-[11px] text-rose-600 dark:text-rose-400 mt-1.5 font-medium">
                            Min: Rp <span x-text="new Intl.NumberFormat('id-ID').format(Math.round(selectedBooking.bundle.price * 0.5 * (selectedBooking.slots_count || 1)))"></span> (50% threshold)
                        </p>
                    </template>
                </div>
            </div>

            <!-- Projected Financial Calculation -->
            <div class="p-3 bg-ocean-0/40 dark:bg-slate-800/60 border border-ocean-1 dark:border-slate-700 rounded-xl flex items-center justify-between text-xs">
                <span class="font-medium text-slate-600 dark:text-slate-300">{{ __('Estimated Net Profit from this Booking:') }}</span>
                <span class="font-bold text-emerald-600 dark:text-emerald-400 text-sm">
                    Rp <span x-text="new Intl.NumberFormat('id-ID').format(
                        (selectedBooking.custom_price !== null && selectedBooking.custom_price !== '' ? Number(selectedBooking.custom_price) : Number(selectedBooking.nominal || 0)) - Number(selectedBooking.outcome || 0)
                    )"></span>
                </span>
            </div>

            <p class="text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                {{ __('Accepting this booking will create a verified transaction, log the outcome expense, and confirm the client ticket.') }}
            </p>
        </div>

        <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
            <x-button variant="secondary" type="button" x-on:click="$dispatch('close')">
                {{ __('Cancel') }}
            </x-button>

            <x-button 
                variant="success" 
                type="submit" 
                x-bind:disabled="selectedBooking.bundle && Number(selectedBooking.outcome || 0) < Math.round(selectedBooking.bundle.price * 0.5 * (selectedBooking.slots_count || 1))"
            >
                <x-lucide-check class="w-4 h-4" />
                {{ __('Confirm & Accept') }}
            </x-button>
        </div>
    </form>
</x-modal>

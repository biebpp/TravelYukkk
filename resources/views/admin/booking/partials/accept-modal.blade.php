<x-modal name="accept-booking-modal" focusable maxWidth="md">
    <form 
        method="post" 
        x-bind:action="`/admin/booking/${selectedBooking.id}`"
        class="p-6 sm:p-7"
    >
        @csrf
        @method('patch')
        <input type="hidden" name="status" value="accepted">

        <div class="flex items-start justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                    <x-lucide-check-circle class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-emerald-600 uppercase">Reservation Approval</span>
                    <h2 class="text-xl font-bold text-slate-900 leading-snug">{{ __('Accept Booking') }}</h2>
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
                        <span class="font-bold text-ocean-4" x-text="selectedBooking.bundle ? selectedBooking.bundle.name : ''"></span>
                    </div>
                </template>
                <template x-if="selectedBooking.date">
                    <div class="flex items-center justify-between border-t border-slate-100 pt-2">
                        <span class="text-slate-400">{{ __('Travel Date:') }}</span>
                        <span class="font-semibold text-slate-800" x-text="selectedBooking.date"></span>
                    </div>
                </template>
                <div class="flex items-center justify-between border-t border-slate-100 pt-2">
                    <span class="text-slate-400">{{ __('Slots Booked:') }}</span>
                    <span class="font-bold text-slate-800"><span x-text="selectedBooking.slots_count || 1"></span> seat(s)</span>
                </div>
                <div class="flex items-center justify-between border-t border-slate-100 pt-2">
                    <span class="text-slate-400">{{ __('Standard Total:') }}</span>
                    <span class="font-black text-ocean-5">Rp <span x-text="Number(selectedBooking.nominal || 0).toLocaleString('id-ID')"></span></span>
                </div>
            </div>

            <!-- Custom Deal Price Input -->
            <div class="p-3.5 bg-amber-50/80 border border-amber-200/80 rounded-xl space-y-2">
                <div class="flex items-center gap-1.5">
                    <x-lucide-badge-percent class="w-4 h-4 text-summer-1" />
                    <span class="text-xs font-bold text-amber-950 uppercase tracking-wide">{{ __('Custom Deal Price (Optional)') }}</span>
                </div>
                <p class="text-[11px] text-amber-900/80 leading-relaxed">
                    {{ __('If you made a special deal with this customer, input the custom price below to override the transaction amount.') }}
                </p>
                <div>
                    <x-text-input 
                        name="custom_price" 
                        type="number" 
                        step="1"
                        min="0"
                        placeholder="e.g. 1500000" 
                        class="w-full text-sm font-semibold"
                        x-model="selectedBooking.custom_price"
                    />
                    <p class="text-[10px] text-slate-400 mt-1">Leave empty to accept with standard total.</p>
                </div>
            </div>

            <!-- Booking Outcome / Operational Cost Input -->
            <div class="p-3.5 bg-rose-50/70 border border-rose-200/80 rounded-xl space-y-2">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <x-lucide-receipt class="w-4 h-4 text-rose-600" />
                        <span class="text-xs font-bold text-rose-950 uppercase tracking-wide">{{ __('Operational Cost / Outcome (Rp)') }}</span>
                    </div>
                    <span class="text-[11px] text-rose-700 font-semibold">Expense per booking</span>
                </div>
                <p class="text-[11px] text-rose-900/80 leading-relaxed">
                    {{ __('Estimated operational expenses for this booking (transport, guide, tickets, meals). Used to calculate net profit.') }}
                </p>
                <div>
                    <x-text-input 
                        name="outcome" 
                        type="number" 
                        step="1"
                        min="0"
                        placeholder="e.g. 900000" 
                        class="w-full text-sm font-semibold"
                        x-model="selectedBooking.outcome"
                    />
                    <div class="flex items-center justify-between text-[11px] text-slate-500 mt-1.5">
                        <span>Projected Net Profit:</span>
                        <span class="font-bold text-emerald-700">
                            Rp <span x-text="Number(Math.max(0, (selectedBooking.custom_price || selectedBooking.nominal || 0) - (selectedBooking.outcome || 0))).toLocaleString('id-ID')"></span>
                        </span>
                    </div>
                </div>
            </div>

            <p class="text-xs text-slate-500 leading-relaxed">
                {{ __('This will approve the booking request, confirm the transaction, and mark status as accepted.') }}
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
                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold tracking-wide shadow-md shadow-emerald-600/25 transition"
            >
                <x-lucide-check class="w-4 h-4" />
                <span>{{ __('Accept Booking') }}</span>
            </button>
        </div>
    </form>
</x-modal>

<x-modal name="payment-modal" focusable maxWidth="lg">
    <form method="POST" x-bind:action="`/client/booking/${selectedUser.id}/status`" class="p-6 sm:p-7 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100">
        @csrf
        @method('PATCH')

        <div class="flex items-start justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-summer-2/20 dark:bg-amber-950/60 text-summer-1 dark:text-amber-400 flex items-center justify-center shrink-0">
                    <x-lucide-credit-card class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-summer-1 dark:text-amber-400 uppercase">Payment Confirmation</span>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white leading-snug" x-text="'Bundle : ' + (selectedUser.bundle_name || 'Tour')"></h2>
                </div>
            </div>
            <button type="button" x-on:click="$dispatch('close')"
                class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>

        <div class="mt-5 space-y-4 text-sm">
            <div class="grid grid-cols-2 gap-3">
                <div class="p-3.5 rounded-xl bg-ocean-0/60 dark:bg-slate-800 border border-ocean-1 dark:border-slate-700">
                    <div class="flex items-center gap-1.5 text-ocean-4 dark:text-ocean-3 text-xs font-medium mb-1">
                        <x-lucide-banknote class="w-4 h-4" />
                        <span>Total Price</span>
                    </div>
                    <p class="text-lg font-black text-ocean-5 dark:text-ocean-2">
                        Rp <span x-text="Number(selectedUser.price || 0).toLocaleString('id-ID')"></span>
                    </p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                    <div class="flex items-center gap-1.5 text-slate-500 dark:text-slate-400 text-xs font-medium mb-1">
                        <x-lucide-receipt class="w-4 h-4" />
                        <span>Transaction ID</span>
                    </div>
                    <p class="text-xs sm:text-sm font-bold text-slate-800 dark:text-slate-100 font-mono mt-1">
                        TR-{{ time() }}
                    </p>
                </div>
            </div>

            <div>
                <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider block mb-2">
                    Included Destinations
                </span>
                <div class="flex flex-wrap gap-2 p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 min-h-[46px] items-center">
                    <template x-if="selectedUser.destinations && selectedUser.destinations.length">
                        <div class="flex flex-wrap gap-1.5 w-full">
                            <template x-for="dest in selectedUser.destinations" :key="dest.id">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-600 shadow-sm">
                                    <x-lucide-map-pin class="w-3 h-3 text-ocean-4 dark:text-ocean-3" />
                                    <span x-text="dest.name"></span>
                                </span>
                            </template>
                        </div>
                    </template>
                    <template x-if="!selectedUser.destinations || !selectedUser.destinations.length">
                        <p class="text-xs text-slate-400">No destinations listed</p>
                    </template>
                </div>
            </div>

            <div class="space-y-1.5">
                <label for="payment-method-select" class="block text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                    Select Payment Method
                </label>
                <div class="relative">
                    <select id="payment-method-select" name="payment" class="w-full text-sm rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 py-2.5 px-3 focus:outline-none focus:border-ocean-4 focus:ring-1 focus:ring-ocean-4 shadow-sm" required>
                        <option value="bank_transfer">Bank Transfer (BCA, Mandiri, BRI)</option>
                        <option value="qris">QRIS (GoPay, OVO, ShopeePay)</option>
                        <option value="credit_card">Credit / Debit Card</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3">
            <x-button variant="secondary" type="button" x-on:click="$dispatch('close')">
                Cancel
            </x-button>

            <x-button variant="ocean" type="submit">
                <x-lucide-check-circle class="w-4 h-4" />
                <span>Confirm Payment</span>
            </x-button>
        </div>
    </form>
</x-modal>

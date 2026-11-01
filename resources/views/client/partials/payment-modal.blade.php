<x-modal name="payment-modal" focusable maxWidth="lg">
    <form method="POST" x-bind:action="`/client/booking/${selectedUser.id}/status`" class="p-6 sm:p-7">
        @csrf
        @method('PATCH')

        <div class="flex items-start justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-summer-2/20 text-summer-1 flex items-center justify-center shrink-0">
                    <x-lucide-credit-card class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-summer-1 uppercase">Payment Confirmation</span>
                    <h2 class="text-xl font-bold text-slate-900 leading-snug" x-text="'Bundle : ' + (selectedUser.bundle_name || 'Tour')"></h2>
                </div>
            </div>
            <button type="button" x-on:click="$dispatch('close')"
                class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>

        <div class="mt-5 space-y-4 text-sm">
            <div class="grid grid-cols-2 gap-3">
                <div class="p-3.5 rounded-xl bg-ocean-0/60 border border-ocean-1">
                    <div class="flex items-center gap-1.5 text-ocean-4 text-xs font-medium mb-1">
                        <x-lucide-banknote class="w-4 h-4" />
                        <span>Total Price</span>
                    </div>
                    <p class="text-lg font-black text-ocean-5">
                        Rp <span x-text="Number(selectedUser.price || 0).toLocaleString('id-ID')"></span>
                    </p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center gap-1.5 text-slate-500 text-xs font-medium mb-1">
                        <x-lucide-receipt class="w-4 h-4" />
                        <span>Transaction ID</span>
                    </div>
                    <p class="text-xs sm:text-sm font-bold text-slate-800 font-mono mt-1">
                        TR-{{ time() }}
                    </p>
                </div>
            </div>

            <div>
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">
                    Included Destinations
                </span>
                <div class="flex flex-wrap gap-2 p-3.5 rounded-xl bg-slate-50 border border-slate-100 min-h-[46px] items-center">
                    <template x-if="selectedUser.destinations && selectedUser.destinations.length">
                        <template x-for="destination in selectedUser.destinations" :key="destination.id">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold bg-white text-ocean-5 border border-ocean-1 shadow-sm">
                                <x-lucide-map-pin class="w-3.5 h-3.5 text-ocean-3" />
                                <span x-text="destination.name"></span>
                            </span>
                        </template>
                    </template>
                    <template x-if="!selectedUser.destinations || !selectedUser.destinations.length">
                        <span class="text-xs text-slate-400 italic">No destinations attached.</span>
                    </template>
                </div>
            </div>

            <div>
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">
                    Description
                </span>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-600 leading-relaxed max-h-24 overflow-y-auto">
                    <p x-text="selectedUser.description || 'No special instructions.'"></p>
                </div>
            </div>

            <div>
                <label for="payment_method" class="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">
                    Select Payment Method
                </label>
                <div class="relative">
                    <select id="payment_method" name="payment_method"
                        class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-800 focus:outline-none focus:border-ocean-4 focus:ring-1 focus:ring-ocean-4 shadow-sm">
                        <option value="BCA Virtual Account">Bank BCA (Virtual Account)</option>
                        <option value="Mandiri Virtual Account">Bank Mandiri (Virtual Account)</option>
                        <option value="BRI Virtual Account">Bank BRI (Virtual Account)</option>
                        <option value="BNI Virtual Account">Bank BNI (Virtual Account)</option>
                        <option value="QRIS">QRIS (Gopay, OVO, ShopeePay, Dana)</option>
                        <option value="Credit Card">Credit / Debit Card</option>
                    </select>
                </div>
            </div>
        </div>

        <input type="hidden" name="status" value="pending">
        <input type="hidden" name="bundle_id" :value="selectedUser.bundle_id">
        <input type="hidden" name="transaction_id" value="TR-{{ time() }}">
        <input type="hidden" name="price" :value="selectedUser.price">

        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <button type="button" x-on:click="$dispatch('close')"
                class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold transition">
                {{ __('Cancel') }}
            </button>

            <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-summer-1 hover:bg-orange-600 text-white text-xs sm:text-sm font-bold tracking-wide shadow-md shadow-orange-500/25 transition">
                <x-lucide-check-circle class="w-4 h-4" />
                <span>{{ __('Pay Booking') }}</span>
            </button>
        </div>
    </form>
</x-modal>

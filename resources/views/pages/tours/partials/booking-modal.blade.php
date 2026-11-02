<x-modal name="book-tour-modal" focusable maxWidth="xl">
    <div class="p-6 sm:p-7">
        <div class="flex items-start justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-summer-1/15 text-summer-1 flex items-center justify-center shrink-0">
                    <x-lucide-calendar-check class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-summer-1 uppercase">Booking Reservation</span>
                    <h2 class="text-xl font-bold text-slate-900 leading-snug" x-text="selectedTour.name"></h2>
                    <p class="text-xs text-slate-500 mt-0.5" x-show="selectedTour.destination" x-text="selectedTour.destination?.name + ' (' + (selectedTour.destination?.address || '') + ')'"></p>
                </div>
            </div>
            <button type="button" x-on:click="$dispatch('close')"
                class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>

        @guest
            <div class="py-10 text-center space-y-4">
                <div class="w-16 h-16 rounded-2xl bg-ocean-0 text-ocean-4 flex items-center justify-center mx-auto">
                    <x-lucide-user-round class="w-8 h-8" />
                </div>
                <div>
                    <h3 class="text-lg font-bold text-slate-900">Sign in to Book This Tour</h3>
                    <p class="text-xs sm:text-sm text-slate-500 max-w-sm mx-auto mt-1">
                        Please log in to your TravelYuk account to complete this single-destination tour reservation.
                    </p>
                </div>
                <div class="flex items-center justify-center gap-3 pt-2">
                    <a href="{{ route('login') }}"
                        class="px-6 py-2.5 rounded-xl bg-ocean-4 hover:bg-ocean-5 text-white text-xs sm:text-sm font-bold shadow-md shadow-ocean-4/20 transition">
                        Log In
                    </a>
                    <a href="{{ route('register') }}"
                        class="px-6 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-bold transition">
                        Create Account
                    </a>
                </div>
            </div>
        @else
            <form method="POST" action="{{ route('client.booking.store') }}" class="mt-5 space-y-5">
                @csrf
                <input type="hidden" name="bundle_id" :value="selectedTour.id" />

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Guest Name -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Guest Name <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="name" required
                            value="{{ Auth::user()->name }}"
                            class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-ocean-4 focus:ring-ocean-4"
                            placeholder="Full name according to ID" />
                    </div>

                    <!-- Phone Number -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            WhatsApp / Phone <span class="text-rose-500">*</span>
                        </label>
                        <input type="tel" name="phone" required
                            value="{{ Auth::user()->client->contact ?? Auth::user()->client->phone_number ?? '' }}"
                            class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-ocean-4 focus:ring-ocean-4"
                            placeholder="08123456789" />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Tour Date -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Tour Date <span class="text-rose-500">*</span>
                        </label>
                        <input type="date" name="date" required
                            min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                            value="{{ date('Y-m-d', strtotime('+2 days')) }}"
                            class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-ocean-4 focus:ring-ocean-4" />
                    </div>

                    <!-- Number of Slots -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Total Travelers / Slots <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex items-center border border-slate-200 rounded-xl overflow-hidden bg-white">
                            <button type="button" x-on:click="decrementSlots()"
                                class="px-3.5 py-2.5 text-slate-600 hover:bg-slate-100 transition font-bold text-sm">
                                -
                            </button>
                            <input type="number" name="slots_count" min="1"
                                :max="selectedTour.slot !== null ? selectedTour.slot : 99"
                                x-model.number="bookingSlots"
                                class="w-full py-2 text-center text-xs sm:text-sm font-bold text-slate-800 border-none focus:ring-0 focus:outline-none" />
                            <button type="button" x-on:click="incrementSlots()"
                                class="px-3.5 py-2.5 text-slate-600 hover:bg-slate-100 transition font-bold text-sm">
                                +
                            </button>
                        </div>
                        <span class="text-[11px] text-slate-400 mt-1 block">
                            Max available: <strong x-text="selectedTour.slot ?? 'Unlimited'"></strong> seats
                        </span>
                    </div>
                </div>

                <!-- Special Discount Banner -->
                <template x-if="isDiscountActive">
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-between text-xs text-amber-900">
                        <div class="flex items-center gap-2">
                            <x-lucide-badge-percent class="w-4 h-4 text-summer-1 shrink-0" />
                            <span>
                                Group Offer Applied! Saved <strong x-text="selectedTour.discount_rate"></strong>% for booking <span x-text="bookingSlots"></span> slots.
                            </span>
                        </div>
                        <span class="font-bold text-emerald-600">
                            -Rp <span x-text="Number(calculatedDiscount).toLocaleString('id-ID')"></span>
                        </span>
                    </div>
                </template>

                <!-- Payment Method Selection -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Payment Method <span class="text-rose-500">*</span>
                    </label>
                    <select name="payment_method" required
                        class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-ocean-4 focus:ring-ocean-4">
                        <option value="BCA Virtual Account">BCA Virtual Account</option>
                        <option value="Mandiri Virtual Account">Mandiri Virtual Account</option>
                        <option value="BRI Virtual Account">BRI Virtual Account</option>
                        <option value="BNI Virtual Account">BNI Virtual Account</option>
                        <option value="QRIS Instant Pay">QRIS (Gopay, OVO, ShopeePay, Dana)</option>
                        <option value="Credit / Debit Card">Credit / Debit Card</option>
                    </select>
                </div>

                <!-- Payment Timing Action -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Payment Option
                    </label>
                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition"
                            :class="paymentAction === 'pay_now' ? 'bg-ocean-0/50 border-ocean-4 text-ocean-5 font-bold' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                            <input type="radio" name="payment_action" value="pay_now" x-model="paymentAction" class="text-ocean-4 focus:ring-ocean-4" />
                            <div>
                                <span class="block">Pay Now</span>
                                <span class="text-[10px] font-normal opacity-75">Instant auto-confirmation</span>
                            </div>
                        </label>
                        <label class="flex items-center gap-2.5 p-3 rounded-xl border cursor-pointer transition"
                            :class="paymentAction === 'pay_later' ? 'bg-ocean-0/50 border-ocean-4 text-ocean-5 font-bold' : 'border-slate-200 text-slate-600 hover:bg-slate-50'">
                            <input type="radio" name="payment_action" value="pay_later" x-model="paymentAction" class="text-ocean-4 focus:ring-ocean-4" />
                            <div>
                                <span class="block">Pay Later</span>
                                <span class="text-[10px] font-normal opacity-75">Reserve now, pay in 24h</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Notes / Special Request -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Special Requests / Notes (Optional)
                    </label>
                    <textarea name="notes" rows="2"
                        class="w-full text-xs sm:text-sm rounded-xl border-slate-200 focus:border-ocean-4 focus:ring-ocean-4"
                        placeholder="Dietary requests, pickup address notes, or special requirements..."></textarea>
                </div>

                <!-- Summary Total Price -->
                <div class="p-4 rounded-xl bg-slate-900 text-white flex items-center justify-between">
                    <div>
                        <span class="text-[11px] text-slate-400 uppercase tracking-wider font-semibold block">Total Payment</span>
                        <div class="text-xs text-slate-300">
                            <span x-text="bookingSlots"></span> traveler(s) × Rp <span x-text="Number(selectedTour.price || 0).toLocaleString('id-ID')"></span>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-xl font-black text-amber-400">
                            Rp <span x-text="Number(calculatedTotal).toLocaleString('id-ID')"></span>
                        </p>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" x-on:click="$dispatch('close')"
                        class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold transition">
                        Cancel
                    </button>
                    <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-summer-1 hover:bg-orange-600 text-white text-xs sm:text-sm font-bold tracking-wide shadow-md shadow-orange-500/25 transition">
                        <x-lucide-check-circle class="w-4 h-4" />
                        <span>Confirm Reservation</span>
                    </button>
                </div>
            </form>
        @endguest
    </div>
</x-modal>


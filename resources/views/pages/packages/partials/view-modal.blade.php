<x-modal name="view-bundle-modal" focusable maxWidth="lg">
    <div class="p-6 sm:p-7">
        <div class="flex items-start justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-ocean-1/60 text-ocean-4 flex items-center justify-center shrink-0">
                    <x-lucide-compass class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-ocean-4 uppercase">Package Detail</span>
                    <h2 class="text-xl font-bold text-slate-900 leading-snug" x-text="selectedBundle.name"></h2>
                </div>
            </div>
            <button type="button" x-on:click="$dispatch('close')"
                class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>

        <div class="mt-5 space-y-5 text-sm">
            <div class="grid grid-cols-2 gap-3">
                <div class="p-3.5 rounded-xl bg-ocean-0/60 border border-ocean-1">
                    <div class="flex items-center gap-1.5 text-ocean-4 text-xs font-medium mb-1">
                        <x-lucide-banknote class="w-4 h-4" />
                        <span>Price per Person</span>
                    </div>
                    <p class="text-lg font-black text-ocean-5">
                        Rp <span x-text="Number(selectedBundle.price || 0).toLocaleString('id-ID')"></span>
                    </p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center gap-1.5 text-slate-500 text-xs font-medium mb-1">
                        <x-lucide-users class="w-4 h-4" />
                        <span>Available Slots</span>
                    </div>
                    <p class="text-lg font-black text-slate-800">
                        <span x-text="selectedBundle.slot ?? 'Unlimited'"></span>
                        <span class="text-xs font-normal text-slate-500 ml-0.5">seats left</span>
                    </p>
                </div>
            </div>

            <template x-if="selectedBundle.discount_min_slots && selectedBundle.discount_rate">
                <div class="p-3.5 rounded-xl bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200/80 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-summer-1/20 text-summer-1 flex items-center justify-center font-bold">
                            <x-lucide-badge-percent class="w-4 h-4" />
                        </div>
                        <div>
                            <span class="font-bold text-amber-950 block">Special Offer Active!</span>
                            <span class="text-amber-800 text-[11px]">Book <strong x-text="selectedBundle.discount_min_slots"></strong> or more slots and save <strong x-text="selectedBundle.discount_rate"></strong>%</span>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-summer-1 text-white text-xs font-black shadow-sm">
                        <span x-text="selectedBundle.discount_rate"></span>% OFF
                    </span>
                </div>
            </template>

            <div>
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">
                    Included Destinations
                </span>
                <div class="flex flex-wrap gap-2 p-3.5 rounded-xl bg-slate-50 border border-slate-100 min-h-[50px] items-center">
                    <template x-if="selectedBundle.destinations && selectedBundle.destinations.length">
                        <template x-for="destination in selectedBundle.destinations" :key="destination.id">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold bg-white text-ocean-5 border border-ocean-1 shadow-sm">
                                <x-lucide-map-pin class="w-3.5 h-3.5 text-ocean-3" />
                                <span x-text="destination.name"></span>
                            </span>
                        </template>
                    </template>
                    <template x-if="!selectedBundle.destinations || !selectedBundle.destinations.length">
                        <span class="text-xs text-slate-400 italic">No specific destinations listed.</span>
                    </template>
                </div>
            </div>

            <div>
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">
                    Description & Overview
                </span>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 max-h-48 overflow-y-auto">
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed whitespace-pre-line"
                       x-text="selectedBundle.description || 'No description provided for this package.'"></p>
                </div>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <button type="button" x-on:click="$dispatch('close')"
                class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold transition">
                {{ __('Cancel') }}
            </button>

            <template x-if="selectedBundle.slot !== null && selectedBundle.slot <= 0">
                <button type="button" disabled aria-disabled="true"
                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-gray-200 text-gray-400 text-xs sm:text-sm font-bold cursor-not-allowed pointer-events-none select-none">
                    <x-lucide-ban class="w-4 h-4" />
                    <span>{{ __('Sold Out') }}</span>
                </button>
            </template>

            <template x-if="selectedBundle.slot === null || selectedBundle.slot > 0">
                <button type="button" x-on:click="handleBooking(selectedBundle.id)"
                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-summer-1 hover:bg-orange-600 text-white text-xs sm:text-sm font-bold tracking-wide shadow-md shadow-orange-500/25 transition">
                    <x-lucide-calendar-check class="w-4 h-4" />
                    <span>{{ __('Book Now') }}</span>
                </button>
            </template>
        </div>
    </div>
</x-modal>

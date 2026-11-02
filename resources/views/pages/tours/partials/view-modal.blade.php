<x-modal name="view-tour-modal" focusable maxWidth="lg">
    <div class="p-6 sm:p-7">
        <div class="flex items-start justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-100/70 text-emerald-600 flex items-center justify-center shrink-0">
                    <x-lucide-map-pin class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-emerald-600 uppercase">Single Destination Tour</span>
                    <h2 class="text-xl font-bold text-slate-900 leading-snug" x-text="selectedTour.name"></h2>
                </div>
            </div>
            <button type="button" x-on:click="$dispatch('close')"
                class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>

        <div class="mt-5 space-y-5 text-sm">
            <div class="grid grid-cols-2 gap-3">
                <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-100">
                    <div class="flex items-center gap-1.5 text-emerald-700 text-xs font-medium mb-1">
                        <x-lucide-banknote class="w-4 h-4" />
                        <span>Price per Person</span>
                    </div>
                    <p class="text-lg font-black text-emerald-800">
                        Rp <span x-text="Number(selectedTour.price || 0).toLocaleString('id-ID')"></span>
                    </p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center gap-1.5 text-slate-500 text-xs font-medium mb-1">
                        <x-lucide-users class="w-4 h-4" />
                        <span>Available Slots</span>
                    </div>
                    <p class="text-lg font-black text-slate-800">
                        <span x-text="selectedTour.slot ?? 'Unlimited'"></span>
                        <span class="text-xs font-normal text-slate-500 ml-0.5">seats left</span>
                    </p>
                </div>
            </div>

            <template x-if="selectedTour.destination">
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">
                        Destination Location
                    </span>
                    <div class="flex items-start gap-2.5 text-slate-700">
                        <x-lucide-map-pin class="w-4 h-4 text-emerald-600 mt-0.5 shrink-0" />
                        <div>
                            <p class="font-bold text-slate-900 text-sm" x-text="selectedTour.destination.name"></p>
                            <p class="text-xs text-slate-500 mt-0.5" x-text="selectedTour.destination.address || 'Address information available upon booking'"></p>
                        </div>
                    </div>
                </div>
            </template>

            <template x-if="selectedTour.discount_min_slots && selectedTour.discount_rate">
                <div class="p-3.5 rounded-xl bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200/80 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-summer-1/20 text-summer-1 flex items-center justify-center font-bold">
                            <x-lucide-badge-percent class="w-4 h-4" />
                        </div>
                        <div>
                            <span class="font-bold text-amber-950 block">Group Discount Active!</span>
                            <span class="text-amber-800 text-[11px]">Book <strong x-text="selectedTour.discount_min_slots"></strong> or more slots and save <strong x-text="selectedTour.discount_rate"></strong>%</span>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-summer-1 text-white text-xs font-black shadow-sm">
                        <span x-text="selectedTour.discount_rate"></span>% OFF
                    </span>
                </div>
            </template>

            <div>
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">
                    Tour Overview & Highlights
                </span>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 max-h-40 overflow-y-auto">
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed whitespace-pre-line"
                       x-text="selectedTour.description || 'No detailed overview provided for this single destination tour.'"></p>
                </div>
            </div>

            <div class="pt-2">
                <div class="flex items-center gap-2 mb-2.5">
                    <x-lucide-layers class="w-4 h-4 text-ocean-4 shrink-0" />
                    <span class="text-xs font-bold text-slate-800 uppercase tracking-wider">
                        This Destination is Mentioned in This Packages
                    </span>
                </div>

                <template x-if="selectedTour.related_packages && selectedTour.related_packages.length">
                    <div class="space-y-2 max-h-44 overflow-y-auto pr-1">
                        <template x-for="pkg in selectedTour.related_packages" :key="pkg.id">
                            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/80 flex items-center justify-between gap-3 hover:bg-ocean-0/40 hover:border-ocean-2 transition">
                                <div class="min-w-0">
                                    <p class="text-xs font-bold text-slate-900 truncate" x-text="pkg.name"></p>
                                    <p class="text-[11px] text-ocean-5 font-semibold mt-0.5">
                                        Rp <span x-text="Number(pkg.price || 0).toLocaleString('id-ID')"></span>
                                        <span class="text-slate-400 font-normal">/ person</span>
                                    </p>
                                </div>
                                <a :href="`/packages/${pkg.id}`"
                                   class="shrink-0 px-3 py-1.5 text-xs font-bold rounded-lg bg-white border border-slate-200 text-ocean-5 hover:bg-ocean-4 hover:text-white hover:border-ocean-4 transition shadow-xs">
                                    View Package
                                </a>
                            </div>
                        </template>
                    </div>
                </template>

                <template x-if="!selectedTour.related_packages || !selectedTour.related_packages.length">
                    <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-400 italic">
                        This destination is exclusively available as a standalone single destination tour.
                    </div>
                </template>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <button type="button" x-on:click="$dispatch('close')"
                class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold transition">
                {{ __('Close') }}
            </button>

            <template x-if="selectedTour.slot !== null && selectedTour.slot <= 0">
                <button type="button" disabled aria-disabled="true"
                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-gray-200 text-gray-400 text-xs sm:text-sm font-bold cursor-not-allowed pointer-events-none select-none">
                    <x-lucide-ban class="w-4 h-4" />
                    <span>{{ __('Sold Out') }}</span>
                </button>
            </template>

            <template x-if="selectedTour.slot === null || selectedTour.slot > 0">
                <button type="button" x-on:click="handleBooking(selectedTour.id)"
                    class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold tracking-wide shadow-md shadow-emerald-600/25 transition">
                    <x-lucide-calendar-check class="w-4 h-4" />
                    <span>{{ __('Book Now') }}</span>
                </button>
            </template>
        </div>
    </div>
</x-modal>

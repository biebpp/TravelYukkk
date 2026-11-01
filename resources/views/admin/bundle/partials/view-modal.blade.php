<x-modal name="view-bundle-modal" focusable maxWidth="lg">
    <div class="p-6 sm:p-7">
        <div class="flex items-start justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-ocean-1/60 text-ocean-4 flex items-center justify-center shrink-0">
                    <x-lucide-compass class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-ocean-4 uppercase">Tour Bundle Information</span>
                    <h2 class="text-xl font-bold text-slate-900 leading-snug" x-text="selectedBundle.name"></h2>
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
                        <span class="text-xs font-normal text-slate-500 ml-0.5">seats</span>
                    </p>
                </div>
            </div>

            <template x-if="selectedBundle.discount_min_slots && selectedBundle.discount_rate">
                <div class="p-3.5 rounded-xl bg-amber-50 border border-amber-200 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2">
                        <x-lucide-percent class="w-4 h-4 text-amber-600" />
                        <span class="font-bold text-amber-900">Special Offer / Bulk Discount</span>
                    </div>
                    <span class="font-black text-amber-800">
                        <span x-text="selectedBundle.discount_rate"></span>% OFF (<span x-text="selectedBundle.discount_min_slots"></span>+ slots)
                    </span>
                </div>
            </template>

            <div>
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">
                    Included Destinations
                </span>
                <div class="flex flex-wrap gap-2 p-3.5 rounded-xl bg-slate-50 border border-slate-100 min-h-[46px] items-center">
                    <template x-if="selectedBundle.destinations && selectedBundle.destinations.length">
                        <template x-for="destination in selectedBundle.destinations" :key="destination.id">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-semibold bg-white text-ocean-5 border border-ocean-1 shadow-sm">
                                <x-lucide-map-pin class="w-3.5 h-3.5 text-ocean-3" />
                                <span x-text="destination.name"></span>
                            </span>
                        </template>
                    </template>
                    <template x-if="!selectedBundle.destinations || !selectedBundle.destinations.length">
                        <span class="text-xs text-slate-400 italic">No destinations attached.</span>
                    </template>
                </div>
            </div>

            <div>
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">
                    Description & Overview
                </span>
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 max-h-44 overflow-y-auto">
                    <p class="text-slate-600 text-xs sm:text-sm leading-relaxed whitespace-pre-line"
                       x-text="selectedBundle.description || 'No description provided.'"></p>
                </div>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
            <button type="button" x-on:click="$dispatch('close')"
                class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold transition">
                {{ __('Close') }}
            </button>
        </div>
    </div>
</x-modal>

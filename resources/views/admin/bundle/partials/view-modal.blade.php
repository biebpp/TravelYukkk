<x-modal name="view-bundle-modal" focusable maxWidth="lg">
    <div class="p-6 sm:p-7 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100">
        <div class="flex items-start justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-ocean-1/60 dark:bg-slate-800 text-ocean-4 dark:text-ocean-3 flex items-center justify-center shrink-0">
                    <x-lucide-compass class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-ocean-4 dark:text-ocean-3 uppercase">Tour Bundle Information</span>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white leading-snug" x-text="selectedBundle.name"></h2>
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
                        <span>Price per Person</span>
                    </div>
                    <p class="text-lg font-black text-ocean-5 dark:text-ocean-2">
                        Rp <span x-text="Number(selectedBundle.price || 0).toLocaleString('id-ID')"></span>
                    </p>
                </div>

                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                    <div class="flex items-center gap-1.5 text-slate-500 dark:text-slate-400 text-xs font-medium mb-1">
                        <x-lucide-users class="w-4 h-4" />
                        <span>Available Slots</span>
                    </div>
                    <p class="text-lg font-black text-slate-800 dark:text-slate-100">
                        <span x-text="selectedBundle.slot ?? 'Unlimited'"></span>
                        <span class="text-xs font-normal text-slate-500 dark:text-slate-400 ml-0.5">seats</span>
                    </p>
                </div>
            </div>

            <template x-if="selectedBundle.discount_min_slots && selectedBundle.discount_rate">
                <div class="p-3.5 rounded-xl bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-800 flex items-center justify-between text-xs">
                    <div class="flex items-center gap-2">
                        <x-lucide-percent class="w-4 h-4 text-amber-600 dark:text-amber-400" />
                        <span class="font-bold text-amber-900 dark:text-amber-200">Special Offer / Bulk Discount</span>
                    </div>
                    <span class="font-black text-amber-800 dark:text-amber-300">
                        <span x-text="selectedBundle.discount_rate"></span>% OFF (<span x-text="selectedBundle.discount_min_slots"></span>+ slots)
                    </span>
                </div>
            </template>

            <!-- Description -->
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Description</span>
                <p class="text-slate-700 dark:text-slate-300 leading-relaxed bg-slate-50 dark:bg-slate-800 p-3.5 rounded-xl border border-slate-100 dark:border-slate-700 whitespace-pre-line" x-text="selectedBundle.description || 'No description provided.'"></p>
            </div>

            <!-- Destinations Included -->
            <div>
                <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-2">Included Destinations</span>
                <div class="flex flex-wrap gap-1.5">
                    <template x-for="dest in selectedBundle.destinations" :key="dest.id">
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-ocean-1/70 dark:bg-slate-800 text-ocean-5 dark:text-ocean-2 border border-ocean-2/40 dark:border-slate-700">
                            <x-lucide-map-pin class="w-3 h-3 text-ocean-4 dark:text-ocean-3" />
                            <span x-text="dest.name"></span>
                        </span>
                    </template>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end pt-4 border-t border-slate-100 dark:border-slate-800">
            <x-button variant="secondary" type="button" x-on:click="$dispatch('close')">
                {{ __('Close') }}
            </x-button>
        </div>
    </div>
</x-modal>

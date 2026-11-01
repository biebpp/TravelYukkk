<x-modal name="view-destination-modal" focusable maxWidth="lg">
    <div class="p-6 sm:p-7 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100">
        <div class="flex items-start justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-ocean-1/60 dark:bg-slate-800 text-ocean-4 dark:text-ocean-3 flex items-center justify-center shrink-0">
                    <x-lucide-map-pin class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-ocean-4 dark:text-ocean-3 uppercase">Destination Info</span>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white leading-snug" x-text="selectedUser.name"></h2>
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
                    <span class="text-xs font-medium text-ocean-4 dark:text-ocean-3 block mb-0.5">{{ __('Destination Name') }}</span>
                    <p class="text-base font-bold text-slate-900 dark:text-white" x-text="selectedUser.name"></p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400 block mb-0.5">{{ __('Location / Address') }}</span>
                    <p class="text-sm font-semibold text-slate-800 dark:text-slate-200" x-text="selectedUser.address"></p>
                </div>
            </div>

            <div>
                <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider block mb-2">{{ __('Description:') }}</span>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-100 dark:border-slate-700 max-h-32 overflow-y-auto">
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed whitespace-pre-line"
                       x-text="selectedUser.description || 'No description provided.'"></p>
                </div>
            </div>

            <div>
                <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider block mb-2">{{ __('Map Location:') }}</span>
                <div class="whitespace-pre-line bg-slate-50 dark:bg-slate-800 p-2 rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                    <div id="view-map" style="width: 100%; height: 260px" class="map rounded-lg w-full"></div>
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

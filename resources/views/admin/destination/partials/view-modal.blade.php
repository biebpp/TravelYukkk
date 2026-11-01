<x-modal name="view-modal" focusable maxWidth="lg">
    <div class="p-6 sm:p-7">
        <div class="flex items-start justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-ocean-1/60 text-ocean-4 flex items-center justify-center shrink-0">
                    <x-lucide-map-pin class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-ocean-4 uppercase">Destination Info</span>
                    <h2 class="text-xl font-bold text-slate-900 leading-snug" x-text="selectedUser.name"></h2>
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
                    <span class="text-xs font-medium text-ocean-4 block mb-0.5">{{ __('Destination Name') }}</span>
                    <p class="text-base font-bold text-slate-900" x-text="selectedUser.name"></p>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <span class="text-xs font-medium text-slate-500 block mb-0.5">{{ __('Location / Address') }}</span>
                    <p class="text-sm font-semibold text-slate-800" x-text="selectedUser.address"></p>
                </div>
            </div>

            <div>
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">{{ __('Description:') }}</span>
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-100 max-h-32 overflow-y-auto">
                    <p class="text-xs sm:text-sm text-slate-600 leading-relaxed whitespace-pre-line"
                       x-text="selectedUser.description || 'No description provided.'"></p>
                </div>
            </div>

            <div>
                <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block mb-2">{{ __('Map Location:') }}</span>
                <div class="rounded-xl overflow-hidden border border-slate-200">
                    <div id="view_map" style="width: 100%; height: 260px" class="map w-full"></div>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', () => {
                        fetch('/get-coordinates', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            },
                            body: JSON.stringify({ address: "SMK PGRI 3 Malang" })
                        })
                            .then(res => res.json())
                            .then(data => {
                                const lat = parseFloat(data.latitude);
                                const lng = parseFloat(data.longitude);

                                var map = L.map('view_map').setView([lat, lng], 13);

                                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                                }).addTo(map);
                            })
                            .catch(err => console.error(err));
                    });
                </script>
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

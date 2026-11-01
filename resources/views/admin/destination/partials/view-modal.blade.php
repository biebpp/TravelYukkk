<x-modal name="view-destination-modal" focusable maxWidth="lg">
    <div x-data="{
        viewMapInstance: null,
        viewMarkerInstance: null,
        isLoadingMap: false,
        mapError: null,

        loadDestinationMap() {
            const mapEl = document.getElementById('view-destination-map');
            if (!mapEl) return;

            if (!this.viewMapInstance) {
                this.viewMapInstance = L.map(mapEl).setView([-7.9839, 112.6214], 12);
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(this.viewMapInstance);
            }

            this.viewMapInstance.invalidateSize();

            const address = this.selectedUser.address || this.selectedUser.name;
            const name = this.selectedUser.name || 'Destination';

            if (!address) {
                this.mapError = 'No address provided';
                return;
            }

            this.isLoadingMap = true;
            this.mapError = null;

            fetch('/get-coordinates?address=' + encodeURIComponent(address), {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(res => res.ok ? res.json() : null)
            .then(data => {
                if (data && data.latitude && data.longitude) {
                    const lat = parseFloat(data.latitude);
                    const lng = parseFloat(data.longitude);

                    this.viewMapInstance.setView([lat, lng], 14);

                    if (this.viewMarkerInstance) {
                        this.viewMarkerInstance.setLatLng([lat, lng]);
                    } else {
                        this.viewMarkerInstance = L.marker([lat, lng]).addTo(this.viewMapInstance);
                    }

                    this.viewMarkerInstance.bindPopup(`<b>${name}</b><br><span class='text-xs text-slate-600'>${address}</span>`).openPopup();
                } else {
                    this.mapError = 'Location coordinates not found for this address.';
                }
            })
            .catch(() => {
                this.mapError = 'Could not fetch location coordinates.';
            })
            .finally(() => {
                this.isLoadingMap = false;
                if (this.viewMapInstance) {
                    setTimeout(() => this.viewMapInstance.invalidateSize(), 150);
                }
            });
        }
    }"
    x-init="
        window.addEventListener('open-modal', (e) => {
            if (e.detail === 'view-destination-modal') {
                setTimeout(() => {
                    loadDestinationMap();
                }, 250);
            }
        });
    "
    class="p-6 sm:p-7 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100">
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
                <div class="flex items-center justify-between mb-2">
                    <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">{{ __('Map Location:') }}</span>
                    <span x-show="isLoadingMap" class="text-xs text-ocean-4 flex items-center gap-1 font-semibold">
                        <x-lucide-loader-2 class="w-3.5 h-3.5 animate-spin" />
                        <span>Locating...</span>
                    </span>
                    <span x-show="mapError" x-text="mapError" class="text-xs text-amber-600 font-medium"></span>
                </div>
                <div class="bg-slate-50 dark:bg-slate-800 p-2 rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden shadow-inner">
                    <div id="view-destination-map" style="width: 100%; height: 260px;" class="w-full rounded-lg"></div>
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

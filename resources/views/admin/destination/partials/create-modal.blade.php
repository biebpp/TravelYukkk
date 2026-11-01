<x-modal name="create-destination-modal" focusable maxWidth="2xl">
    <div x-data="{
        addressQuery: '{{ old('address', '') }}',
        isSearching: false,
        mapInstance: null,
        markerInstance: null,

        initMap() {
            const mapEl = document.getElementById('create-destination-map');
            if (!mapEl) return;

            if (this.mapInstance) {
                this.mapInstance.invalidateSize();
                return;
            }

            const defaultLat = -7.9839;
            const defaultLng = 112.6214;

            this.mapInstance = L.map(mapEl).setView([defaultLat, defaultLng], 12);

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(this.mapInstance);

            this.mapInstance.on('click', (e) => {
                this.setMarker(e.latlng.lat, e.latlng.lng);
                this.reverseGeocode(e.latlng.lat, e.latlng.lng);
            });

            if (this.addressQuery) {
                this.searchLocation();
            }
        },

        setMarker(lat, lng) {
            if (!this.mapInstance) return;
            if (this.markerInstance) {
                this.markerInstance.setLatLng([lat, lng]);
            } else {
                this.markerInstance = L.marker([lat, lng], { draggable: true }).addTo(this.mapInstance);
                this.markerInstance.on('dragend', (e) => {
                    const pos = e.target.getLatLng();
                    this.reverseGeocode(pos.lat, pos.lng);
                });
            }
            this.mapInstance.panTo([lat, lng]);
        },

        searchLocation() {
            if (!this.addressQuery || this.isSearching) return;
            this.isSearching = true;

            fetch('/get-coordinates?address=' + encodeURIComponent(this.addressQuery), {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(res => res.ok ? res.json() : null)
            .then(data => {
                if (data && data.latitude && data.longitude) {
                    const lat = parseFloat(data.latitude);
                    const lng = parseFloat(data.longitude);
                    if (this.mapInstance) {
                        this.mapInstance.setView([lat, lng], 14);
                        this.setMarker(lat, lng);
                        this.mapInstance.invalidateSize();
                    }
                }
            })
            .catch(() => {})
            .finally(() => {
                this.isSearching = false;
                if (this.mapInstance) this.mapInstance.invalidateSize();
            });
        },

        reverseGeocode(lat, lng) {
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.display_name) {
                    this.addressQuery = data.display_name;
                    const addrInput = document.getElementById('create_address');
                    if (addrInput) addrInput.value = data.display_name;
                }
            })
            .catch(() => {});
        }
    }"
    x-init="
        window.addEventListener('open-modal', (e) => {
            if (e.detail === 'create-destination-modal') {
                setTimeout(() => {
                    initMap();
                    if (mapInstance) mapInstance.invalidateSize();
                }, 250);
            }
        });
    ">
        <form method="POST" action="{{ route('admin.destinations.store') }}" class="p-6 sm:p-7 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100">
            @csrf

            <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-ocean-1/60 dark:bg-slate-800 text-ocean-4 dark:text-ocean-3 flex items-center justify-center shrink-0">
                        <x-lucide-map-pin class="w-5 h-5" />
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white leading-snug">
                            {{ __('Create New Destination') }}
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            {{ __('Pin on the map or type an address to set the destination location.') }}
                        </p>
                    </div>
                </div>
                <button type="button" x-on:click="$dispatch('close')"
                    class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <x-lucide-x class="w-5 h-5" />
                </button>
            </div>

            <div class="mt-5 space-y-4">
                <div>
                    <x-input-label for="create_name" :value="__('Destination Name')" />
                    <x-text-input id="create_name" name="name" type="text" class="mt-1.5 block w-full" :value="old('name')"
                        placeholder="e.g. Pantai Kuta, Gunung Bromo" required />
                    <div class="validation-error-container">
                        <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <x-input-label for="create_address" :value="__('Location / Address')" />
                        <button type="button" @click="searchLocation()"
                            :disabled="isSearching"
                            class="text-xs font-semibold text-ocean-4 dark:text-ocean-3 hover:underline inline-flex items-center gap-1">
                            <x-lucide-search class="w-3.5 h-3.5" />
                            <span x-text="isSearching ? 'Searching...' : 'Locate on Map'"></span>
                        </button>
                    </div>
                    <div class="flex gap-2">
                        <x-text-input id="create_address" name="address" type="text" class="block w-full"
                            x-model="addressQuery"
                            @keydown.enter.prevent="searchLocation()"
                            @blur="searchLocation()"
                            placeholder="Type address or city and press Enter..." required />
                        <button type="button" @click="searchLocation()"
                            class="px-3.5 py-2 rounded-xl bg-ocean-4 hover:bg-ocean-5 text-white text-xs font-semibold shrink-0 transition flex items-center gap-1.5 shadow-sm">
                            <x-lucide-map-pin class="w-3.5 h-3.5" />
                            <span>Locate</span>
                        </button>
                    </div>
                    <div class="validation-error-container">
                        <x-input-error :messages="$errors->get('address')" class="mt-1.5" />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="text-xs font-bold text-slate-700 dark:text-slate-300 uppercase tracking-wider">
                            {{ __('Map Preview & Pin Selector') }}
                        </span>
                        <span class="text-[11px] text-slate-400">Click anywhere on the map to set pin</span>
                    </div>
                    <div class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden bg-slate-100 dark:bg-slate-800 shadow-inner">
                        <div id="create-destination-map" style="width: 100%; height: 260px;" class="w-full"></div>
                    </div>
                </div>

                <div>
                    <x-input-label for="create_description" :value="__('Description')" />
                    <x-textarea id="create_description" name="description" class="mt-1.5 block w-full"
                        placeholder="Brief overview of this destination..."
                        :value="old('description')"></x-textarea>
                </div>

                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                    <x-button variant="secondary" type="button" x-on:click="$dispatch('close')">
                        {{ __('Cancel') }}
                    </x-button>

                    <x-button variant="ocean" type="submit">
                        <x-lucide-plus class="w-4 h-4" />
                        {{ __('Create Destination') }}
                    </x-button>
                </div>
            </div>
        </form>
    </div>
</x-modal>
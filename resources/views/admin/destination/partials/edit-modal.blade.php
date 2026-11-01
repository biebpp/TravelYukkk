<x-modal name="edit-destination-modal" focusable maxWidth="2xl">
    <div x-data="{
        editMapInstance: null,
        editMarkerInstance: null,
        isSearching: false,

        initEditMap() {
            const mapEl = document.getElementById('edit-destination-map');
            if (!mapEl) return;

            if (!this.editMapInstance) {
                this.editMapInstance = L.map(mapEl).setView([-7.9839, 112.6214], 12);
                L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(this.editMapInstance);

                this.editMapInstance.on('click', (e) => {
                    this.setEditMarker(e.latlng.lat, e.latlng.lng);
                    this.reverseGeocode(e.latlng.lat, e.latlng.lng);
                });
            }

            this.editMapInstance.invalidateSize();

            const address = this.selectedUser.address || this.selectedUser.name;
            if (address) {
                this.searchAddress(address);
            }
        },

        setEditMarker(lat, lng) {
            if (!this.editMapInstance) return;
            if (this.editMarkerInstance) {
                this.editMarkerInstance.setLatLng([lat, lng]);
            } else {
                this.editMarkerInstance = L.marker([lat, lng], { draggable: true }).addTo(this.editMapInstance);
                this.editMarkerInstance.on('dragend', (e) => {
                    const pos = e.target.getLatLng();
                    this.reverseGeocode(pos.lat, pos.lng);
                });
            }
            this.editMapInstance.panTo([lat, lng]);
        },

        searchAddress(address) {
            const addr = address || this.selectedUser.address;
            if (!addr || this.isSearching) return;
            this.isSearching = true;

            fetch('/get-coordinates?address=' + encodeURIComponent(addr), {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(res => res.ok ? res.json() : null)
            .then(data => {
                if (data && data.latitude && data.longitude) {
                    const lat = parseFloat(data.latitude);
                    const lng = parseFloat(data.longitude);
                    if (this.editMapInstance) {
                        this.editMapInstance.setView([lat, lng], 14);
                        this.setEditMarker(lat, lng);
                        this.editMapInstance.invalidateSize();
                    }
                }
            })
            .catch(() => {})
            .finally(() => {
                this.isSearching = false;
                if (this.editMapInstance) this.editMapInstance.invalidateSize();
            });
        },

        reverseGeocode(lat, lng) {
            fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}`)
            .then(res => res.json())
            .then(data => {
                if (data && data.display_name) {
                    this.selectedUser.address = data.display_name;
                }
            })
            .catch(() => {});
        }
    }"
    x-init="
        window.addEventListener('open-modal', (e) => {
            if (e.detail === 'edit-destination-modal') {
                setTimeout(() => {
                    initEditMap();
                }, 250);
            }
        });
    ">
        <form method="POST" :action="`/admin/destination/${selectedUser.id}`" class="p-6 sm:p-7 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100">
            @csrf
            @method('PATCH')

            <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-summer-1/15 dark:bg-slate-800 text-summer-1 flex items-center justify-center shrink-0">
                        <x-lucide-edit-3 class="w-5 h-5" />
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 dark:text-white leading-snug">
                            {{ __('Edit Destination:') }} <span x-text="selectedUser.name"></span>
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                            {{ __('Update destination details and location pin on the map.') }}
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
                    <x-input-label for="edit_name" :value="__('Destination Name')" />
                    <x-text-input id="edit_name" name="name" type="text" class="mt-1.5 block w-full"
                        x-model="selectedUser.name" required />
                    <div class="validation-error-container">
                        <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <x-input-label for="edit_address" :value="__('Location / Address')" />
                        <button type="button" @click="searchAddress()"
                            :disabled="isSearching"
                            class="text-xs font-semibold text-ocean-4 dark:text-ocean-3 hover:underline inline-flex items-center gap-1">
                            <x-lucide-search class="w-3.5 h-3.5" />
                            <span x-text="isSearching ? 'Searching...' : 'Locate on Map'"></span>
                        </button>
                    </div>
                    <div class="flex gap-2">
                        <x-text-input id="edit_address" name="address" type="text" class="block w-full"
                            x-model="selectedUser.address"
                            @keydown.enter.prevent="searchAddress()"
                            @blur="searchAddress()" required />
                        <button type="button" @click="searchAddress()"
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
                            {{ __('Map Preview & Location Pin') }}
                        </span>
                        <span class="text-[11px] text-slate-400">Click or drag pin to update position</span>
                    </div>
                    <div class="rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden bg-slate-100 dark:bg-slate-800 shadow-inner">
                        <div id="edit-destination-map" style="width: 100%; height: 240px;" class="w-full"></div>
                    </div>
                </div>

                <div>
                    <x-input-label for="edit_description" :value="__('Description')" />
                    <x-textarea id="edit_description" name="description" class="mt-1.5 block w-full"
                        x-model="selectedUser.description"></x-textarea>
                </div>

                <div class="mt-6 flex justify-end gap-3 pt-4 border-t border-slate-100 dark:border-slate-800">
                    <x-button variant="secondary" type="button" x-on:click="$dispatch('close')">
                        {{ __('Cancel') }}
                    </x-button>

                    <x-button variant="ocean" type="submit">
                        <x-lucide-check class="w-4 h-4" />
                        {{ __('Update Destination') }}
                    </x-button>
                </div>
            </div>
        </form>
    </div>
</x-modal>
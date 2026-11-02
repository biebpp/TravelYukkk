<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row w-full justify-between items-start md:items-center gap-4">
            <h2 class="font-bold text-2xl text-slate-900 dark:text-white leading-tight whitespace-nowrap">
                {{ __('Tours Dashboard') }}
            </h2>
            <div class="flex items-center gap-2 sm:gap-3 w-full md:w-auto justify-end">
                <x-search-bar :action="route('admin.bundles')" placeholder="Search tours..." />
                <x-edit-button x-on:click="$dispatch('open-create-bundle')">
                    {{ __('Add Tour') }}
                </x-edit-button>
            </div>
        </div>
    </x-slot>

    <div x-data="{
        selectedBundle: {
            id: null,
            name: '',
            price: '',
            slot: '',
            discount_min_slots: '',
            discount_rate: '',
            cost_per_slot: '',
            description: '',
            destinations: [],
            destination_ids: ['']
        },

        clearErrors() {
            document.querySelectorAll('.validation-error-container').forEach(el => el.innerHTML = '');
        },

        openCreateModal() {
            this.clearErrors();
            this.selectedBundle = {
                id: null,
                name: '',
                price: '',
                slot: '',
                discount_min_slots: '',
                discount_rate: '',
                cost_per_slot: '',
                description: '',
                destinations: [],
                destination_ids: ['']
            };
            this.$dispatch('open-modal', 'create-bundle-modal');
        },

        openViewModal(bundle) {
            this.clearErrors();
            this.selectedBundle = {
                ...bundle,
                destinations: Array.isArray(bundle.destinations) 
                    ? bundle.destinations 
                    : Object.values(bundle.destinations || {})
            };
            this.$dispatch('open-modal', 'view-bundle-modal');
        },

        openEditModal(bundle) {
            this.clearErrors();
            const destIds = Array.isArray(bundle.destinations)
                ? bundle.destinations.map(d => String(d.id))
                : Object.values(bundle.destinations || {}).map(d => String(d.id));

            this.selectedBundle = {
                ...bundle,
                destination_ids: destIds.length > 0 ? destIds : ['']
            };
            this.$dispatch('open-modal', 'edit-bundle-modal');
        },

        openDeleteModal(bundle) {
            this.clearErrors();
            this.selectedBundle = { ...bundle };
            this.$dispatch('open-modal', 'delete-bundle-modal');
        }
    }" @open-create-bundle.window="openCreateModal()">
        <x-table-container>
            @forelse ($bundles as $bundle)
                <x-row-card>
                    <div class="w-full flex flex-row items-center gap-4">
                        <div class="bg-indigo-100 dark:bg-slate-700 text-indigo-600 dark:text-ocean-3 p-2.5 rounded-full shadow-sm shrink-0">
                            <x-lucide-package class="h-8 w-auto" />
                        </div>
                        
                        <div class="w-full">
                            @php
                                $isSingle = $bundle->destinations->count() === 1;
                                $destName = $bundle->destinations->first()?->name;
                                $displayName = $isSingle ? ($destName ?: $bundle->name) : $bundle->name;
                            @endphp
                            <div class="flex items-center gap-2 flex-wrap">
                                <p class="font-bold text-lg text-slate-900 dark:text-white">{{ $displayName }}</p>
                                @if($isSingle)
                                    <span class="inline-flex items-center gap-1 bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 text-xs font-bold px-2.5 py-0.5 rounded-full">
                                        <x-lucide-map-pin class="w-3 h-3 text-emerald-600 dark:text-emerald-400" />
                                        <span>Single Destination Tour</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 bg-ocean-1 dark:bg-ocean-950/60 text-ocean-5 dark:text-ocean-2 text-xs font-bold px-2.5 py-0.5 rounded-full">
                                        <x-lucide-layers class="w-3 h-3 text-ocean-4" />
                                        <span>Holiday Package ({{ $bundle->destinations->count() }} Destinations)</span>
                                    </span>
                                @endif
                                @if($bundle->discount_min_slots && $bundle->discount_rate)
                                    <span class="inline-flex items-center gap-1 bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                        <x-lucide-percent class="w-3 h-3 text-summer-1" />
                                        <span>{{ $bundle->discount_rate }}% OFF for {{ $bundle->discount_min_slots }}+ slots</span>
                                    </span>
                                @endif
                            </div>
                            <div class="flex flex-col md:flex-row md:items-center md:gap-4 text-xs sm:text-sm text-slate-600 dark:text-slate-300 mt-1">
                                <span><strong>Price:</strong> Rp {{ number_format($bundle->price, 0, ',', '.') }}</span>
                                <span><strong>Cost/Outcome:</strong> Rp {{ number_format($bundle->cost_per_slot ?? ($bundle->price * 0.5), 0, ',', '.') }}</span>
                                <span><strong>Slots:</strong> {{ $bundle->slot ?? 'N/A' }}</span>
                                <span><strong>Destinations:</strong> {{ $bundle->destinations->count() }}</span>
                            </div>
                            
                            <div class="flex flex-wrap gap-1.5 mt-2">
                                @foreach ($bundle->destinations as $destination)
                                    <span class="bg-ocean-1/60 dark:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs rounded-full px-2.5 py-0.5 font-medium border border-ocean-2/40 dark:border-slate-600">
                                        {{ $destination->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row md:items-center gap-1 shrink-0" x-data="{ bundle: {{ Js::from($bundle) }} }">
                            <x-primary-button x-on:click="openViewModal(bundle)">
                                View
                            </x-primary-button>
                            
                            <x-edit-button x-on:click="openEditModal(bundle)">
                                Edit
                            </x-edit-button>

                            <x-delete-button x-on:click="openDeleteModal(bundle)">
                                Delete
                            </x-delete-button>
                        </div>
                    </div>
                </x-row-card>
            @empty
                <p class="text-slate-500 dark:text-slate-400 py-6 text-center">
                    {{ request('search') ? 'No tour bundles found matching "' . request('search') . '".' : 'No tour bundle found.' }}
                </p>
            @endforelse
        </x-table-container>

        @include('admin.bundle.partials.create-modal')
        @include('admin.bundle.partials.view-modal')
        @include('admin.bundle.partials.edit-modal')
        @include('admin.bundle.partials.delete-modal')
    </div>
</x-app-layout>

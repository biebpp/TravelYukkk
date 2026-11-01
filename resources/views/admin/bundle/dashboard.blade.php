<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row w-full justify-between items-start md:items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight whitespace-nowrap">
                {{ __('Tour Bundle Dashboard') }}
            </h2>
            <div class="flex items-center gap-2 sm:gap-3 w-full md:w-auto justify-end">
                <x-search-bar :action="route('admin.bundles')" placeholder="Search tour bundles..." />
                <x-edit-button x-on:click="$dispatch('open-create-bundle')">
                    {{ __('Add Tour Bundle') }}
                </x-edit-button>
            </div>
        </div>
    </x-slot>

    <div x-data="bundleManagement" @open-create-bundle.window="openCreateModal()">
        <x-table-container>
            @forelse ($bundles as $bundle)
                <x-row-card>
                    <div class="w-full flex flex-row items-center gap-4">
                        <div class="bg-indigo-100 p-2 rounded-full shadow-md">
                            <x-lucide-package class="h-8 w-auto" />
                        </div>
                        
                        <div class="w-full">
                            <div class="flex items-center gap-2">
                                <p class="font-semibold text-lg text-gray-900">{{ $bundle->name }}</p>
                                @if($bundle->discount_min_slots && $bundle->discount_rate)
                                    <span class="inline-flex items-center gap-1 bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-0.5 rounded-full">
                                        <x-lucide-percent class="w-3 h-3 text-amber-600" />
                                        <span>{{ $bundle->discount_rate }}% OFF for {{ $bundle->discount_min_slots }}+ slots</span>
                                    </span>
                                @endif
                            </div>
                            <div class="flex flex-col md:flex-row md:items-center md:gap-4 text-sm text-gray-600 mt-1">
                                <span><strong>Price:</strong> Rp. {{ number_format($bundle->price, 0, ',', '.') }}</span>
                                <span><strong>Cost/Outcome:</strong> Rp. {{ number_format($bundle->cost_per_slot ?? ($bundle->price * 0.5), 0, ',', '.') }}</span>
                                <span><strong>Slots:</strong> {{ $bundle->slot ?? 'N/A' }}</span>
                                <span><strong>Destinations:</strong> {{ $bundle->destinations->count() }}</span>
                            </div>
                            
                            <div class="flex flex-wrap gap-1 mt-2">
                                @foreach ($bundle->destinations as $destination)
                                    <span class="bg-ocean-1 text-gray-700 text-xs rounded-full shadow-md px-1">
                                        {{ $destination->name }}
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex flex-col md:flex-row md:items-center gap-1" x-data="{ bundle: {{ Js::from($bundle) }} }">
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
                <p class="text-gray-500 py-4 text-center">
                    {{ request('search') ? 'No tour bundles found matching "' . request('search') . '".' : 'There are no tour bundles available.' }}
                </p>
            @endforelse
        </x-table-container>

        @include('admin.bundle.partials.create-modal')
        @include('admin.bundle.partials.edit-modal')
        @include('admin.bundle.partials.view-modal')
        @include('admin.bundle.partials.delete-modal')
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('bundleManagement', () => ({
                selectedBundle: { 
                    id: null, 
                    name: '', 
                    description: '', 
                    price: '', 
                    cost_per_slot: '',
                    slot: '', 
                    discount_min_slots: '',
                    discount_rate: '',
                    transportation_id: '', 
                    destination_ids: [] 
                },

                clearErrors() {
                    document.querySelectorAll('.validation-error-container').forEach(el => el.innerHTML = '');
                },
                openCreateModal() {
                    this.clearErrors();
                    this.selectedBundle = { 
                        id: null, 
                        name: '', 
                        description: '', 
                        price: '', 
                        cost_per_slot: '',
                        slot: '', 
                        discount_min_slots: '',
                        discount_rate: '',
                        transportation_id: '', 
                        destination_ids: [] 
                    };
                    this.$dispatch('open-modal', 'create-bundle-modal');
                },
                openEditModal(bundle) {
                    this.clearErrors();
                    this.selectedBundle = { 
                        ...bundle, 
                        destination_ids: (bundle.destinations || []).map(d => d.id.toString()) 
                    };
                    this.$dispatch('open-modal', 'edit-bundle-modal');
                },
                openViewModal(bundle) {
                    this.selectedBundle = { 
                        ...bundle, 
                        destination_ids: (bundle.destinations || []).map(d => d.id.toString()) 
                    };
                    this.$dispatch('open-modal', 'view-bundle-modal');
                },
                openDeleteModal(bundle) {
                    this.selectedBundle = bundle;
                    this.$dispatch('open-modal', 'delete-bundle-modal');
                }
            }));
        });
    </script>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row w-full justify-between items-start md:items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight whitespace-nowrap">
                {{ __('Destination Dashboard') }}
            </h2>
            <div class="flex items-center gap-2 sm:gap-3 w-full md:w-auto justify-end">
                <x-search-bar :action="route('admin.destinations')" placeholder="Search destinations..." />
                <x-edit-button x-on:click="$dispatch('open-create-destination')">
                    {{ __('Add Destination') }}
                </x-edit-button>
            </div>
        </div>
    </x-slot>

    <div x-data="destinationManagement" @open-create-destination.window="openCreateModal()">
        <x-table-container>
            @forelse ($destinations as $destination)
                <x-row-card>
                    <div class="flex flex-row">
                        <div class="w-full flex flex-col">
                            <span class="text-xl font-semibold">
                                {{ $destination->name }}
                            </span>
                            <span class="text-gray-600 text-sm">
                                {{ $destination->address }}
                            </span>
                        </div>
                        <div class="flex justify-end items-center gap-1" x-data="{ destination: {{ Js::from($destination) }} }">
                            <x-primary-button x-on:click="openViewModal(destination)">
                                View
                            </x-primary-button>
                            <x-edit-button class="h-fit" x-on:click="openEditModal(destination)">
                                Edit
                            </x-edit-button>
                            <x-delete-button class="h-fit" x-on:click="openDeleteModal(destination)">
                                Delete
                            </x-delete-button>
                        </div>
                    </div>
                </x-row-card>
            @empty
                <p class="text-gray-500 py-4 text-center">
                    {{ request('search') ? 'No destinations found matching "' . request('search') . '".' : 'No destinations found.' }}
                </p>
            @endforelse
        </x-table-container>

        @include('admin.destination.partials.view-modal')
        @include('admin.destination.partials.create-modal')
        @include('admin.destination.partials.edit-modal')
        @include('admin.destination.partials.delete-modal')
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('destinationManagement', () => ({
                selectedUser: { id: null, name: '', description: '', address: '' },

                clearErrors() {
                    document.querySelectorAll('.validation-error-container').forEach(el => el.innerHTML = '');
                },
                openCreateModal() {
                    this.clearErrors();
                    this.selectedUser = { id: null, name: '', description: '', address: '' };
                    this.$dispatch('open-modal', 'create-modal');
                },
                openEditModal(destination) {
                    this.clearErrors();
                    this.selectedUser = { ...destination };
                    this.$dispatch('open-modal', 'edit-modal');
                },
                openViewModal(destination) {
                    this.selectedUser = destination;
                    this.$dispatch('open-modal', 'view-modal');
                },
                openDeleteModal(destination) {
                    this.selectedUser = destination;
                    this.$dispatch('open-modal', 'delete-modal');
                }
            }));
        });
    </script>
</x-app-layout>
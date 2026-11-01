<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row w-full justify-between items-start md:items-center gap-4">
            <h2 class="font-bold text-2xl text-slate-900 dark:text-white leading-tight whitespace-nowrap">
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

    <div x-data="{
        selectedUser: { id: null, name: '', description: '', address: '' },

        clearErrors() {
            document.querySelectorAll('.validation-error-container').forEach(el => el.innerHTML = '');
        },

        openCreateModal() {
            this.clearErrors();
            this.selectedUser = { id: null, name: '', description: '', address: '' };
            this.$dispatch('open-modal', 'create-destination-modal');
        },

        openEditModal(destination) {
            this.clearErrors();
            this.selectedUser = { ...destination };
            this.$dispatch('open-modal', 'edit-destination-modal');
        },

        openDeleteModal(destination) {
            this.clearErrors();
            this.selectedUser = { ...destination };
            this.$dispatch('open-modal', 'delete-destination-modal');
        },

        openViewModal(destination) {
            this.clearErrors();
            this.selectedUser = { ...destination };
            this.$dispatch('open-modal', 'view-destination-modal');
        }
    }" @open-create-destination.window="openCreateModal()">
        <x-table-container>
            @forelse ($destinations as $destination)
                <x-row-card>
                    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="w-full flex flex-col">
                            <span class="text-lg font-bold text-slate-900 dark:text-white">
                                {{ $destination->name }}
                            </span>
                            <span class="text-slate-500 dark:text-slate-400 text-sm mt-0.5">
                                {{ $destination->address }}
                            </span>
                        </div>
                        <div class="flex justify-end items-center gap-1.5 shrink-0" x-data="{ destination: {{ Js::from($destination) }} }">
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
                <p class="text-slate-500 dark:text-slate-400 py-6 text-center">
                    {{ request('search') ? 'No destinations found matching "' . request('search') . '".' : 'No destinations found.' }}
                </p>
            @endforelse
        </x-table-container>

        @include('admin.destination.partials.view-modal')
        @include('admin.destination.partials.create-modal')
        @include('admin.destination.partials.edit-modal')
        @include('admin.destination.partials.delete-modal')
    </div>
</x-app-layout>

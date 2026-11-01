<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row w-full justify-between items-start md:items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight whitespace-nowrap">
                {{ __('User Dashboard') }}
            </h2>
            <div class="flex items-center gap-2 sm:gap-3 w-full md:w-auto justify-end">
                <x-search-bar :action="route('admin.users.dashboard')" placeholder="Search users by name, email..." />
                <x-edit-button x-on:click="$dispatch('open-create-user')">
                    {{ __('Add User') }}
                </x-edit-button>
            </div>
        </div>
    </x-slot>

    <div x-data="userManagement" @open-create-user.window="openCreateModal()">
        <x-table-container>
            @forelse ($users as $user)
                @if ($user->role !== 'superadmin')
                    <x-row-card>
                        <div class="w-full flex flex-row items-center gap-4">
                            <div class="bg-indigo-100 p-2 rounded-full shadow-md">
                                <x-lucide-user-round class="h-8 w-auto" />
                            </div>
                            <div class="w-full">
                                <p class="font-semibold">{{ $user->name }}</p>
                                <p class="text-sm text-gray-600">{{ $user->email }}</p>
                            </div>
                            <div class="flex items-end gap-1" x-data="{ user: {{ Js::from($user) }} }">
                                <x-primary-button x-on:click="openViewModal(user)">
                                    View
                                </x-primary-button>
                                <x-edit-button x-on:click="openEditModal(user)">
                                    Edit
                                </x-edit-button>
                                <x-delete-button x-on:click="openDeleteModal(user)">
                                    Delete
                                </x-delete-button>
                            </div>
                        </div>
                    </x-row-card>
                @endif
            @empty
                <p class="text-gray-500 py-4 text-center">
                    {{ request('search') ? 'No users found matching "' . request('search') . '".' : 'There is no user.' }}
                </p>
            @endforelse
        </x-table-container>

        @include('admin.user.partials.create-modal')
        @include('admin.user.partials.edit-modal')
        @include('admin.user.partials.view-modal')
        @include('admin.user.partials.delete-modal')
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('userManagement', () => ({
                selectedUser: { id: null, name: '', email: '', role: 'client', password: '' },

                clearErrors() {
                    document.querySelectorAll('.validation-error-container').forEach(el => el.innerHTML = '');
                },
                openCreateModal() {
                    this.clearErrors();
                    this.selectedUser = { id: null, name: '', email: '', role: 'client', password: '' };
                    this.$dispatch('open-modal', 'create-modal');
                },
                openEditModal(user) {
                    this.clearErrors();
                    this.selectedUser = { ...user, password: '' };
                    this.$dispatch('open-modal', 'edit-modal');
                },
                openViewModal(user) {
                    this.selectedUser = user;
                    this.$dispatch('open-modal', 'view-modal');
                },
                openDeleteModal(user) {
                    this.selectedUser = user;
                    this.$dispatch('open-modal', 'delete-modal');
                }
            }));
        });
    </script>
</x-app-layout>
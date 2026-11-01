<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row w-full justify-between items-start md:items-center gap-4">
            <h2 class="font-bold text-2xl text-slate-900 dark:text-white leading-tight whitespace-nowrap">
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

    <div x-data="{
        selectedUser: { id: null, name: '', email: '', role: 'client', password: '' },

        clearErrors() {
            document.querySelectorAll('.validation-error-container').forEach(el => el.innerHTML = '');
        },

        openCreateModal() {
            this.clearErrors();
            this.selectedUser = { id: null, name: '', email: '', role: 'client', password: '' };
            this.$dispatch('open-modal', 'create-user-modal');
        },

        openEditModal(user) {
            this.clearErrors();
            this.selectedUser = { ...user, password: '' };
            this.$dispatch('open-modal', 'edit-user-modal');
        },

        openDeleteModal(user) {
            this.clearErrors();
            this.selectedUser = { ...user };
            this.$dispatch('open-modal', 'delete-user-modal');
        },

        openViewModal(user) {
            this.clearErrors();
            this.selectedUser = { ...user };
            this.$dispatch('open-modal', 'view-user-modal');
        }
    }" @open-create-user.window="openCreateModal()">
        <x-table-container>
            @forelse ($users as $user)
                @if ($user->role !== 'superadmin')
                    <x-row-card>
                        <div class="w-full flex flex-row items-center gap-4">
                            <div class="bg-indigo-100 dark:bg-slate-700 text-indigo-600 dark:text-ocean-3 p-2.5 rounded-full shadow-sm shrink-0">
                                <x-lucide-user-round class="h-8 w-auto" />
                            </div>
                            <div class="w-full">
                                <div class="flex items-center gap-2">
                                    <p class="font-bold text-slate-900 dark:text-white">{{ $user->name }}</p>
                                    <span class="text-xs px-2 py-0.5 rounded-full font-semibold {{ $user->role === 'admin' ? 'bg-sky-100 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300' : 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </div>
                                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">{{ $user->email }}</p>
                            </div>
                            <div class="flex items-end gap-1 shrink-0" x-data="{ user: {{ Js::from($user) }} }">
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
                <p class="text-slate-500 dark:text-slate-400 py-6 text-center">
                    {{ request('search') ? 'No users found matching "' . request('search') . '".' : 'There is no user.' }}
                </p>
            @endforelse
        </x-table-container>

        @include('admin.user.partials.create-modal')
        @include('admin.user.partials.edit-modal')
        @include('admin.user.partials.view-modal')
        @include('admin.user.partials.delete-modal')
    </div>
</x-app-layout>

<x-modal name="delete-destination-modal" focusable>
    <form 
        method="post" 
        x-bind:action="`/admin/destination/${selectedUser.id}`"
        class="p-6 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100"
    >
        @csrf
        @method('delete')

        <h2 class="text-lg font-bold text-slate-900 dark:text-white">
            Are you sure you want to delete <span x-text="selectedUser.name" class="font-bold"></span>?
        </h2>

        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
            Once this destination is deleted, all of its resources and data will be permanently deleted.
        </p>

        <div class="mt-6 flex justify-end gap-3">
            <x-button variant="secondary" type="button" x-on:click="$dispatch('close')">
                Cancel
            </x-button>

            <x-button variant="danger" type="submit">
                Delete Destination
            </x-button>
        </div>
    </form>
</x-modal>

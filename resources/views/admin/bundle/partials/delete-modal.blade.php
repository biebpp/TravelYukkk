<x-modal name="delete-bundle-modal" focusable>
    <form method="POST" :action="`/admin/bundles/${selectedBundle.id}`" class="p-6 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100">
        @csrf
        @method('DELETE')

        <h2 class="text-lg font-bold text-slate-900 dark:text-white">
            {{ __('Are you sure you want to delete this bundle?') }}
        </h2>

        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
            {{ __('This action cannot be undone. All pivot connections for ') }} 
            <strong class="text-slate-800 dark:text-white" x-text="selectedBundle.name"></strong> 
            {{ __('will be permanently removed.') }}
        </p>

        <div class="mt-6 flex justify-end gap-3">
            <x-button variant="secondary" type="button" x-on:click="$dispatch('close')">
                {{ __('Cancel') }}
            </x-button>

            <x-danger-button>
                {{ __('Delete Bundle') }}
            </x-danger-button>
        </div>
    </form>
</x-modal>

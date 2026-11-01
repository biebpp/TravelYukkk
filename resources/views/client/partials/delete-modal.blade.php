<x-modal name="delete-modal" focusable maxWidth="md">
    <form method="post" x-bind:action="`/client/booking/${selectedUser.id}`" class="p-6 sm:p-7 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100">
        @csrf
        @method('delete')

        <div class="flex items-start justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-100 dark:bg-rose-950/60 text-rose-600 dark:text-rose-400 flex items-center justify-center shrink-0">
                    <x-lucide-alert-triangle class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-rose-600 dark:text-rose-400 uppercase">Cancel Reservation</span>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white leading-snug">Cancel Booking</h2>
                </div>
            </div>
            <button type="button" x-on:click="$dispatch('close')"
                class="p-1.5 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 rounded-lg hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>

        <div class="mt-5 space-y-3">
            <p class="text-sm text-slate-700 dark:text-slate-300">
                Are you sure you want to cancel the booking for <span x-text="selectedUser.name"
                    class="font-bold text-slate-900 dark:text-white"></span>?
            </p>
            <div class="p-3.5 rounded-xl bg-rose-50/60 dark:bg-rose-950/40 border border-rose-100 dark:border-rose-900/60 text-xs text-rose-700 dark:text-rose-300 leading-relaxed">
                Once this booking is cancelled, all reserved slots and transaction data will be removed and cannot be
                reverted.
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3">
            <x-button variant="secondary" type="button" x-on:click="$dispatch('close')">
                Keep Booking
            </x-button>

            <x-button variant="danger" type="submit">
                <x-lucide-trash-2 class="w-4 h-4" />
                <span>Cancel Booking</span>
            </x-button>
        </div>
    </form>
</x-modal>

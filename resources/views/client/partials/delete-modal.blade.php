<x-modal name="delete-modal" focusable maxWidth="md">
    <form method="post" x-bind:action="`/client/booking/${selectedUser.id}`" class="p-6 sm:p-7">
        @csrf
        @method('delete')

        <div class="flex items-start justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center shrink-0">
                    <x-lucide-alert-triangle class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-rose-600 uppercase">Cancel Reservation</span>
                    <h2 class="text-xl font-bold text-slate-900 leading-snug">Cancel Booking</h2>
                </div>
            </div>
            <button type="button" x-on:click="$dispatch('close')"
                class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>

        <div class="mt-5 space-y-3">
            <p class="text-sm text-slate-700">
                Are you sure you want to cancel the booking for <span x-text="selectedUser.name"
                    class="font-bold text-slate-900"></span>?
            </p>
            <div class="p-3.5 rounded-xl bg-rose-50/60 border border-rose-100 text-xs text-rose-700 leading-relaxed">
                Once this booking is cancelled, all reserved slots and transaction data will be removed and cannot be
                reverted.
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <button type="button" x-on:click="$dispatch('close')"
                class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold transition">
                Keep Booking
            </button>

            <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs sm:text-sm font-bold tracking-wide shadow-md shadow-rose-600/25 transition">
                <x-lucide-trash-2 class="w-4 h-4" />
                <span>Cancel Booking</span>
            </button>
        </div>
    </form>
</x-modal>
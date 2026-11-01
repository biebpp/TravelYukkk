<x-modal name="view-modal" focusable maxWidth="md">
    <div class="p-6 sm:p-7">
        <div class="flex items-start justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-ocean-1/60 text-ocean-4 flex items-center justify-center shrink-0">
                    <x-lucide-user class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-ocean-4 uppercase">Account Profile</span>
                    <h2 class="text-xl font-bold text-slate-900 leading-snug" x-text="selectedUser.name"></h2>
                </div>
            </div>
            <button type="button" x-on:click="$dispatch('close')"
                class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>

        <div class="mt-5 space-y-3 text-sm">
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 space-y-2.5">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Full Name</span>
                    <span class="font-bold text-slate-900" x-text="selectedUser.name"></span>
                </div>
                <div class="flex items-center justify-between border-t border-slate-100 pt-2.5">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Email Address</span>
                    <span class="font-semibold text-ocean-4" x-text="selectedUser.email"></span>
                </div>
                <div class="flex items-center justify-between border-t border-slate-100 pt-2.5">
                    <span class="text-xs font-semibold text-slate-400 uppercase tracking-wider">System Role</span>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-ocean-0 text-ocean-5 border border-ocean-1" x-text="selectedUser.role"></span>
                </div>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-slate-100 flex justify-end">
            <button 
                type="button" 
                x-on:click="$dispatch('close')" 
                class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold transition"
            >
                {{ __('Close') }}
            </button>
        </div>
    </div>
</x-modal>

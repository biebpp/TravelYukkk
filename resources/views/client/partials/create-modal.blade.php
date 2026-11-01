<x-modal name="create-modal" focusable maxWidth="md">
    <form method="POST" action="{{ route('client.booking.store') }}" class="p-6 sm:p-7">
        @csrf

        <div class="flex items-start justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-ocean-1/60 text-ocean-4 flex items-center justify-center shrink-0">
                    <x-lucide-plus-circle class="w-5 h-5" />
                </div>
                <div>
                    <span class="text-[11px] font-bold tracking-wider text-ocean-4 uppercase">New Reservation</span>
                    <h2 class="text-xl font-bold text-slate-900 leading-snug">{{ __('Create Booking') }}</h2>
                </div>
            </div>
            <button type="button" x-on:click="$dispatch('close')"
                class="p-1.5 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100 transition">
                <x-lucide-x class="w-5 h-5" />
            </button>
        </div>

        <div class="mt-5 space-y-4 text-sm">
            <div>
                <x-input-label for="create_name" :value="__('Customer Name')"
                    class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" />
                <x-text-input id="create_name" name="name" type="text"
                    class="mt-1 block w-full rounded-xl border-slate-200 focus:border-ocean-4 focus:ring-ocean-4 shadow-sm text-sm"
                    :value="old('name', Auth::user()?->name)" required />
                <div class="validation-error-container">
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                </div>
            </div>

            <div>
                <x-input-label for="create_bundle" :value="__('Select Tour Package')"
                    class="text-xs font-bold text-slate-700 uppercase tracking-wider mb-1" />
                <select id="create_bundle" name="bundle_id"
                    class="mt-1 block w-full border-slate-200 focus:border-ocean-4 focus:ring-ocean-4 rounded-xl shadow-sm text-sm"
                    required>
                    <option value="" disabled selected>{{ __('Choose a Package...') }}</option>
                    @foreach($bundles as $bundle)
                        <option value="{{ $bundle->id }}">{{ $bundle->name }} (Rp
                            {{ number_format($bundle->price, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
                <div class="validation-error-container">
                    <x-input-error :messages="$errors->get('bundle_id')" class="mt-1.5" />
                </div>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
            <button type="button" x-on:click="$dispatch('close')"
                class="px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-semibold transition">
                {{ __('Cancel') }}
            </button>

            <button type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-ocean-4 hover:bg-ocean-5 text-white text-xs sm:text-sm font-bold tracking-wide shadow-md shadow-ocean-4/25 transition">
                <x-lucide-check class="w-4 h-4" />
                <span>{{ __('Confirm Booking') }}</span>
            </button>
        </div>
    </form>
</x-modal>
<x-modal name="edit-bundle-modal" focusable>
    <form method="POST" :action="`/admin/bundles/${selectedBundle.id}`" class="p-6 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100">
        @csrf
        @method('PATCH')

        <h2 class="text-xl font-bold text-slate-900 dark:text-white">
            {{ __('Edit Tour Bundle') }}
        </h2>

        <div class="mt-4 space-y-4">
            <!-- Name -->
            <div>
                <x-input-label for="edit_name" :value="__('Bundle Name')" />
                <x-text-input id="edit_name" name="name" type="text" class="mt-1 block w-full"
                    x-model="selectedBundle.name" required />
                <div class="validation-error-container">
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>
            </div>

            <!-- Price & Slot -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-input-label for="edit_price" :value="__('Price (Rp)')" />
                    <x-text-input id="edit_price" name="price" type="number" step="1" class="mt-1 block w-full"
                        x-model="selectedBundle.price" required />
                    <div class="validation-error-container">
                        <x-input-error :messages="$errors->get('price')" class="mt-2" />
                    </div>
                </div>
                <div>
                    <x-input-label for="edit_slot" :value="__('Available Slots')" />
                    <x-text-input id="edit_slot" name="slot" type="number" class="mt-1 block w-full"
                        x-model="selectedBundle.slot" />
                    <div class="validation-error-container">
                        <x-input-error :messages="$errors->get('slot')" class="mt-2" />
                    </div>
                </div>
            </div>

            <!-- Base Outcome / Operational Cost per Slot -->
            <div class="p-3.5 bg-rose-50/70 dark:bg-rose-950/40 border border-rose-200/80 dark:border-rose-900/60 rounded-xl space-y-1.5">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-1.5">
                        <x-lucide-receipt class="w-4 h-4 text-rose-600 dark:text-rose-400" />
                        <span class="text-xs font-bold text-rose-950 dark:text-rose-200 uppercase tracking-wide">{{ __('Base Outcome / Operational Cost (Rp)') }}</span>
                    </div>
                    <span class="text-[11px] text-rose-700 dark:text-rose-300 font-bold bg-white dark:bg-slate-900 px-2 py-0.5 rounded border border-rose-200 dark:border-rose-800 shadow-sm" x-show="selectedBundle.price">
                        Min 50%: Rp <span x-text="Number(selectedBundle.price * 0.5).toLocaleString('id-ID')"></span>
                    </span>
                </div>
                <x-text-input id="edit_cost_per_slot" name="cost_per_slot" type="number" step="1" 
                    x-bind:min="selectedBundle.price ? selectedBundle.price * 0.5 : 0"
                    placeholder="e.g. 900000" class="mt-1 block w-full text-sm font-semibold"
                    x-bind:class="selectedBundle.cost_per_slot && selectedBundle.price && Number(selectedBundle.cost_per_slot) < (Number(selectedBundle.price) * 0.5) ? 'border-rose-500 ring-1 ring-rose-500 bg-rose-50/50 dark:bg-rose-950/50' : ''"
                    x-model="selectedBundle.cost_per_slot" />
                <p class="text-[11px] text-slate-500 dark:text-slate-400">Standard operational cost per slot. Cannot be below 50% of the bundle price.</p>
                <template x-if="selectedBundle.cost_per_slot && selectedBundle.price && Number(selectedBundle.cost_per_slot) < (Number(selectedBundle.price) * 0.5)">
                    <p class="text-[11px] font-bold text-rose-600 dark:text-rose-400 flex items-center gap-1">
                        <x-lucide-alert-circle class="w-3.5 h-3.5 shrink-0" />
                        <span>Cost per slot cannot be below 50% of bundle price (Min: Rp <span x-text="Number(selectedBundle.price * 0.5).toLocaleString('id-ID')"></span>)!</span>
                    </p>
                </template>
                <div class="validation-error-container">
                    <x-input-error :messages="$errors->get('cost_per_slot')" class="mt-2" />
                </div>
            </div>

            <!-- Special Offer / Bulk Discount Control -->
            <div class="p-3.5 bg-amber-50/80 dark:bg-amber-950/40 border border-amber-200/80 dark:border-amber-900/60 rounded-xl space-y-2">
                <div class="flex items-center gap-1.5">
                    <x-lucide-percent class="w-4 h-4 text-summer-1" />
                    <span class="text-xs font-bold text-amber-900 dark:text-amber-200 uppercase tracking-wide">{{ __('Special Offer / Bulk Discount (Optional)') }}</span>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-input-label for="edit_discount_min_slots" :value="__('Min Slots to Qualify')" />
                        <x-text-input id="edit_discount_min_slots" name="discount_min_slots" type="number" min="2" class="mt-1 block w-full text-sm"
                            placeholder="e.g. 3" x-model="selectedBundle.discount_min_slots" />
                        <p class="text-[11px] text-amber-700/80 dark:text-amber-400 mt-1">Min slots required to get deal</p>
                    </div>
                    <div>
                        <x-input-label for="edit_discount_rate" :value="__('Discount Percentage (%)')" />
                        <x-text-input id="edit_discount_rate" name="discount_rate" type="number" step="0.5" min="1" max="100" class="mt-1 block w-full text-sm"
                            placeholder="e.g. 10" x-model="selectedBundle.discount_rate" />
                        <p class="text-[11px] text-amber-700/80 dark:text-amber-400 mt-1">Percentage off total (e.g. 10%)</p>
                    </div>
                </div>
            </div>

            <!-- Destinations Multiple Select -->
            <div x-data="{ 
                addDestination() {
                    if (!selectedBundle.destination_ids) {
                        selectedBundle.destination_ids = [];
                    }
                    selectedBundle.destination_ids.push('');
                },
                removeDestination(index) {
                    if (selectedBundle.destination_ids.length > 1) {
                        selectedBundle.destination_ids.splice(index, 1);
                    }
                }
            }">
                <div class="flex items-center justify-between mb-2">
                    <x-input-label :value="__('Destinations')" />
                    <button type="button" x-on:click="addDestination()" 
                        class="inline-flex items-center text-md font-semibold text-indigo-600 hover:text-indigo-800">
                        + {{ __('Add Destination') }}
                    </button>
                </div>

                <div class="space-y-2">
                    <template x-for="(destId, index) in selectedBundle.destination_ids" :key="index">
                        <div class="flex items-center gap-2">
                            <select :name="`destination_ids[${index}]`" x-model="selectedBundle.destination_ids[index]"
                                class="block w-full border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 focus:border-ocean-4 focus:ring-ocean-4 rounded-xl shadow-sm text-sm" required>
                                <option value="" disabled>{{ __('Select a Destination') }}</option>
                                @foreach($destinations as $dest)
                                    <option value="{{ $dest->id }}">{{ $dest->name }}</option>
                                @endforeach
                            </select>

                            <button type="button" x-on:click="removeDestination(index)" 
                                x-show="selectedBundle.destination_ids.length > 1"
                                class="p-2 text-red-600 hover:text-red-800 rounded-md hover:bg-red-50"
                                title="Remove destination">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </template>
                </div>

                <div class="validation-error-container">
                    <x-input-error :messages="$errors->get('destination_ids')" class="mt-2" />
                    <x-input-error :messages="$errors->get('destination_ids.*')" class="mt-2" />
                </div>
            </div>

            <!-- Description -->
            <div>
                <x-input-label for="edit_description" :value="__('Description')" />
                <x-textarea id="edit_description" name="description" class="mt-1 block w-full"
                    x-model="selectedBundle.description" required></x-textarea>
                <div class="validation-error-container">
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end gap-3">
            <x-button variant="secondary" type="button" x-on:click="$dispatch('close')">
                {{ __('Cancel') }}
            </x-button>
            <x-primary-button
                x-bind:disabled="selectedBundle.cost_per_slot && selectedBundle.price && Number(selectedBundle.cost_per_slot) < (Number(selectedBundle.price) * 0.5)"
                x-bind:class="selectedBundle.cost_per_slot && selectedBundle.price && Number(selectedBundle.cost_per_slot) < (Number(selectedBundle.price) * 0.5) ? 'opacity-50 cursor-not-allowed pointer-events-none' : ''">
                {{ __('Update Bundle') }}
            </x-primary-button>
        </div>
    </form>
</x-modal>
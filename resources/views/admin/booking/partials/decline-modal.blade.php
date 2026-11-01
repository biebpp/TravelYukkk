<x-modal name="decline-booking-modal" focusable>
    <form 
        method="post" 
        x-bind:action="`/admin/booking/${selectedBooking.id}`"
        class="p-6"
    >
        @csrf
        @method('patch')
        <input type="hidden" name="status" value="declined">

        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Are you sure you want to decline this booking?') }}
        </h2>

        <div class="mt-4 p-4 bg-gray-50 rounded-lg space-y-2 text-sm text-gray-700">
            <div>
                <span class="text-gray-500">{{ __('Customer Name:') }}</span>
                <span class="font-semibold text-gray-900 ml-1" x-text="selectedBooking.name"></span>
            </div>
            <template x-if="selectedBooking.bundle">
                <div>
                    <span class="text-gray-500">{{ __('Tour Package:') }}</span>
                    <span class="font-semibold text-gray-900 ml-1" x-text="selectedBooking.bundle ? selectedBooking.bundle.name : ''"></span>
                </div>
            </template>
            <template x-if="selectedBooking.date">
                <div>
                    <span class="text-gray-500">{{ __('Booking Date:') }}</span>
                    <span class="font-semibold text-gray-900 ml-1" x-text="selectedBooking.date"></span>
                </div>
            </template>
        </div>

        <p class="mt-4 text-sm text-gray-600">
            {{ __('This will decline the booking request and update its status to declined.') }}
        </p>

        <div class="mt-6 flex justify-end gap-3">
            <button 
                type="button" 
                x-on:click="$dispatch('close')" 
                class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 transition"
            >
                {{ __('Cancel') }}
            </button>

            <x-delete-button type="submit">
                {{ __('Decline Booking') }}
            </x-delete-button>
        </div>
    </form>
</x-modal>

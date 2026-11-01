<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row w-full justify-between items-start md:items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight whitespace-nowrap">
                {{ __('Your Booking') }}
            </h2>
            <div class="flex items-center gap-2 sm:gap-3 w-full md:w-auto justify-end">
                <x-search-bar :action="route('client.booking')" placeholder="Search bookings..." />
            </div>
        </div>
    </x-slot>

    <div x-data="clientBookingManagement">
        <x-table-container>
            @forelse ($bookings as $booking)
                <x-row-card>
                    <div class="w-full">
                        <div>
                            <div class="flex flex-col">
                                <p class="text-xl font-semibold">{{ $booking->bundle->name }}</p>
                                <div class="flex flex-row font-semibold text-gray-600">
                                    <div class="flex flex-col w-full text-gray-600 text-md mb-2">
                                        <span>
                                             Status :
                                            @if ($booking->status == "payment")
                                                under-{{ $booking->status }}
                                            @else
                                                {{ $booking->status }}
                                            @endif
                                        </span>
                                    </div>
                                    <div class="flex justify-end gap-1" x-data="{ booking: {{ Js::from($booking) }} }">
                                        @if ($booking->status == "payment")
                                            <x-edit-button class="h-fit" x-on:click="openPaymentModal(booking)">
                                                {{ __('Pay') }}
                                            </x-edit-button>
                                        @endif
                                        <x-delete-button class="h-fit" x-on:click="openDeleteModal(booking)">
                                            Cancel
                                        </x-delete-button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </x-row-card>
            @empty
                <p class="text-gray-500 py-4 text-center">
                    {{ request('search') ? 'No bookings found matching "' . request('search') . '".' : 'There is no Booking.' }}
                </p>
            @endforelse
        </x-table-container>

        @include('client.partials.delete-modal')
        @include('client.partials.payment-modal')
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('clientBookingManagement', () => ({
                selectedUser: { id: null, name: '', bundle_id: '', status: 'pending' },

                clearErrors() {
                    document.querySelectorAll('.validation-error-container').forEach(el => el.innerHTML = '');
                },
                openPaymentModal(booking) {
                    const bundle = booking.bundle || {};
                    this.selectedUser = { 
                        id: booking.id,
                        name: booking.name,
                        bundle_id: booking.bundle_id,
                        price: bundle.price || '0',
                        slot: bundle.slot ?? 'Unlimited',
                        bundle_name: bundle.name || '',
                        description: bundle.description || '',
                        destinations: bundle.destinations || [],
                        destination_ids: (bundle.destinations || []).map(d => d.id.toString()) 
                    };
                    this.$dispatch('open-modal', 'payment-modal');
                },
                openDeleteModal(booking) {
                    this.selectedUser = booking;
                    this.$dispatch('open-modal', 'delete-modal');
                }
            }));
        });
    </script>
</x-app-layout>
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row w-full justify-between items-start md:items-center gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight whitespace-nowrap">
                {{ __('Booking Dashboard') }}
            </h2>
            <div class="flex items-center gap-2 sm:gap-3 w-full md:w-auto justify-end">
                <x-search-bar :action="route('admin.booking')" placeholder="Search bookings..." />
            </div>
        </div>
    </x-slot>

    <div x-data="{
        selectedBooking: { id: null, name: '', date: '', bundle: null },

        openAcceptModal(booking) {
            this.selectedBooking = booking;
            $dispatch('open-modal', 'accept-booking-modal');
        },
        openDeclineModal(booking) {
            this.selectedBooking = booking;
            $dispatch('open-modal', 'decline-booking-modal');
        }
    }">
        @if (session('message'))
            <div class="max-w-7xl mx-auto mb-4 p-4 text-sm text-green-700 bg-green-100 rounded-lg">
                {{ session('message') }}
            </div>
        @endif

        <x-table-container>
            @forelse ($bookings as $booking)
                @if (!($booking->status == "payment"))
                    <x-row-card>
                        <div class="w-full flex flex-row items-center gap-4">
                            <div class="flex w-full gap-4">
                                <div class="flex flex-col">
                                    <p class="text-lg font-semibold text-black">{{ $booking->name }}</p>
                                    @if ($booking->bundle)
                                        <p class="font-semibold text-gray-600"> Paket yang di pilih : {{ $booking->bundle->name }}</p>
                                    @endif
                                    <div class="flex flex-row"> 
                                        <p class="font-semibold text-gray-600">Status : {{ $booking->status }}</p>
                                    </div>
                                </div>
                            </div>
                            <div>
                                @if ($booking->status == "pending")
                                <div class="flex gap-2 md:flex-row flex-col">
                                    <x-edit-button type="button" x-on:click="openAcceptModal({{ Js::from([
                                        'id' => $booking->id,
                                        'name' => $booking->name,
                                        'date' => $booking->date,
                                        'bundle' => $booking->bundle ? ['name' => $booking->bundle->name] : null
                                    ]) }})">
                                        {{ __('Accept') }}
                                    </x-edit-button>
                                    <x-delete-button type="button" x-on:click="openDeclineModal({{ Js::from([
                                        'id' => $booking->id,
                                        'name' => $booking->name,
                                        'date' => $booking->date,
                                        'bundle' => $booking->bundle ? ['name' => $booking->bundle->name] : null
                                    ]) }})">
                                        {{ __('Decline') }}
                                    </x-delete-button>
                                </div>
                                @endif
                            </div>
                        </div>
                    </x-row-card>
                @endif
            @empty
                <p class="text-gray-500 py-4 text-center">
                    {{ request('search') ? 'No bookings found matching "' . request('search') . '".' : 'No bookings found.' }}
                </p>
            @endforelse
        </x-table-container>

        @include('admin.booking.partials.accept-modal')
        @include('admin.booking.partials.decline-modal')
    </div>
</x-app-layout>
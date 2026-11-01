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
        @if (session('message'))
            <div class="max-w-7xl mx-auto mb-4 p-4 text-sm text-green-700 bg-green-100 rounded-lg">
                {{ session('message') }}
            </div>
        @endif

        <x-table-container>
            @forelse ($bookings as $booking)
                <x-row-card>
                    <div class="w-full flex flex-col md:flex-row md:items-center justify-between gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $booking->status == 'accepted' ? 'bg-emerald-100 text-emerald-600' : ($booking->status == 'declined' ? 'bg-rose-100 text-rose-600' : ($booking->status == 'payment' ? 'bg-amber-100 text-summer-1' : 'bg-ocean-0 text-ocean-4')) }}">
                                @if($booking->status == 'accepted')
                                    <x-lucide-check-circle class="w-5 h-5" />
                                @elseif($booking->status == 'declined')
                                    <x-lucide-x-circle class="w-5 h-5" />
                                @elseif($booking->status == 'payment')
                                    <x-lucide-credit-card class="w-5 h-5" />
                                @else
                                    <x-lucide-clock class="w-5 h-5" />
                                @endif
                            </div>

                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <p class="text-base font-bold text-slate-900">{{ $booking->bundle->name ?? 'Tour Package' }}</p>
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $booking->status == 'accepted' ? 'bg-emerald-100 text-emerald-800' : ($booking->status == 'declined' ? 'bg-rose-100 text-rose-800' : ($booking->status == 'payment' ? 'bg-amber-100 text-amber-800' : 'bg-ocean-0 text-ocean-5 border border-ocean-1')) }}">
                                        @if($booking->status == 'payment')
                                            {{ __('Payment Required') }}
                                        @elseif($booking->status == 'pending')
                                            {{ __('Awaiting Confirmation') }}
                                        @elseif($booking->status == 'accepted')
                                            {{ __('Confirmed / Ticket Ready') }}
                                        @else
                                            {{ ucfirst($booking->status) }}
                                        @endif
                                    </span>
                                </div>

                                <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-600 mt-1.5">
                                    @if($booking->date)
                                        <span class="flex items-center gap-1 font-medium">
                                            <x-lucide-calendar class="w-3.5 h-3.5 text-slate-400" />
                                            {{ $booking->date->format('d M Y') }}
                                        </span>
                                    @endif

                                    <span class="flex items-center gap-1">
                                        <x-lucide-users class="w-3.5 h-3.5 text-slate-400" />
                                        {{ $booking->slots_count ?: 1 }} traveler(s)
                                    </span>

                                    <span class="flex items-center gap-1">
                                        <x-lucide-banknote class="w-3.5 h-3.5 text-slate-400" />
                                        @if($booking->custom_price !== null)
                                            <span class="line-through text-slate-400">Rp {{ number_format(($booking->bundle->price ?? 0) * ($booking->slots_count ?: 1) - ($booking->discount_amount ?: 0), 0, ',', '.') }}</span>
                                            <span class="font-bold text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded border border-amber-200">
                                                Special Deal: Rp {{ number_format($booking->custom_price, 0, ',', '.') }}
                                            </span>
                                        @else
                                            <span class="font-bold text-slate-900">
                                                Rp {{ number_format($booking->effective_price, 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </span>

                                    @if($booking->discount_amount > 0 && $booking->custom_price === null)
                                        <span class="text-emerald-600 font-semibold">
                                            (Special Offer: -Rp {{ number_format($booking->discount_amount, 0, ',', '.') }})
                                        </span>
                                    @endif
                                </div>

                                @if($booking->bundle && $booking->bundle->destinations->isNotEmpty())
                                    <div class="flex flex-wrap gap-1 mt-2">
                                        @foreach($booking->bundle->destinations as $dest)
                                            <span class="text-[11px] font-medium px-2 py-0.5 rounded bg-slate-100 text-slate-600">
                                                {{ $dest->name }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0 self-end md:self-center" x-data="{ booking: {{ Js::from($booking) }} }">
                            @if ($booking->status == "payment")
                                <x-edit-button class="h-fit" x-on:click="openPaymentModal(booking)">
                                    <x-lucide-credit-card class="w-3.5 h-3.5 mr-1" />
                                    {{ __('Pay Now') }}
                                </x-edit-button>
                            @endif

                            @if(in_array($booking->status, ['payment', 'pending']))
                                <x-delete-button class="h-fit" x-on:click="openDeleteModal(booking)">
                                    {{ __('Cancel') }}
                                </x-delete-button>
                            @endif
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
                    const price = booking.custom_price !== null && booking.custom_price !== undefined 
                        ? booking.custom_price 
                        : (booking.nominal || (bundle.price ? (bundle.price * (booking.slots_count || 1) - (booking.discount_amount || 0)) : 0));

                    this.selectedUser = { 
                        id: booking.id,
                        name: booking.name,
                        bundle_id: booking.bundle_id,
                        price: price,
                        slot: bundle.slot ?? 'Unlimited',
                        slots_count: booking.slots_count || 1,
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
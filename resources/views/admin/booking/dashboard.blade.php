<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row w-full justify-between items-start md:items-center gap-4">
            <h2 class="font-bold text-2xl text-slate-900 dark:text-white leading-tight whitespace-nowrap">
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
            <div class="max-w-7xl mx-auto mb-4 p-4 text-sm text-green-700 dark:text-green-300 bg-green-100 dark:bg-green-950/50 rounded-lg">
                {{ session('message') }}
            </div>
        @endif

        <x-table-container>
            @forelse ($bookings as $booking)
                @if (!($booking->status == "payment"))
                    <x-row-card>
                        <div class="w-full flex flex-col md:flex-row md:items-center justify-between gap-4">
                            <div class="flex items-start gap-4">
                                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 {{ $booking->status == 'accepted' ? 'bg-emerald-100 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400' : ($booking->status == 'declined' ? 'bg-rose-100 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400' : 'bg-amber-100 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400') }}">
                                    @if($booking->status == 'accepted')
                                        <x-lucide-check-circle class="w-5 h-5" />
                                    @elseif($booking->status == 'declined')
                                        <x-lucide-x-circle class="w-5 h-5" />
                                    @else
                                        <x-lucide-clock class="w-5 h-5" />
                                    @endif
                                </div>
                                <div>
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <p class="text-base font-bold text-slate-900 dark:text-white">{{ $booking->name }}</p>
                                        @if($booking->user && $booking->user->email)
                                            <span class="text-xs text-slate-400 dark:text-slate-400">({{ $booking->user->email }})</span>
                                        @endif
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $booking->status == 'accepted' ? 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300' : ($booking->status == 'declined' ? 'bg-rose-100 dark:bg-rose-950/60 text-rose-800 dark:text-rose-300' : 'bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300') }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </div>

                                    @if ($booking->bundle)
                                        <p class="text-sm font-semibold text-ocean-4 dark:text-ocean-3 mt-0.5">
                                            {{ $booking->bundle->name }}
                                        </p>
                                    @endif

                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-600 dark:text-slate-300 mt-1.5">
                                        @if($booking->date)
                                            <span class="flex items-center gap-1">
                                                <x-lucide-calendar class="w-3.5 h-3.5 text-slate-400" />
                                                {{ $booking->date->format('d M Y') }}
                                            </span>
                                        @endif

                                        <span class="flex items-center gap-1">
                                            <x-lucide-users class="w-3.5 h-3.5 text-slate-400" />
                                            {{ $booking->slots_count ?: 1 }} seat(s)
                                        </span>

                                        @if($booking->phone)
                                            <span class="flex items-center gap-1">
                                                <x-lucide-phone class="w-3.5 h-3.5 text-slate-400" />
                                                {{ $booking->phone }}
                                            </span>
                                        @endif

                                        @if($booking->discount_amount > 0 && $booking->custom_price === null)
                                            <span class="text-emerald-600 dark:text-emerald-400 font-semibold">
                                                (Special Offer: -Rp {{ number_format($booking->discount_amount, 0, ',', '.') }})
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Financial Outcome, Deal Price & Profit Row -->
                                    <div class="flex flex-wrap items-center gap-2.5 mt-2.5 pt-2 border-t border-slate-100 dark:border-slate-700/60 text-xs">
                                        <!-- Price / Deal Price -->
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg {{ $booking->custom_price !== null ? 'bg-amber-50 dark:bg-amber-950/50 text-amber-900 dark:text-amber-300 border border-amber-200 dark:border-amber-800' : 'bg-slate-100 dark:bg-slate-700/60 text-slate-800 dark:text-slate-200 border border-slate-200 dark:border-slate-700' }}">
                                            <x-lucide-banknote class="w-3.5 h-3.5 {{ $booking->custom_price !== null ? 'text-amber-600 dark:text-amber-400' : 'text-slate-500' }}" />
                                            <span class="text-[10px] uppercase font-bold text-slate-400">Price:</span>
                                            @if($booking->custom_price !== null)
                                                <span class="line-through text-slate-400">Rp {{ number_format(($booking->bundle->price ?? 0) * ($booking->slots_count ?: 1) - ($booking->discount_amount ?: 0), 0, ',', '.') }}</span>
                                                <span class="font-bold text-amber-700 dark:text-amber-400">Deal: Rp {{ number_format($booking->custom_price, 0, ',', '.') }}</span>
                                            @else
                                                <span class="font-bold">Rp {{ number_format($booking->effective_price, 0, ',', '.') }}</span>
                                            @endif
                                        </div>

                                        <!-- Outcome / Operational Cost -->
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-rose-50 dark:bg-rose-950/50 text-rose-800 dark:text-rose-300 border border-rose-200 dark:border-rose-900/60">
                                            <x-lucide-receipt class="w-3.5 h-3.5 text-rose-500" />
                                            <span class="text-[10px] uppercase font-bold text-rose-400">Outcome:</span>
                                            <span class="font-bold">Rp {{ number_format($booking->outcome, 0, ',', '.') }}</span>
                                        </div>

                                        <!-- Net Profit -->
                                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-emerald-50 dark:bg-emerald-950/50 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-900/60 font-bold">
                                            <x-lucide-trending-up class="w-3.5 h-3.5 text-emerald-600 dark:text-emerald-400" />
                                            <span class="text-[10px] uppercase font-bold text-emerald-500">Profit:</span>
                                            <span>Rp {{ number_format($booking->profit, 0, ',', '.') }}</span>
                                        </div>
                                    </div>

                                    @if($booking->notes)
                                        <p class="text-xs text-slate-500 dark:text-slate-400 italic mt-1.5 bg-slate-50 dark:bg-slate-900/70 p-1.5 rounded border border-slate-100 dark:border-slate-700">
                                            "{{ $booking->notes }}"
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="flex items-center gap-2 shrink-0">
                                @if ($booking->status == "pending")
                                    <x-button variant="success" type="button" x-on:click="openAcceptModal({{ Js::from([
                                        'id' => $booking->id,
                                        'name' => $booking->name,
                                        'date' => $booking->date ? $booking->date->format('Y-m-d') : null,
                                        'slots_count' => $booking->slots_count ?: 1,
                                        'discount_amount' => $booking->discount_amount ?: 0,
                                        'custom_price' => $booking->custom_price,
                                        'outcome' => $booking->outcome ?: ($booking->bundle ? $booking->bundle->calculateOutcome($booking->slots_count ?: 1) : 0),
                                        'nominal' => $booking->effective_price,
                                        'bundle' => $booking->bundle ? ['name' => $booking->bundle->name, 'price' => $booking->bundle->price] : null
                                    ]) }})">
                                        {{ __('Accept') }}
                                    </x-button>
                                    <x-delete-button type="button" x-on:click="openDeclineModal({{ Js::from([
                                        'id' => $booking->id,
                                        'name' => $booking->name,
                                        'date' => $booking->date ? $booking->date->format('Y-m-d') : null,
                                        'bundle' => $booking->bundle ? ['name' => $booking->bundle->name] : null
                                    ]) }})">
                                        {{ __('Decline') }}
                                    </x-delete-button>
                                @elseif($booking->status == "accepted")
                                    <x-edit-button type="button" x-on:click="openAcceptModal({{ Js::from([
                                        'id' => $booking->id,
                                        'name' => $booking->name,
                                        'date' => $booking->date ? $booking->date->format('Y-m-d') : null,
                                        'slots_count' => $booking->slots_count ?: 1,
                                        'discount_amount' => $booking->discount_amount ?: 0,
                                        'custom_price' => $booking->custom_price,
                                        'outcome' => $booking->outcome ?: ($booking->bundle ? $booking->bundle->calculateOutcome($booking->slots_count ?: 1) : 0),
                                        'nominal' => $booking->effective_price,
                                        'bundle' => $booking->bundle ? ['name' => $booking->bundle->name, 'price' => $booking->bundle->price] : null
                                    ]) }})">
                                        {{ __('Adjust Deal / Outcome') }}
                                    </x-edit-button>
                                @endif
                            </div>
                        </div>
                    </x-row-card>
                @endif
            @empty
                <p class="text-slate-500 dark:text-slate-400 py-6 text-center">
                    {{ request('search') ? 'No bookings found matching "' . request('search') . '".' : 'No bookings found.' }}
                </p>
            @endforelse
        </x-table-container>

        @include('admin.booking.partials.accept-modal')
        @include('admin.booking.partials.decline-modal')
    </div>
</x-app-layout>

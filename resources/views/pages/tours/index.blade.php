<x-head>
    <div x-data="toursCatalog" class="min-h-screen bg-slate-50 text-slate-800 flex flex-col">
        <!-- Header -->
        <header class="relative text-white overflow-hidden">
            <div class="absolute inset-0">
                <img class="w-full h-full object-cover object-center"
                    src="{{ asset('images/1.png') }}" alt="Single Destination Tours">
                <div class="absolute inset-0 bg-gradient-to-b from-[#02152c]/85 via-[#03254c]/75 to-[#02152c]/90"></div>
            </div>

            <div class="relative z-10">
                <x-navbar></x-navbar>

                <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-20 text-center">
                    <span class="ephesis-regular text-4xl sm:text-5xl md:text-6xl text-summer-2 block mb-2 drop-shadow">
                        One Destination, Infinite Memories
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white mb-4 drop-shadow-sm">
                        Single Destination Tours & Day Trips
                    </h1>
                    <p class="text-white/90 text-sm sm:text-base max-w-2xl mx-auto font-light leading-relaxed mb-8 drop-shadow">
                        Immerse yourself deeply in Indonesia's most iconic natural landmarks. Carefully curated one-day 
                        excursions focused entirely on one unforgettable destination.
                    </p>

                    <!-- Search Bar -->
                    <div class="max-w-2xl mx-auto">
                        <form method="GET" action="{{ route('tours') }}"
                            class="relative flex items-center bg-white rounded-2xl p-2 shadow-2xl border border-white/20">
                            <div class="pl-3.5 pr-2 text-ocean-4">
                                <x-lucide-search class="w-5 h-5" />
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search by destination name, tour, or city..."
                                class="w-full py-2.5 px-2 text-sm sm:text-base text-slate-800 placeholder-slate-400 bg-transparent border-none focus:outline-none focus:ring-0" />
                            @if(request('search'))
                                <a href="{{ route('tours') }}" title="Clear search"
                                    class="p-2 text-slate-400 hover:text-slate-600 transition">
                                    <x-lucide-x class="w-4 h-4" />
                                </a>
                            @endif
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm tracking-wider uppercase transition shadow-md shadow-emerald-600/30 shrink-0">
                                <span>Search</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Catalog -->
        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <!-- Header bar & counters -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200">
                <div>
                    <h2 class="text-xl font-bold text-slate-900 flex items-center gap-2">
                        <span>Single Destination Tours</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                            Day Trips
                        </span>
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Showing {{ $tours->count() }} tour{{ $tours->count() === 1 ? '' : 's' }} ready for immediate booking
                    </p>
                </div>

                @if(request('search'))
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-500">Filtered by:</span>
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span>"{{ request('search') }}"</span>
                            <a href="{{ route('tours') }}" class="text-emerald-600 hover:text-emerald-800">
                                <x-lucide-x class="w-3.5 h-3.5" />
                            </a>
                        </span>
                        <a href="{{ route('tours') }}" class="text-xs text-emerald-600 hover:underline font-medium ml-1">
                            Reset
                        </a>
                    </div>
                @endif
            </div>

            @if($tours->isEmpty())
                <x-empty-state title="No Single Destination Tours Found"
                    description="We couldn't find any single destination tours matching your criteria. Try another keyword or explore our holiday packages."
                    actionLabel="View All Single Tours" :actionUrl="route('tours')">
                    <x-slot:icon>
                        <x-lucide-map-pin class="w-8 h-8" />
                    </x-slot:icon>
                </x-empty-state>
            @else
                @php
                    $sampleImages = [
                        'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=700&q=80',
                        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=700&q=80',
                        'https://images.unsplash.com/photo-1512100356356-de1b84283e18?auto=format&fit=crop&w=700&q=80',
                        'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=700&q=80',
                        'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=700&q=80',
                        'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=700&q=80',
                        'https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=700&q=80',
                        'https://images.unsplash.com/photo-1544644181-1484b3fdfc62?auto=format&fit=crop&w=700&q=80',
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mt-8">
                    @foreach ($tours as $tour)
                        @php
                            $coverImage = $sampleImages[$tour->id % count($sampleImages)];
                            $isSoldOut = !is_null($tour->slot) && $tour->slot <= 0;
                            $destination = $tour->destinations->first();
                        @endphp
                        <div class="group relative bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1.5 border border-slate-100 flex flex-col justify-between">
                            <!-- Card Image -->
                            <div class="relative h-56 w-full overflow-hidden bg-slate-100">
                                <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
                                     src="{{ $coverImage }}"
                                     alt="{{ $tour->name }}"
                                     loading="lazy" />
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-black/25 to-transparent"></div>

                                <!-- Badges (Top) -->
                                <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-1.5 flex-wrap">
                                        @if(!is_null($tour->slot))
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold backdrop-blur-md {{ $tour->slot > 0 ? 'bg-emerald-700/80 text-white border border-emerald-300/30' : 'bg-rose-600/80 text-white' }}">
                                                {{ $tour->slot > 0 ? $tour->slot . ' ' . __('Seats left') : __('Sold Out') }}
                                            </span>
                                        @endif

                                        @if(!empty($tour->discount_min_slots) && !empty($tour->discount_rate))
                                            <span class="px-2.5 py-1 rounded-full text-xs font-bold backdrop-blur-md bg-summer-1/90 text-white border border-orange-300/40 shadow-sm flex items-center gap-1">
                                                <x-lucide-badge-percent class="w-3.5 h-3.5" />
                                                <span>{{ $tour->discount_rate }}% OFF</span>
                                            </span>
                                        @endif
                                    </div>

                                    @if($tour->rating)
                                        <span class="px-2 py-1 rounded-full bg-black/40 backdrop-blur-md text-amber-300 text-xs font-bold flex items-center gap-1 shadow-sm">
                                            <x-lucide-star class="w-3 h-3 fill-amber-300 text-amber-300" />
                                            <span>{{ number_format($tour->rating, 1) }}</span>
                                        </span>
                                    @endif
                                </div>

                                <!-- Title on Image -->
                                <div class="absolute bottom-3 left-3 right-3 text-white">
                                    <h3 class="text-base font-bold leading-tight drop-shadow-sm group-hover:text-amber-200 transition">
                                        {{ $tour->name }}
                                    </h3>
                                    @if($destination)
                                        <p class="text-xs text-slate-200 font-medium flex items-center gap-1 mt-1">
                                            <x-lucide-map-pin class="w-3.5 h-3.5 text-emerald-400 shrink-0" />
                                            <span class="truncate">{{ $destination->name }}</span>
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <!-- Card Body -->
                            <div class="p-5 flex-1 flex flex-col justify-between">
                                <div>
                                    @if($destination && $destination->address)
                                        <p class="text-[11px] text-slate-400 flex items-center gap-1 mb-2.5">
                                            <x-lucide-navigation class="w-3 h-3 text-slate-400 shrink-0" />
                                            <span class="truncate">{{ $destination->address }}</span>
                                        </p>
                                    @endif

                                    <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                                        {{ $tour->description }}
                                    </p>
                                </div>

                                <!-- Card Footer: Price & Actions -->
                                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                                    <div>
                                        <span class="text-[10px] uppercase tracking-wider text-slate-400 font-medium block">Price / Person</span>
                                        <p class="text-base font-extrabold text-emerald-700">
                                            Rp {{ number_format($tour->price, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-1.5 ml-auto">
                                        <!-- View Detail Button -->
                                        <button type="button" x-on:click="openViewModal({{ Js::from($tour) }})"
                                            title="View Details"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold transition">
                                            <span>Detail</span>
                                        </button>

                                        <!-- Book Button -->
                                        @if ($isSoldOut)
                                            <button type="button" disabled aria-disabled="true"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-gray-200 text-gray-400 text-xs font-semibold cursor-not-allowed select-none">
                                                <span>Sold</span>
                                            </button>
                                        @else
                                            <button type="button" x-on:click="openBookingModal({{ Js::from($tour) }})"
                                                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition shadow-sm shadow-emerald-600/20">
                                                <x-lucide-calendar-plus class="w-3.5 h-3.5" />
                                                <span>Book</span>
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </main>

        <x-footer class="mt-12" />

        <!-- Detail Modal -->
        @include('pages.tours.partials.view-modal')

        <!-- Booking Modal -->
        @include('pages.tours.partials.booking-modal')
    </div>

    <!-- Alpine State Script -->
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('toursCatalog', () => ({
                selectedTour: {
                    id: null,
                    name: '',
                    description: '',
                    price: 0,
                    slot: null,
                    discount_min_slots: null,
                    discount_rate: null,
                    destination: null
                },
                bookingSlots: 1,
                paymentAction: 'pay_now',

                openViewModal(tour) {
                    this.selectedTour = {
                        ...tour,
                        destination: (tour.destinations && tour.destinations.length) ? tour.destinations[0] : null
                    };
                    this.$dispatch('open-modal', 'view-tour-modal');
                },

                openBookingModal(tour) {
                    this.selectedTour = {
                        ...tour,
                        destination: (tour.destinations && tour.destinations.length) ? tour.destinations[0] : null
                    };
                    this.bookingSlots = 1;
                    this.paymentAction = 'pay_now';
                    // Close view modal if open
                    this.$dispatch('close');
                    setTimeout(() => {
                        this.$dispatch('open-modal', 'book-tour-modal');
                    }, 50);
                },

                incrementSlots() {
                    const max = this.selectedTour.slot !== null ? this.selectedTour.slot : 99;
                    if (this.bookingSlots < max) {
                        this.bookingSlots++;
                    }
                },

                decrementSlots() {
                    if (this.bookingSlots > 1) {
                        this.bookingSlots--;
                    }
                },

                get isDiscountActive() {
                    return this.selectedTour.discount_min_slots &&
                        this.selectedTour.discount_rate &&
                        this.bookingSlots >= this.selectedTour.discount_min_slots;
                },

                get calculatedDiscount() {
                    if (this.isDiscountActive) {
                        const subtotal = (this.selectedTour.price || 0) * this.bookingSlots;
                        return subtotal * (this.selectedTour.discount_rate / 100);
                    }
                    return 0;
                },

                get calculatedTotal() {
                    const subtotal = (this.selectedTour.price || 0) * this.bookingSlots;
                    return Math.max(0, subtotal - this.calculatedDiscount);
                }
            }));
        });
    </script>
</x-head>


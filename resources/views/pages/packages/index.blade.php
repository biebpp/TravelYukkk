<x-head>
    <div x-data="packagesCatalog" class="min-h-screen bg-slate-50 text-slate-800 flex flex-col">
        <header class="relative text-white overflow-hidden">
            <div class="absolute inset-0">
                <img class="w-full h-full object-cover object-center"
                    src="{{ asset('images/2.png') }}" alt="Packages Header">
                <div class="absolute inset-0 bg-gradient-to-b from-[#02152c]/80 via-[#03254c]/65 to-[#02152c]/85"></div>
            </div>

            <div class="relative z-10">
                <x-navbar></x-navbar>

                <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-20 text-center">
                    <span class="ephesis-regular text-4xl sm:text-5xl md:text-6xl text-summer-2 block mb-2 drop-shadow">
                        Explore the World with Us
                    </span>
                    <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-white mb-4 drop-shadow-sm">
                        Tour Packages & Holiday Bundles
                    </h1>
                    <p class="text-white/90 text-sm sm:text-base max-w-2xl mx-auto font-light leading-relaxed mb-8 drop-shadow">
                        Discover handpicked travel experiences, all-inclusive tour bundles, and breathtaking destinations
                        crafted just for you.
                    </p>

                    <div class="max-w-2xl mx-auto">
                        <form method="GET" action="{{ route('packages') }}"
                            class="relative flex items-center bg-white rounded-2xl p-2 shadow-2xl border border-white/20">
                            <div class="pl-3.5 pr-2 text-ocean-4">
                                <x-lucide-search class="w-5 h-5" />
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Search by package, destination, or keyword..."
                                class="w-full py-2.5 px-2 text-sm sm:text-base text-slate-800 placeholder-slate-400 bg-transparent border-none focus:outline-none focus:ring-0" />
                            @if(request('search'))
                                <a href="{{ route('packages') }}" title="Clear search"
                                    class="p-2 text-slate-400 hover:text-slate-600 transition">
                                    <x-lucide-x class="w-4 h-4" />
                                </a>
                            @endif
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-summer-1 hover:bg-orange-600 text-white font-bold text-xs sm:text-sm tracking-wider uppercase transition shadow-md shadow-orange-500/30 shrink-0">
                                <span>Search</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-slate-200">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">
                        Available Tour Packages
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                        Showing {{ $bundles->count() }} package{{ $bundles->count() === 1 ? '' : 's' }} ready to book
                    </p>
                </div>

                @if(request('search'))
                    <div class="flex items-center gap-2">
                        <span class="text-xs text-slate-500">Filtered by:</span>
                        <span
                            class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-ocean-0 text-ocean-5 border border-ocean-2">
                            <span>"{{ request('search') }}"</span>
                            <a href="{{ route('packages') }}" class="text-ocean-4 hover:text-ocean-5">
                                <x-lucide-x class="w-3.5 h-3.5" />
                            </a>
                        </span>
                        <a href="{{ route('packages') }}" class="text-xs text-ocean-4 hover:underline font-medium ml-1">
                            Reset
                        </a>
                    </div>
                @endif
            </div>

            @if($bundles->isEmpty())
                <x-empty-state title="No Tour Packages Found"
                    description="We couldn't find any packages matching your search criteria. Try a different keyword or browse all available packages."
                    actionLabel="View All Packages" :actionUrl="route('packages')">
                    <x-slot:icon>
                        <x-lucide-compass class="w-8 h-8" />
                    </x-slot:icon>
                </x-empty-state>
            @else
                @php
                    $sampleImages = [
                        'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=600&q=80',
                        'https://images.unsplash.com/photo-1512100356356-de1b84283e18?auto=format&fit=crop&w=600&q=80',
                        'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80',
                        'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=600&q=80',
                        'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=600&q=80',
                        'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=600&q=80',
                    ];
                @endphp

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mt-8">
                    @foreach ($bundles as $bundle)
                        @php
                            $coverImage = $sampleImages[$bundle->id % count($sampleImages)];
                            $isSoldOut = !is_null($bundle->slot) && $bundle->slot <= 0;
                        @endphp
                        <div x-data="{ bundle: {{ Js::from($bundle) }} }">
                            <x-package-card :title="$bundle->name" :price="$bundle->price" :slots="$bundle->slot"
                                :discountMinSlots="$bundle->discount_min_slots" :discountRate="$bundle->discount_rate"
                                :description="$bundle->description" :destinations="$bundle->destinations" :image="$coverImage">
                                <x-slot:action>
                                    @if ($isSoldOut)
                                        <button type="button" disabled aria-disabled="true"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-gray-200 text-gray-400 text-xs font-semibold cursor-not-allowed pointer-events-none select-none">
                                            <x-lucide-ban class="w-3.5 h-3.5" />
                                            <span>Sold Out</span>
                                        </button>
                                    @else
                                        <button type="button" x-on:click="openViewModal(bundle)"
                                            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-ocean-4 hover:bg-ocean-5 text-white text-xs font-semibold transition shadow-sm">
                                            <span>Details</span>
                                            <x-lucide-arrow-right class="w-3.5 h-3.5" />
                                        </button>
                                    @endif
                                </x-slot:action>
                            </x-package-card>
                        </div>
                    @endforeach
                </div>
            @endif
        </main>

        <x-footer class="mt-12" />

        @include('pages.packages.partials.view-modal')
        <x-auth-required-modal />
    </div>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('packagesCatalog', () => ({
                selectedBundle: {
                    id: null,
                    name: '',
                    description: '',
                    price: '',
                    slot: '',
                    destination_ids: []
                },

                openViewModal(bundle) {
                    this.selectedBundle = {
                        ...bundle,
                        destination_ids: (bundle.destinations || []).map(d => d.id.toString())
                    };
                    this.$dispatch('open-modal', 'view-bundle-modal');
                },

                handleBooking(id) {
                    @auth
                        window.location.href = `/packages/${id}`;
                    @else
                        this.$dispatch('close');
                        setTimeout(() => {
                            window.dispatchEvent(new CustomEvent('open-modal', { detail: 'auth-required-modal' }));
                        }, 150);
                    @endauth
                }
            }));
        });
    </script>
</x-head>
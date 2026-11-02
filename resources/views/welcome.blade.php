<x-head>
  <div x-data="packagesCatalog" class="relative bg-gray-100 text-slate-800 min-h-screen">
    <div class="relative text-white min-h-screen overflow-hidden">
      <div class="absolute inset-0 bg-black">
        <img class="w-full h-full object-cover object-center opacity-75" src="{{ asset('images/2.png') }}"
          alt="Hero Background">
        <div class="absolute inset-0 bg-gradient-to-b from-[#02152c]/70 via-[#03254c]/40 to-[#02152c]/80"></div>
      </div>

      <div class="relative z-10 flex flex-col h-screen">
        <x-navbar></x-navbar>

        <div id="hero" class="relative flex-1 flex flex-col items-center justify-center px-4 text-center">
          <div class="relative z-10 max-w-8xl mx-auto flex flex-col items-center">
            <h1
              class="ephesis-regular text-white font-black text-5xl sm:text-7xl md:text-8xl lg:text-9xl drop-shadow-md">
              The World is Waiting for You
            </h1>
            <h2 class="text-white/95 font-light text-2xl sm:text-3xl md:text-5xl mt-2 tracking-wide drop-shadow">
              Explore the World with us.
            </h2>

            <a href="{{ route('packages') }}"
              class="mt-8 inline-flex items-center gap-3 px-8 py-3.5 bg-ocean-4 hover:bg-ocean-5 text-white font-bold text-sm tracking-wider uppercase rounded-full shadow-lg shadow-ocean-4/30 transform hover:-translate-y-0.5 transition duration-200">
              <x-lucide-calendar-check class="w-5 h-5" />
              <span>BOOK NOW</span>
            </a>
          </div>
        </div>
      </div>
    </div>

    <section id="destinations" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
      <h2 class="ephesis-regular text-6xl sm:text-7xl md:text-8xl text-center text-slate-800 mb-12">
        Popular Destination
      </h2>
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
        <x-destination-card title="Nusantara" location="Indonesia"
          image="https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?auto=format&fit=crop&w=600&q=80"
          rating="4.9"
          description="Explore the untouched beauty of coastal islands, crystal clear waters, and exotic marine life." />

        <x-destination-card title="Raja Ampat" location="Papua Barat"
          image="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=600&q=80"
          rating="5.0"
          description="World-renowned turquoise lagoons, limestone karst cliffs, and rich underwater biodiversity." />

        <x-destination-card title="Nusa Penida" location="Bali"
          image="https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=600&q=80"
          rating="4.8"
          description="Dramatic coastal cliffs, breathtaking viewpoints, and secluded white sand beaches in Bali." />

        <x-destination-card title="Mount Bromo" location="Jawa Timur"
          image="https://images.unsplash.com/photo-1605649487212-47bdab064df7?auto=format&fit=crop&w=600&q=80"
          rating="4.9"
          description="Iconic sunrise volcanic vistas, vast sea of sand, and unforgettable mountain jeep adventures." />
      </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 my-8">
      <div class="relative rounded-2xl overflow-hidden h-72 sm:h-96 md:h-[28rem] w-full shadow-xl group">
        <img class="w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105"
          src="{{ asset('images/1.png') }}" alt="Showcase Video">
        <div class="absolute inset-0 bg-black/35 group-hover:bg-black/25 transition-colors"></div>

        <div class="absolute inset-0 flex items-center justify-center">
          <a href="{{ route('packages') }}"
            class="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-white/90 backdrop-blur-sm text-slate-800 hover:bg-white hover:scale-110 transition duration-300 shadow-2xl flex items-center justify-center group-hover:shadow-white/20">
            <x-lucide-play class="w-7 h-7 sm:w-8 sm:h-8 fill-slate-800 text-slate-800 ml-1" />
          </a>
        </div>
      </div>
    </section>

    <section id="recommendations" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
      <h2 class="ephesis-regular text-6xl sm:text-7xl md:text-8xl text-center text-slate-800 mb-12">
        Recommendation Packages
      </h2>
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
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

        @forelse($bundles ?? [] as $bundle)
          @php
            $coverImage = $sampleImages[$bundle->id % count($sampleImages)];
            $isSoldOut = !is_null($bundle->slot) && $bundle->slot <= 0;
          @endphp
          <x-package-card :title="$bundle->name" :price="$bundle->price" :slots="$bundle->slot"
            :discountMinSlots="$bundle->discount_min_slots" :discountRate="$bundle->discount_rate" :image="$coverImage"
            :description="$bundle->description" :destinations="$bundle->destinations">
            <x-slot:action>
              @if($isSoldOut)
                <button type="button" disabled aria-disabled="true"
                  class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-gray-200 text-gray-400 text-xs font-semibold cursor-not-allowed pointer-events-none select-none">
                  <x-lucide-ban class="w-3.5 h-3.5" />
                  <span>Sold Out</span>
                </button>
              @else
                <button type="button" x-on:click="openViewModal({{ Js::from($bundle) }})"
                  class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-ocean-4 hover:bg-ocean-5 text-white text-xs font-semibold transition shadow-sm">
                  <span>View Details</span>
                  <x-lucide-arrow-right class="w-3.5 h-3.5" />
                </button>
              @endif
            </x-slot:action>
          </x-package-card>
        @empty
          <div class="col-span-3 text-center py-12 text-slate-400">
            <p>No recommendation packages available at the moment.</p>
          </div>
        @endforelse
      </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div
        class="bg-white/90 backdrop-blur-sm rounded-2xl p-8 sm:p-12 shadow-lg border border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-6">
        <div>
          <span class="text-xs font-bold uppercase tracking-wider text-emerald-600 block mb-1">Discover Your Next Journey</span>
          <h3 class="text-2xl sm:text-3xl font-bold text-slate-800">Ready to Explore More?</h3>
          <p class="text-slate-500 text-sm mt-1 max-w-lg">
            Temukan paket wisata liburan atau tour satu destinasi pilihan dan mulai petualangan tak terlupakan bersama TravelYuk.
          </p>
        </div>
        <div class="flex items-center gap-3">
          <a href="{{ route('tours') }}"
            class="px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold shadow-md shadow-emerald-600/25 transition">
            Single Tours
          </a>
          <a href="{{ route('packages') }}"
            class="px-5 py-3 rounded-xl bg-ocean-4 hover:bg-ocean-5 text-white text-xs sm:text-sm font-bold shadow-md shadow-ocean-4/25 transition">
            All Packages
          </a>
        </div>
      </div>
    </section>

    <x-footer class="mt-16" />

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
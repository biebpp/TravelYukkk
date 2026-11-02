<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<x-head>
    <body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen flex flex-col">
        <header class="bg-white border-b border-slate-100 sticky top-0 z-30 shadow-sm">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-20 flex items-center justify-between gap-4">
                <a href="/" class="flex items-center gap-2 hover:opacity-90 transition">
                    <img src="{{ asset('images/BLogo_nocut.svg') }}" alt="TravelYuk" class="h-9 sm:h-10 w-auto">
                </a>

                <div class="hidden md:flex items-center gap-6 text-sm font-semibold text-slate-600">
                    <a href="/" class="hover:text-ocean-4 transition">Home</a>
                    <a href="{{ route('packages') }}" class="hover:text-ocean-4 transition">Packages</a>
                    <a href="{{ route('tours') }}" class="hover:text-ocean-4 transition">Tours</a>
                    <a href="/#recommendations" class="hover:text-ocean-4 transition">Recommendations</a>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('packages') }}" class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-slate-600 hover:text-ocean-4 px-3 py-1.5 rounded-lg hover:bg-slate-50 transition">
                        <x-lucide-arrow-left class="w-4 h-4" />
                        <span class="hidden sm:inline">Back to Packages</span>
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-ocean-0 text-ocean-4 border border-ocean-1 hover:bg-ocean-1/60 text-xs sm:text-sm font-bold transition">
                            <x-lucide-user-round class="w-4 h-4" />
                            <span>{{ Auth::user()->name }}</span>
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        <div class="bg-white border-b border-slate-100 py-3">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-center sm:justify-start gap-2 sm:gap-4 text-xs font-semibold text-slate-500">
                    <div class="flex items-center gap-1.5 text-emerald-600">
                        <span class="w-5 h-5 rounded-full bg-emerald-100 flex items-center justify-center text-[11px] font-black">✓</span>
                        <span>Select Package</span>
                    </div>
                    <span class="text-slate-300">───</span>
                    <div class="flex items-center gap-1.5 text-ocean-4 font-bold">
                        <span class="w-5 h-5 rounded-full bg-ocean-4 text-white flex items-center justify-center text-[11px] font-black">2</span>
                        <span>Booking & Checkout</span>
                    </div>
                    <span class="text-slate-300">───</span>
                    <div class="flex items-center gap-1.5 text-slate-400">
                        <span class="w-5 h-5 rounded-full bg-slate-100 flex items-center justify-center text-[11px] font-bold">3</span>
                        <span>Confirmation</span>
                    </div>
                </div>
            </div>
        </div>

        @php
            $sampleImages = [
                'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1512100356356-de1b84283e18?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1537996194471-e657df975ab4?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=800&q=80',
                'https://images.unsplash.com/photo-1476514525535-07fb3b4ae5f1?auto=format&fit=crop&w=800&q=80',
            ];
            $coverImage = $sampleImages[$bundle->id % count($sampleImages)];
            $availableSlots = $bundle->slot !== null ? $bundle->slot : 99;
            $hasSpecialOffer = !empty($bundle->discount_min_slots) && !empty($bundle->discount_rate);
        @endphp

        <main class="flex-1 py-8 sm:py-10" 
              x-data="{
                  basePrice: {{ (float) $bundle->price }},
                  availableSlots: {{ (int) $availableSlots }},
                  discountMinSlots: {{ $bundle->discount_min_slots ? (int) $bundle->discount_min_slots : 'null' }},
                  discountRate: {{ $bundle->discount_rate ? (float) $bundle->discount_rate : 0 }},
                  slots: 1,
                  paymentMethod: 'BCA Virtual Account',
                  paymentAction: 'pay_now',

                  get subtotal() {
                      return this.basePrice * this.slots;
                  },
                  get isDiscountEligible() {
                      return this.discountMinSlots !== null && this.slots >= this.discountMinSlots;
                  },
                  get discountAmount() {
                      if (this.isDiscountEligible) {
                          return this.subtotal * (this.discountRate / 100);
                      }
                      return 0;
                  },
                  get grandTotal() {
                      return Math.max(0, this.subtotal - this.discountAmount);
                  },
                  incrementSlots() {
                      if (this.slots < this.availableSlots) {
                          this.slots++;
                      }
                  },
                  decrementSlots() {
                      if (this.slots > 1) {
                          this.slots--;
                      }
                  },
                  formatRupiah(num) {
                      return Math.round(num).toLocaleString('id-ID');
                  }
              }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                @if (session('message'))
                    <div class="mb-6 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center gap-2">
                        <x-lucide-check-circle class="w-5 h-5 text-emerald-600 shrink-0" />
                        <span>{{ session('message') }}</span>
                    </div>
                @endif

                @if (isset($errors) && $errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                        <div class="font-bold mb-1 flex items-center gap-2">
                            <x-lucide-alert-circle class="w-4 h-4 text-rose-600" />
                            <span>Please check the errors below:</span>
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($availableSlots <= 0)
                    <div class="bg-white rounded-2xl p-8 sm:p-12 text-center shadow-sm border border-slate-200 max-w-2xl mx-auto">
                        <div class="w-16 h-16 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center mx-auto mb-4">
                            <x-lucide-ban class="w-8 h-8" />
                        </div>
                        <h2 class="text-2xl font-bold text-slate-900 mb-2">Package is Sold Out</h2>
                        <p class="text-sm text-slate-500 mb-6">
                            Unfortunately, all slots for <strong>{{ $bundle->name }}</strong> have been fully booked. Please explore our other exciting packages!
                        </p>
                        <a href="{{ route('packages') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-ocean-4 hover:bg-ocean-5 text-white font-bold text-sm shadow-md shadow-ocean-4/20 transition">
                            <x-lucide-compass class="w-4 h-4" />
                            <span>Browse Other Packages</span>
                        </a>
                    </div>
                @else
                    <form method="POST" action="{{ route('client.booking.store') }}" id="checkout-form">
                        @csrf
                        <input type="hidden" name="bundle_id" value="{{ $bundle->id }}">
                        <input type="hidden" name="payment_action" x-model="paymentAction">
                        <input type="hidden" name="slots_count" x-model="slots">

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                            <div class="lg:col-span-7 xl:col-span-8 space-y-6">
                                <div class="bg-white rounded-2xl p-6 sm:p-7 shadow-sm border border-slate-200/80">
                                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                                        <div class="w-9 h-9 rounded-xl bg-ocean-0 text-ocean-4 flex items-center justify-center shrink-0">
                                            <x-lucide-user-check class="w-5 h-5" />
                                        </div>
                                        <div>
                                            <h3 class="text-base font-bold text-slate-900 leading-snug">Contact Information</h3>
                                            <p class="text-xs text-slate-400">Order details and e-tickets will be sent to this contact.</p>
                                        </div>
                                    </div>

                                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="sm:col-span-2">
                                            <x-input-label for="contact_name" :value="__('Full Name (as in ID / Passport)')" />
                                            <x-text-input id="contact_name" name="name" type="text" class="mt-1 block w-full text-sm"
                                                value="{{ old('name', Auth::user()->name) }}" required placeholder="Enter full name" />
                                            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                                        </div>

                                        <div>
                                            <x-input-label for="contact_email" :value="__('Email Address')" />
                                            <x-text-input id="contact_email" type="email" class="mt-1 block w-full text-sm bg-slate-50 text-slate-500 cursor-not-allowed"
                                                value="{{ Auth::user()->email }}" disabled />
                                            <p class="text-[11px] text-slate-400 mt-1">Logged in as account owner</p>
                                        </div>

                                        <div>
                                            <x-input-label for="contact_phone" :value="__('Mobile Phone Number')" />
                                            <x-text-input id="contact_phone" name="phone" type="tel" class="mt-1 block w-full text-sm"
                                                value="{{ old('phone') }}" placeholder="e.g. 08123456789" required />
                                            <x-input-error :messages="$errors->get('phone')" class="mt-1.5" />
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-white rounded-2xl p-6 sm:p-7 shadow-sm border border-slate-200/80">
                                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                                        <div class="w-9 h-9 rounded-xl bg-ocean-0 text-ocean-4 flex items-center justify-center shrink-0">
                                            <x-lucide-calendar class="w-5 h-5" />
                                        </div>
                                        <div>
                                            <h3 class="text-base font-bold text-slate-900 leading-snug">Trip Schedule & Travelers</h3>
                                            <p class="text-xs text-slate-400">Choose your departure date and select number of slots.</p>
                                        </div>
                                    </div>

                                    <div class="mt-5 space-y-5">
                                        <div>
                                            <x-input-label for="travel_date" :value="__('Preferred Departure Date')" />
                                            <div class="relative mt-1">
                                                <x-text-input id="travel_date" name="date" type="date" 
                                                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                                    value="{{ old('date', date('Y-m-d', strtotime('+1 day'))) }}" 
                                                    class="block w-full text-sm" required />
                                            </div>
                                            <x-input-error :messages="$errors->get('date')" class="mt-1.5" />
                                        </div>

                                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                            <div>
                                                <span class="text-sm font-bold text-slate-800 block">Number of Travelers / Slots</span>
                                                <span class="text-xs text-slate-500">
                                                    {{ $bundle->slot !== null ? $bundle->slot . ' slots remaining' : 'Unlimited slots available' }}
                                                </span>
                                            </div>

                                            <div class="flex items-center gap-3">
                                                <button type="button" 
                                                        x-on:click="decrementSlots()"
                                                        :disabled="slots <= 1"
                                                        class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center font-bold text-lg shadow-sm transition">
                                                    -
                                                </button>

                                                <span class="w-12 text-center text-lg font-black text-slate-900 font-mono" x-text="slots"></span>

                                                <button type="button" 
                                                        x-on:click="incrementSlots()"
                                                        :disabled="slots >= availableSlots"
                                                        class="w-10 h-10 rounded-xl bg-white border border-slate-200 text-slate-700 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed flex items-center justify-center font-bold text-lg shadow-sm transition">
                                                    +
                                                </button>
                                            </div>
                                        </div>

                                        @if($hasSpecialOffer)
                                            <div>
                                                <div x-show="isDiscountEligible" x-cloak
                                                     class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 flex items-center gap-3 transition">
                                                    <div class="w-8 h-8 rounded-lg bg-emerald-500 text-white flex items-center justify-center shrink-0">
                                                        <x-lucide-party-popper class="w-4 h-4" />
                                                    </div>
                                                    <div>
                                                        <span class="text-xs font-bold text-emerald-900 uppercase tracking-wide block">Special Offer Unlocked!</span>
                                                        <p class="text-xs text-emerald-700 mt-0.5">
                                                            Congratulations! You qualified for a <strong x-text="discountRate"></strong>% discount on your entire booking (saving Rp <strong x-text="formatRupiah(discountAmount)"></strong>).
                                                        </p>
                                                    </div>
                                                </div>

                                                <div x-show="!isDiscountEligible" x-cloak
                                                     class="p-4 rounded-xl bg-amber-50 border border-amber-200 flex items-center gap-3 transition">
                                                    <div class="w-8 h-8 rounded-lg bg-summer-1 text-white flex items-center justify-center shrink-0">
                                                        <x-lucide-badge-percent class="w-4 h-4" />
                                                    </div>
                                                    <div>
                                                        <span class="text-xs font-bold text-amber-950 uppercase tracking-wide block">Special Bulk Offer Available!</span>
                                                        <p class="text-xs text-amber-800 mt-0.5">
                                                            Book <strong x-text="discountMinSlots"></strong> or more slots to unlock an instant <strong x-text="discountRate"></strong>% discount! (Add <strong x-text="discountMinSlots - slots"></strong> more slot).
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        <div>
                                            <x-input-label for="special_notes" :value="__('Special Requests / Notes (Optional)')" />
                                            <x-textarea id="special_notes" name="notes" rows="2" class="mt-1 block w-full text-sm"
                                                placeholder="e.g. Vegetarian diet, wheelchair assistance, hotel pick-up notes...">{{ old('notes') }}</x-textarea>
                                            <p class="text-[11px] text-slate-400 mt-1">We will relay your requests directly to your tour guide.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="bg-white rounded-2xl p-6 sm:p-7 shadow-sm border border-slate-200/80">
                                    <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                                        <div class="w-9 h-9 rounded-xl bg-ocean-0 text-ocean-4 flex items-center justify-center shrink-0">
                                            <x-lucide-credit-card class="w-5 h-5" />
                                        </div>
                                        <div>
                                            <h3 class="text-base font-bold text-slate-900 leading-snug">Payment Method</h3>
                                            <p class="text-xs text-slate-400">Choose your preferred payment option.</p>
                                        </div>
                                    </div>

                                    <div class="mt-5 space-y-3">
                                        @php
                                            $methods = [
                                                ['id' => 'BCA Virtual Account', 'name' => 'BCA Virtual Account', 'desc' => 'Instant verification 24/7', 'icon' => 'banknote'],
                                                ['id' => 'Mandiri Virtual Account', 'name' => 'Mandiri Virtual Account', 'desc' => 'Automatic confirmation', 'icon' => 'banknote'],
                                                ['id' => 'BRI Virtual Account', 'name' => 'BRI Virtual Account', 'desc' => 'Direct transfer via BRIMO', 'icon' => 'banknote'],
                                                ['id' => 'BNI Virtual Account', 'name' => 'BNI Virtual Account', 'desc' => 'Fast payment via BNI Mobile', 'icon' => 'banknote'],
                                                ['id' => 'QRIS', 'name' => 'QRIS (Gopay, OVO, ShopeePay, Dana)', 'desc' => 'Instant scan and pay with any e-wallet', 'icon' => 'qr-code'],
                                                ['id' => 'Credit Card', 'name' => 'Credit / Debit Card (Visa, Mastercard)', 'desc' => '3D Secure protected transaction', 'icon' => 'credit-card'],
                                            ];
                                        @endphp

                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                            @foreach($methods as $method)
                                                <label class="relative flex items-center gap-3 p-3.5 rounded-xl border cursor-pointer transition select-none"
                                                       :class="paymentMethod === '{{ $method['id'] }}' ? 'border-ocean-4 bg-ocean-0/40 ring-2 ring-ocean-4/20' : 'border-slate-200 hover:border-slate-300 bg-white'">
                                                    <input type="radio" name="payment_method" value="{{ $method['id'] }}" 
                                                           x-model="paymentMethod" class="text-ocean-4 focus:ring-ocean-4 h-4 w-4">
                                                    <div class="flex-1">
                                                        <span class="text-xs sm:text-sm font-bold text-slate-900 block leading-tight">{{ $method['name'] }}</span>
                                                        <span class="text-[11px] text-slate-400 leading-tight block mt-0.5">{{ $method['desc'] }}</span>
                                                    </div>
                                                </label>
                                            @endforeach
                                        </div>
                                        <x-input-error :messages="$errors->get('payment_method')" class="mt-1.5" />
                                    </div>
                                </div>

                                <div class="p-6 rounded-2xl bg-white border border-slate-200 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
                                    <div>
                                        <span class="text-xs text-slate-400 block">Total Due</span>
                                        <p class="text-2xl font-black text-ocean-5">
                                            Rp <span x-text="formatRupiah(grandTotal)"></span>
                                        </p>
                                    </div>

                                    <div class="flex items-center gap-3 w-full sm:w-auto justify-end">
                                        <button type="submit" 
                                                x-on:click="paymentAction = 'pay_later'"
                                                class="w-full sm:w-auto px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs sm:text-sm font-bold transition">
                                            Save & Pay Later
                                        </button>

                                        <button type="submit" 
                                                x-on:click="paymentAction = 'pay_now'"
                                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-7 py-3 rounded-xl bg-summer-1 hover:bg-orange-600 text-white text-xs sm:text-sm font-bold tracking-wide shadow-lg shadow-orange-500/25 transition">
                                            <x-lucide-check-circle class="w-4 h-4" />
                                            <span>Pay Now & Confirm</span>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="lg:col-span-5 xl:col-span-4 sticky top-24 space-y-4">
                                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-200/80">
                                    <div class="relative h-44 w-full overflow-hidden bg-slate-100">
                                        <img src="{{ $coverImage }}" alt="{{ $bundle->name }}" class="w-full h-full object-cover">
                                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-black/20 to-transparent"></div>
                                        
                                        <div class="absolute top-3 left-3 right-3 flex items-center justify-between">
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold backdrop-blur-md bg-ocean-5/80 text-ocean-0 border border-ocean-3/30">
                                                {{ $availableSlots }} slots remaining
                                            </span>
                                            @if($hasSpecialOffer)
                                                <span class="px-2.5 py-1 rounded-full text-xs font-bold backdrop-blur-md bg-summer-1/90 text-white border border-orange-300/40 shadow-sm flex items-center gap-1">
                                                    <x-lucide-badge-percent class="w-3.5 h-3.5" />
                                                    <span>{{ $bundle->discount_rate }}% OFF Deal</span>
                                                </span>
                                            @endif
                                        </div>

                                        <div class="absolute bottom-3 left-3 right-3 text-white">
                                            <h4 class="text-lg font-bold leading-tight drop-shadow-sm">{{ $bundle->name }}</h4>
                                        </div>
                                    </div>

                                    <div class="p-5 border-b border-slate-100">
                                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider block mb-2">Destinations Included</span>
                                        <div class="flex flex-wrap gap-1.5">
                                            @forelse($bundle->destinations as $dest)
                                                <span class="inline-flex items-center gap-1 text-[11px] font-semibold px-2.5 py-1 rounded-lg bg-ocean-0 text-ocean-5 border border-ocean-1">
                                                    <x-lucide-map-pin class="w-3 h-3 text-ocean-3" />
                                                    <span>{{ $dest->name }}</span>
                                                </span>
                                            @empty
                                                <span class="text-xs text-slate-400 italic">No specific destinations listed</span>
                                            @endforelse
                                        </div>
                                    </div>

                                    <div class="p-5 space-y-3 text-xs sm:text-sm">
                                        <h5 class="text-xs font-bold text-slate-900 uppercase tracking-wider">Price Details</h5>

                                        <div class="flex items-center justify-between text-slate-600">
                                            <span>Price per person</span>
                                            <span class="font-semibold text-slate-900">
                                                Rp {{ number_format($bundle->price, 0, ',', '.') }}
                                            </span>
                                        </div>

                                        <div class="flex items-center justify-between text-slate-600">
                                            <span>Number of slots</span>
                                            <span class="font-semibold text-slate-900">
                                                <span x-text="slots"></span> person(s)
                                            </span>
                                        </div>

                                        <div class="flex items-center justify-between text-slate-600">
                                            <span>Subtotal</span>
                                            <span class="font-semibold text-slate-900">
                                                Rp <span x-text="formatRupiah(subtotal)"></span>
                                            </span>
                                        </div>

                                        <div x-show="isDiscountEligible" x-cloak class="flex items-center justify-between text-emerald-600 font-bold bg-emerald-50 px-2.5 py-1.5 rounded-lg border border-emerald-200">
                                            <span class="flex items-center gap-1">
                                                <x-lucide-tag class="w-3.5 h-3.5" />
                                                Special Offer (<span x-text="discountRate"></span>% OFF)
                                            </span>
                                            <span>
                                                - Rp <span x-text="formatRupiah(discountAmount)"></span>
                                            </span>
                                        </div>

                                        <div class="flex items-center justify-between text-slate-600">
                                            <span>Service & Booking Fee</span>
                                            <span class="text-emerald-600 font-bold">FREE</span>
                                        </div>

                                        <div class="pt-3 border-t border-slate-100 flex items-center justify-between">
                                            <div>
                                                <span class="text-xs text-slate-400 block font-normal">Grand Total</span>
                                                <span class="text-xl font-black text-ocean-5">
                                                    Rp <span x-text="formatRupiah(grandTotal)"></span>
                                                </span>
                                            </div>
                                            <span class="text-[11px] text-slate-400 italic">Includes all taxes</span>
                                        </div>
                                    </div>
                                </div>

                                @php
                                    $relatedPackages = $bundle->destinations->flatMap->tourBundles->where('id', '!=', $bundle->id)->unique('id');
                                @endphp

                                @if($relatedPackages->isNotEmpty())
                                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-slate-200/80 p-5 space-y-3">
                                        <div class="flex items-center gap-2 text-slate-800">
                                            <x-lucide-layers class="w-4 h-4 text-ocean-4 shrink-0" />
                                            <h5 class="text-xs font-bold uppercase tracking-wider">This Destination is Mentioned in This Packages</h5>
                                        </div>
                                        <p class="text-[11px] text-slate-500 leading-relaxed">
                                            Looking for a multi-destination journey? This destination is also featured in these curated travel packages:
                                        </p>
                                        <div class="space-y-2 pt-1">
                                            @foreach($relatedPackages as $relPkg)
                                                <div class="p-3 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-between gap-3 hover:bg-ocean-0/40 hover:border-ocean-2 transition">
                                                    <div class="min-w-0">
                                                        <p class="text-xs font-bold text-slate-900 truncate">{{ $relPkg->name }}</p>
                                                        <p class="text-[11px] text-ocean-5 font-semibold mt-0.5">
                                                            Rp {{ number_format($relPkg->price, 0, ',', '.') }}
                                                            <span class="text-slate-400 font-normal">/ person</span>
                                                        </p>
                                                    </div>
                                                    <a href="{{ route('payment', $relPkg->id) }}"
                                                       class="shrink-0 px-2.5 py-1 text-[11px] font-bold rounded-lg bg-white border border-slate-200 text-ocean-5 hover:bg-ocean-4 hover:text-white hover:border-ocean-4 transition shadow-xs">
                                                        View
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </main>

        <x-footer />
    </body>
</x-head>

</html>

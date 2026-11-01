<x-head>
    <div class="relative min-h-screen text-slate-800 flex flex-col justify-center items-center p-4 sm:p-6 lg:p-8">
        <div class="fixed inset-0 bg-black pointer-events-none overflow-hidden">
            <img class="w-full h-full object-cover object-center opacity-75" src="{{ asset('images/2.png') }}" alt="Hero Background">
            <div class="absolute inset-0 bg-gradient-to-b from-[#02152c]/75 via-[#03254c]/50 to-[#02152c]/85"></div>
        </div>

        <div class="relative z-10 w-full max-w-4xl my-auto">
            <div class="mb-4 flex items-center justify-between">
                <a href="/" class="inline-flex items-center gap-2 text-xs font-semibold text-white bg-white/10 hover:bg-white/20 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/20 transition shadow-sm">
                    <x-lucide-arrow-left class="w-4 h-4 text-summer-2" />
                    <span>{{ __('Back to Home') }}</span>
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-2xl border border-white/10 overflow-hidden flex flex-col md:flex-row min-h-[500px]">
                <div class="relative md:w-5/12 bg-ocean-5 text-white p-8 sm:p-10 flex flex-col justify-between overflow-hidden">
                    <div class="absolute inset-0">
                        <img class="w-full h-full object-cover object-center opacity-40" src="{{ asset('images/1.png') }}" alt="TravelYuk Auth">
                        <div class="absolute inset-0 bg-gradient-to-b from-[#02152c]/90 via-[#03254c]/85 to-[#02152c]/95"></div>
                    </div>

                    <div class="relative z-10 space-y-4">
                        <a href="/" class="inline-block transition hover:opacity-90">
                            <img src="{{ asset('images/WLogo_nocut.svg') }}" alt="TravelYuk" class="h-10 w-auto">
                        </a>

                        <div>
                            <span class="ephesis-regular text-4xl sm:text-5xl text-summer-2 block drop-shadow leading-tight">
                                Explore the World
                            </span>
                            <h2 class="text-xl sm:text-2xl font-black text-white mt-1">
                                With Us.
                            </h2>
                        </div>

                        <p class="text-white/80 text-xs sm:text-sm font-light leading-relaxed">
                            Nikmati kemudahan pemesanan paket wisata impian, akses tiket eksklusif, dan penawaran terbaik di seluruh Indonesia.
                        </p>
                    </div>

                    <div class="relative z-10 pt-8 text-[11px] text-white/50">
                        &copy; {{ date('Y') }} TravelYuk. All rights reserved.
                    </div>
                </div>

                <div class="bg-white md:w-7/12 p-8 sm:p-10 flex flex-col justify-center">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</x-head>

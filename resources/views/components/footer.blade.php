<footer {{ $attributes->merge(['class' => 'bg-white border-t border-slate-100']) }}>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col md:flex-row items-center justify-between gap-6 text-center md:text-left">
            <div class="flex flex-col items-center md:items-start space-y-1.5">
                <a href="/" class="inline-block transition hover:opacity-90">
                    <img src="{{ asset('images/BLogo_nocut.svg') }}" alt="TravelYuk" class="h-10 w-auto">
                </a>
                <p class="text-xs text-slate-400 font-normal">
                    Explore the world with us.
                </p>
            </div>

            <nav class="flex flex-wrap items-center justify-center gap-6 sm:gap-8 text-sm font-medium text-slate-600">
                <a href="/" class="hover:text-ocean-4 transition">Home</a>
                <a href="{{ route('packages') }}" class="hover:text-ocean-4 transition">Packages</a>
                <a href="/#destinations" class="hover:text-ocean-4 transition">Tours</a>
                <a href="#" class="hover:text-ocean-4 transition">Contact</a>
            </nav>
        </div>
    </div>

    <div class="bg-[#02152c] text-slate-400 py-4 border-t border-slate-900">
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs">
            <div class="flex items-center gap-4">
                <a href="#" aria-label="Instagram" class="text-slate-400 hover:text-white transition">
                    <x-lucide-instagram class="w-4 h-4" />
                </a>
                <a href="#" aria-label="Facebook" class="text-slate-400 hover:text-white transition">
                    <x-lucide-facebook class="w-4 h-4" />
                </a>
                <a href="#" aria-label="Twitter" class="text-slate-400 hover:text-white transition">
                    <x-lucide-twitter class="w-4 h-4" />
                </a>
                <a href="#" aria-label="YouTube" class="text-slate-400 hover:text-white transition">
                    <x-lucide-youtube class="w-4 h-4" />
                </a>
            </div>

            <p class="text-slate-400 font-light">
                &copy; {{ date('Y') }} TravelYuk. All rights reserved.
            </p>
        </div>
    </div>
</footer>
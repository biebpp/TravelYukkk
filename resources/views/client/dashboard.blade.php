<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row w-full justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="font-bold text-2xl text-slate-900 dark:text-white leading-tight whitespace-nowrap">
                    {{ __('Client Dashboard') }}
                </h2>
                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-0.5">
                    {{ __('Welcome to TravelYuk member portal.') }}
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 shadow-sm hover:bg-slate-50 dark:hover:bg-slate-700/60 transition">
                    <x-lucide-user-cog class="w-4 h-4 text-ocean-4" />
                    <span>{{ __('Edit Profile') }}</span>
                </a>
                <a href="{{ route('packages') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold bg-ocean-4 hover:bg-ocean-5 text-white shadow-md shadow-ocean-4/20 transition">
                    <x-lucide-compass class="w-4 h-4" />
                    <span>{{ __('Explore Tours') }}</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="space-y-6 max-w-5xl mx-auto py-2">
        <!-- Welcome Card -->
        <div class="bg-gradient-to-r from-ocean-4 to-ocean-5 rounded-2xl p-6 sm:p-8 text-white shadow-lg relative overflow-hidden">
            <div class="relative z-10 max-w-xl">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-white/20 text-white backdrop-blur-sm mb-3">
                    <x-lucide-sparkles class="w-3.5 h-3.5" />
                    {{ __('TravelYuk Member Club') }}
                </span>
                <h3 class="text-2xl sm:text-3xl font-extrabold tracking-tight">
                    {{ __('Welcome back, :name!', ['name' => Auth::user()->name]) }}
                </h3>
                <p class="text-sm sm:text-base text-ocean-0/90 mt-2 leading-relaxed">
                    {{ __('Ready for your next getaway? Discover our curated tour bundles, special group slot offers, and hassle-free booking experience.') }}
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('packages') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-white text-ocean-5 hover:bg-ocean-0 shadow-md transition">
                        <x-lucide-plane-takeoff class="w-4 h-4 text-ocean-4" />
                        <span>{{ __('Browse Packages') }}</span>
                    </a>
                    <a href="{{ route('client.booking') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-white/20 hover:bg-white/30 text-white backdrop-blur-sm transition">
                        <x-lucide-ticket class="w-4 h-4" />
                        <span>{{ __('My Bookings') }}</span>
                    </a>
                </div>
            </div>

            <!-- Background decorative shapes -->
            <div class="absolute -right-10 -bottom-10 w-64 h-64 rounded-full bg-white/10 pointer-events-none blur-2xl"></div>
            <div class="absolute right-12 top-6 opacity-20 pointer-events-none hidden sm:block">
                <x-lucide-palmtree class="w-36 h-36" />
            </div>
        </div>

        <!-- Quick Links Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <a href="{{ route('client.booking') }}" class="p-5 bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-md hover:border-ocean-3 dark:hover:border-ocean-4 transition-all group flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-ocean-0 dark:bg-slate-800 text-ocean-4 dark:text-ocean-3 flex items-center justify-center font-bold mb-3 group-hover:scale-110 transition-transform">
                        <x-lucide-calendar-check class="w-5 h-5" />
                    </div>
                    <h4 class="font-bold text-base text-slate-800 dark:text-white">{{ __('My Bookings') }}</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ __('Track your tour reservations, schedules, and payment receipts.') }}</p>
                </div>
                <span class="mt-4 text-xs font-bold text-ocean-4 inline-flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                    <span>{{ __('View Bookings') }}</span> &rarr;
                </span>
            </a>

            <a href="{{ route('packages') }}" class="p-5 bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-md hover:border-ocean-3 dark:hover:border-ocean-4 transition-all group flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-ocean-0 dark:bg-slate-800 text-ocean-4 dark:text-ocean-3 flex items-center justify-center font-bold mb-3 group-hover:scale-110 transition-transform">
                        <x-lucide-map-pin class="w-5 h-5" />
                    </div>
                    <h4 class="font-bold text-base text-slate-800 dark:text-white">{{ __('Explore Destinations') }}</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ __('Find popular Indonesian travel destinations and holiday bundles.') }}</p>
                </div>
                <span class="mt-4 text-xs font-bold text-ocean-4 inline-flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                    <span>{{ __('Browse Bundles') }}</span> &rarr;
                </span>
            </a>

            <a href="{{ route('profile.edit') }}" class="p-5 bg-white dark:bg-slate-900 rounded-2xl border border-slate-100 dark:border-slate-800 shadow-sm hover:shadow-md hover:border-ocean-3 dark:hover:border-ocean-4 transition-all group flex flex-col justify-between">
                <div>
                    <div class="w-10 h-10 rounded-xl bg-ocean-0 dark:bg-slate-800 text-ocean-4 dark:text-ocean-3 flex items-center justify-center font-bold mb-3 group-hover:scale-110 transition-transform">
                        <x-lucide-sliders class="w-5 h-5" />
                    </div>
                    <h4 class="font-bold text-base text-slate-800 dark:text-white">{{ __('Theme & Settings') }}</h4>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ __('Change between light and dark mode, and update profile data.') }}</p>
                </div>
                <span class="mt-4 text-xs font-bold text-ocean-4 inline-flex items-center gap-1 group-hover:translate-x-1 transition-transform">
                    <span>{{ __('Open Settings') }}</span> &rarr;
                </span>
            </a>
        </div>
    </div>
</x-app-layout>

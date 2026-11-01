<!-- Mobile Overlay -->
<div x-show="open" x-cloak @click="open = false" x-transition:enter="transition-opacity ease-linear duration-300"
    x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
    x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0" class="fixed inset-0 z-40 bg-black/50 lg:hidden"></div>

<aside :class="{'translate-x-0': open, '-translate-x-full': !open}"
    class="fixed inset-y-0 left-0 z-50 w-64 h-screen bg-ocean-0 dark:bg-slate-900 border-r border-gray-100 dark:border-slate-800 flex flex-col transition-transform duration-300 ease-in-out lg:translate-x-0 shrink-0">
    <!-- Top Profile Header -->
    <div class="py-6 px-4 bg-white dark:bg-slate-900 border-b border-gray-100 dark:border-slate-800 shrink-0 flex flex-col shadow-sm items-center justify-center text-center">
        <a href="{{ route('profile.edit') }}" class="group flex flex-col items-center">
            @if(Auth::user()->avatar_url)
                <img src="{{ Auth::user()->avatar_url }}" alt="{{ Auth::user()->name }}" class="w-14 h-14 rounded-full object-cover border-2 border-ocean-3 dark:border-ocean-4 shadow-sm group-hover:scale-105 transition-transform" />
            @else
                <div class="w-14 h-14 rounded-full bg-ocean-1 dark:bg-slate-800 text-ocean-4 dark:text-ocean-2 flex items-center justify-center font-bold text-xl border-2 border-ocean-3 shadow-sm group-hover:scale-105 transition-transform">
                    {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                </div>
            @endif
            <span class="font-bold text-lg text-gray-900 dark:text-white mt-2 group-hover:text-ocean-4 dark:group-hover:text-ocean-3 transition-colors">{{ Auth::user()->name }}</span>
            <span class="text-xs px-2.5 py-0.5 rounded-full font-semibold uppercase tracking-wider mt-1 {{ Auth::user()->role === 'superadmin' ? 'bg-purple-100 text-purple-700 dark:bg-purple-950/60 dark:text-purple-300' : (Auth::user()->role === 'admin' ? 'bg-sky-100 text-sky-700 dark:bg-sky-950/60 dark:text-sky-300' : 'bg-emerald-100 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300') }}">
                {{ Auth::user()->role }}
            </span>
        </a>
    </div>

    <!-- Nav Links -->
    <nav class="flex-1 min-h-0 overflow-y-auto px-4 py-4 space-y-1">
        @if (auth()->user()->role === 'admin' || auth()->user()->role === 'superadmin')
            @if (auth()->user()->role === 'superadmin')
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('admin.users.dashboard')"
                    class="rounded-lg">
                    {{ __('User Dashboard') }}
                </x-responsive-nav-link>
            @endif
            <x-responsive-nav-link :href="route('booking')" :active="request()->routeIs('admin.booking')"
                class="rounded-lg">
                {{ __('Booking') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.destinations')" :active="request()->routeIs('admin.destinations')"
                class="rounded-lg">
                {{ __('Destination') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.bundles')" :active="request()->routeIs('admin.bundles')"
                class="rounded-lg">
                {{ __('Tour Bundles') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('admin.transactions')" :active="request()->routeIs('admin.transactions')"
                class="rounded-lg">
                {{ __('Transaction Report') }}
            </x-responsive-nav-link>
        @else
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('client.dashboard')"
                class="rounded-lg">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('booking')" :active="request()->routeIs('client.booking')"
                class="rounded-lg">
                {{ __('Booking') }}
            </x-responsive-nav-link>
        @endif
    </nav>

    <!-- Theme & Profile Footer -->
    <div class="p-3 border-t border-gray-100 dark:border-slate-800 bg-white/70 dark:bg-slate-900/70 space-y-2">
        <!-- Quick Theme Switcher Pill -->
        <div x-data="{
            currentTheme: localStorage.getItem('travelyuk_theme') || '{{ auth()->user()->theme ?? 'light' }}',
            setTheme(t) {
                this.currentTheme = t;
                window.setAppTheme(t);
            }
        }"
        x-init="window.addEventListener('theme-changed', (e) => currentTheme = e.detail.theme)"
        class="flex items-center justify-between p-1 bg-slate-100 dark:bg-slate-800 rounded-xl text-xs font-semibold">
            <button type="button" @click="setTheme('light')"
                :class="currentTheme === 'light' ? 'bg-white dark:bg-slate-700 text-ocean-4 shadow-sm' : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'"
                class="flex-1 py-1.5 px-2 rounded-lg flex items-center justify-center gap-1 transition">
                <x-lucide-sun class="w-3.5 h-3.5" />
                <span>Light</span>
            </button>
            <button type="button" @click="setTheme('dark')"
                :class="currentTheme === 'dark' ? 'bg-white dark:bg-slate-700 text-ocean-3 shadow-sm' : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'"
                class="flex-1 py-1.5 px-2 rounded-lg flex items-center justify-center gap-1 transition">
                <x-lucide-moon class="w-3.5 h-3.5" />
                <span>Dark</span>
            </button>
            <button type="button" @click="setTheme('system')"
                :class="currentTheme === 'system' ? 'bg-white dark:bg-slate-700 text-ocean-4 shadow-sm' : 'text-slate-500 hover:text-slate-800 dark:hover:text-slate-200'"
                class="flex-1 py-1.5 px-2 rounded-lg flex items-center justify-center gap-1 transition" title="Match System">
                <x-lucide-laptop class="w-3.5 h-3.5" />
                <span>Auto</span>
            </button>
        </div>

        <div class="space-y-0.5">
            <x-responsive-nav-link :href="route('index')" class="rounded-lg !py-2">
                {{ __('Home') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.edit')" class="rounded-lg !py-2">
                {{ __('Settings & Profile') }}
            </x-responsive-nav-link>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link :href="route('logout')"
                    onclick="event.preventDefault(); this.closest('form').submit();" class="rounded-lg !py-2 text-rose-600 dark:text-rose-400 hover:!bg-rose-50 dark:hover:!bg-rose-950/40">
                    {{ __('Log Out') }}
                </x-responsive-nav-link>
            </form>
        </div>
    </div>
</aside>

<!-- Spacer on desktop -->
<div class="hidden lg:block w-64 shrink-0 h-screen"></div>

<section x-data="{
    activeTheme: localStorage.getItem('travelyuk_theme') || '{{ $user->theme ?? 'light' }}',
    savedNotice: false,
    chooseTheme(t) {
        this.activeTheme = t;
        window.setAppTheme(t);
        this.savedNotice = true;
        setTimeout(() => this.savedNotice = false, 2500);
    }
}">
    <header class="flex items-start justify-between">
        <div>
            <h2 class="text-xl font-bold text-slate-900 dark:text-white flex items-center gap-2">
                <x-lucide-palette class="w-5 h-5 text-ocean-4 dark:text-ocean-3" />
                {{ __('Theme & Appearance') }}
            </h2>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                {{ __('Customize how the dashboard looks on your device. Changes apply instantly.') }}
            </p>
        </div>

        <div x-show="savedNotice" x-cloak x-transition
            class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-100 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 rounded-full text-xs font-semibold">
            <x-lucide-check class="w-3.5 h-3.5" />
            <span>{{ __('Theme updated!') }}</span>
        </div>
    </header>

    <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <!-- Ocean Light -->
        <button type="button" @click="chooseTheme('light')"
            :class="activeTheme === 'light' ? 'border-ocean-4 ring-2 ring-ocean-4 bg-ocean-0/40 dark:bg-slate-800' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 bg-white dark:bg-slate-800/60'"
            class="relative text-left p-4 rounded-2xl border-2 transition-all duration-200 group flex flex-col justify-between">
            <div class="w-full">
                <!-- Theme Visual Mockup -->
                <div class="w-full h-20 rounded-xl bg-[#CAF0F8] p-2 flex flex-col justify-between overflow-hidden shadow-inner border border-ocean-2/50 mb-3">
                    <div class="flex items-center gap-1">
                        <div class="w-2.5 h-2.5 rounded-full bg-rose-400"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-amber-400"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-emerald-400"></div>
                    </div>
                    <div class="bg-white rounded-lg p-2 shadow-sm flex items-center justify-between">
                        <div class="w-12 h-2 rounded bg-ocean-3"></div>
                        <div class="w-6 h-2 rounded bg-ocean-4"></div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <span class="font-bold text-sm text-slate-900 dark:text-white flex items-center gap-1.5">
                        <x-lucide-sun class="w-4 h-4 text-summer-1" />
                        {{ __('Ocean Light') }}
                    </span>
                    <span x-show="activeTheme === 'light'" class="text-ocean-4">
                        <x-lucide-check-circle-2 class="w-5 h-5 fill-ocean-4 text-white" />
                    </span>
                </div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                    {{ __('Fresh and vibrant oceanic hues with crisp light cards.') }}
                </p>
            </div>
            <span class="mt-3 inline-block text-[11px] font-semibold text-ocean-4 uppercase tracking-wider">{{ __('Light Mode') }}</span>
        </button>

        <!-- Deep Ocean Dark -->
        <button type="button" @click="chooseTheme('dark')"
            :class="activeTheme === 'dark' ? 'border-ocean-3 ring-2 ring-ocean-3 bg-ocean-5/10 dark:bg-slate-800' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 bg-white dark:bg-slate-800/60'"
            class="relative text-left p-4 rounded-2xl border-2 transition-all duration-200 group flex flex-col justify-between">
            <div class="w-full">
                <!-- Theme Visual Mockup -->
                <div class="w-full h-20 rounded-xl bg-slate-950 p-2 flex flex-col justify-between overflow-hidden shadow-inner border border-slate-800 mb-3">
                    <div class="flex items-center gap-1">
                        <div class="w-2.5 h-2.5 rounded-full bg-slate-700"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-slate-700"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-slate-700"></div>
                    </div>
                    <div class="bg-slate-800 rounded-lg p-2 shadow-sm flex items-center justify-between border border-slate-700">
                        <div class="w-12 h-2 rounded bg-ocean-3"></div>
                        <div class="w-6 h-2 rounded bg-ocean-2"></div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <span class="font-bold text-sm text-slate-900 dark:text-white flex items-center gap-1.5">
                        <x-lucide-moon class="w-4 h-4 text-ocean-2" />
                        {{ __('Deep Ocean Dark') }}
                    </span>
                    <span x-show="activeTheme === 'dark'" class="text-ocean-3">
                        <x-lucide-check-circle-2 class="w-5 h-5 fill-ocean-3 text-slate-900" />
                    </span>
                </div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                    {{ __('High-contrast dark slate theme optimized for low-light.') }}
                </p>
            </div>
            <span class="mt-3 inline-block text-[11px] font-semibold text-ocean-3 uppercase tracking-wider">{{ __('Dark Mode') }}</span>
        </button>

        <!-- System Sync -->
        <button type="button" @click="chooseTheme('system')"
            :class="activeTheme === 'system' ? 'border-ocean-4 ring-2 ring-ocean-4 bg-ocean-0/40 dark:bg-slate-800' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600 bg-white dark:bg-slate-800/60'"
            class="relative text-left p-4 rounded-2xl border-2 transition-all duration-200 group flex flex-col justify-between">
            <div class="w-full">
                <!-- Theme Visual Mockup -->
                <div class="w-full h-20 rounded-xl bg-gradient-to-r from-[#CAF0F8] to-slate-950 p-2 flex flex-col justify-between overflow-hidden shadow-inner border border-slate-300 dark:border-slate-700 mb-3">
                    <div class="flex items-center gap-1">
                        <div class="w-2.5 h-2.5 rounded-full bg-rose-400"></div>
                        <div class="w-2.5 h-2.5 rounded-full bg-slate-600"></div>
                    </div>
                    <div class="bg-white/80 dark:bg-slate-800/80 backdrop-blur rounded-lg p-2 shadow-sm flex items-center justify-between border border-slate-200 dark:border-slate-700">
                        <div class="w-12 h-2 rounded bg-ocean-3"></div>
                        <div class="w-6 h-2 rounded bg-ocean-4"></div>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <span class="font-bold text-sm text-slate-900 dark:text-white flex items-center gap-1.5">
                        <x-lucide-laptop class="w-4 h-4 text-slate-600 dark:text-slate-300" />
                        {{ __('System Match') }}
                    </span>
                    <span x-show="activeTheme === 'system'" class="text-ocean-4">
                        <x-lucide-check-circle-2 class="w-5 h-5 fill-ocean-4 text-white" />
                    </span>
                </div>
                <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                    {{ __('Automatically follows your device operating system setting.') }}
                </p>
            </div>
            <span class="mt-3 inline-block text-[11px] font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">{{ __('Auto Sync') }}</span>
        </button>
    </div>
</section>


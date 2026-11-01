<x-head>

    <div x-data="{ open: false }" class="h-screen w-screen flex overflow-hidden bg-slate-100 dark:bg-slate-950 text-slate-800 dark:text-slate-100">

        <!-- Sidebar -->
        @include('layouts.navigation')

        <!-- Right Content Panel -->
        <div class="flex-1 flex flex-col min-w-0 h-full overflow-y-auto bg-slate-50 dark:bg-slate-950">

            <!-- Mobile Header Bar -->
            <div
                class="flex items-center justify-between h-16 px-4 bg-white dark:bg-slate-900 border-b border-gray-100 dark:border-slate-800 shrink-0 lg:hidden">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                    <x-application-logo class="block h-9 w-auto fill-current text-gray-800 dark:text-white" />
                    <span class="font-bold text-lg text-slate-800 dark:text-white">TravelYuk</span>
                </a>
                <button @click="open = !open"
                    class="p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-slate-800 focus:outline-none">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <!-- Page Heading (Mobile) -->
            @if (isset($header))
                <header class="block md:hidden bg-white dark:bg-slate-900 shadow shrink-0 border-b border-slate-100 dark:border-slate-800">
                    <div class="max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <main class="flex-1 p-4 sm:p-6 bg-ocean-2/15 dark:bg-slate-950">
                @if (isset($header))
                    <div class="bg-white dark:bg-slate-900 shadow-sm shrink-0 rounded-2xl border border-slate-200/80 dark:border-slate-800 overflow-hidden">
                        <div class="hidden md:block max-w-7xl mx-auto py-5 px-4 sm:px-6 lg:px-8 border-b border-slate-100 dark:border-slate-800 bg-white dark:bg-slate-900">
                            {{ $header }}
                        </div>
                        <div class="p-4 sm:p-6 bg-slate-50/50 dark:bg-slate-900/60">
                            {{ $slot }}
                        </div>
                    </div>
                @else
                    {{ $slot }}
                @endif
            </main>

        </div>
    </div>
</x-head>

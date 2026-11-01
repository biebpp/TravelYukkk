@props([
    'action' => '',
    'value' => request('search'),
    'placeholder' => 'Search...',
    'name' => 'search',
])

<form method="GET" action="{{ $action }}" {{ $attributes->merge(['class' => 'relative flex items-center flex-1 min-w-0 sm:w-72 sm:flex-initial']) }}>
    <div class="relative w-full">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
            <x-lucide-search class="w-4 h-4" />
        </div>
        <input 
            type="text" 
            name="{{ $name }}" 
            value="{{ $value }}" 
            placeholder="{{ $placeholder }}" 
            class="w-full pl-9 {{ $value ? 'pr-8' : 'pr-3' }} py-2 text-xs sm:text-sm bg-white dark:bg-slate-900 border border-slate-300 dark:border-slate-700 rounded-xl text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:outline-none focus:border-ocean-4 focus:ring-1 focus:ring-ocean-4 shadow-sm transition"
        />
        @if($value)
            <a href="{{ $action ?: url()->current() }}" 
               title="Clear search"
               class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-slate-400 hover:text-slate-600 dark:hover:text-slate-200 transition">
                <x-lucide-x class="w-4 h-4" />
            </a>
        @endif
    </div>
</form>

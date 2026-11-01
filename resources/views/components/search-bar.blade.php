@props([
    'action' => '',
    'value' => request('search'),
    'placeholder' => 'Search...',
    'name' => 'search',
])

<form method="GET" action="{{ $action }}" {{ $attributes->merge(['class' => 'relative flex items-center flex-1 min-w-0 sm:w-72 sm:flex-initial']) }}>
    <div class="relative w-full">
        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
            <x-lucide-search class="w-4 h-4" />
        </div>
        <input 
            type="text" 
            name="{{ $name }}" 
            value="{{ $value }}" 
            placeholder="{{ $placeholder }}" 
            class="w-full pl-9 {{ $value ? 'pr-8' : 'pr-3' }} py-1.5 text-sm bg-white border border-gray-300 rounded-lg text-gray-800 placeholder-gray-400 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 shadow-sm transition"
        />
        @if($value)
            <a href="{{ $action ?: url()->current() }}" 
               title="Clear search"
               class="absolute inset-y-0 right-0 pr-2.5 flex items-center text-gray-400 hover:text-gray-600 transition">
                <x-lucide-x class="w-4 h-4" />
            </a>
        @endif
    </div>
</form>

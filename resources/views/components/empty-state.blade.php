@props([
    'title' => 'No items found',
    'description' => 'Start your journey by creating or exploring new experiences.',
    'actionLabel' => null,
    'actionUrl' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center p-12 text-center bg-white dark:bg-slate-800 rounded-2xl border-2 border-dashed border-ocean-2/60 dark:border-slate-700 shadow-sm my-6']) }}>
    <div class="w-16 h-16 rounded-full bg-ocean-1/60 dark:bg-slate-700 text-ocean-4 dark:text-ocean-3 flex items-center justify-center mb-4">
        {{ $icon ?? '' }}
    </div>
    <h3 class="text-xl sm:text-2xl font-bold text-slate-800 dark:text-white mb-2">
        {{ $title }}
    </h3>
    <p class="text-sm text-slate-500 dark:text-slate-400 max-w-md mb-6 leading-relaxed">
        {{ $description }}
    </p>
    @if($actionLabel && $actionUrl)
        <a href="{{ $actionUrl }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-ocean-4 hover:bg-ocean-5 text-white font-semibold text-sm transition shadow-md shadow-ocean-4/20">
            <span>{{ $actionLabel }}</span>
            <x-lucide-arrow-right class="w-4 h-4" />
        </a>
    @endif
    {{ $slot ?? '' }}
</div>

@props([
    'variant' => 'ocean',
    'size' => 'md',
    'type' => 'submit',
])

@php
$baseClasses = 'inline-flex items-center justify-center gap-2 font-bold tracking-wide transition-all duration-200 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed disabled:pointer-events-none focus:outline-none focus:ring-2 focus:ring-offset-2 select-none';

$sizeClasses = [
    'sm' => 'px-3.5 py-1.5 text-xs rounded-lg',
    'md' => 'px-5 py-2.5 text-xs sm:text-sm rounded-xl',
    'lg' => 'px-7 py-3 text-sm sm:text-base rounded-xl',
][$size] ?? 'px-5 py-2.5 text-xs sm:text-sm rounded-xl';

$variantClasses = [
    'ocean' => 'bg-ocean-4 hover:bg-ocean-5 active:bg-ocean-5 text-white shadow-md shadow-ocean-4/25 focus:ring-ocean-4',
    'primary' => 'bg-ocean-4 hover:bg-ocean-5 active:bg-ocean-5 text-white shadow-md shadow-ocean-4/25 focus:ring-ocean-4',
    'summer' => 'bg-summer-1 hover:bg-orange-600 active:bg-orange-700 text-white shadow-md shadow-orange-500/25 focus:ring-orange-500',
    'warning' => 'bg-summer-1 hover:bg-orange-600 active:bg-orange-700 text-white shadow-md shadow-orange-500/25 focus:ring-orange-500',
    'edit' => 'bg-summer-1 hover:bg-orange-600 active:bg-orange-700 text-white shadow-md shadow-orange-500/25 focus:ring-orange-500',
    'secondary' => 'bg-slate-100 hover:bg-slate-200 active:bg-slate-300 text-slate-700 border border-slate-200 focus:ring-slate-300 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-200 dark:border-slate-700',
    'danger' => 'bg-rose-600 hover:bg-rose-700 active:bg-rose-800 text-white shadow-md shadow-rose-600/25 focus:ring-rose-500',
    'outline' => 'bg-transparent border border-slate-300 hover:bg-slate-50 text-slate-700 focus:ring-slate-400',
    'success' => 'bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 text-white shadow-md shadow-emerald-600/25 focus:ring-emerald-500',
][$variant] ?? 'bg-ocean-4 hover:bg-ocean-5 text-white';
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => "$baseClasses $sizeClasses $variantClasses"]) }}>
    {{ $slot }}
</button>

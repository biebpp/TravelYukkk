@props(['disabled' => false])

<textarea @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-800 dark:text-slate-100 placeholder-slate-400 dark:placeholder-slate-500 focus:border-ocean-4 focus:ring-ocean-4 rounded-xl shadow-sm text-sm transition']) }}>
{{ $slot }}
</textarea>

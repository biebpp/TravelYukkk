@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-slate-300 focus:border-ocean-4 focus:ring-ocean-4 rounded-xl shadow-sm text-sm text-slate-800 placeholder-slate-400 transition']) }}>

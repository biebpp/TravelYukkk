@props([
    'title' => 'Destination',
    'location' => 'Indonesia',
    'image' => 'https://images.unsplash.com/photo-1516690561799-46d8f74f9abf?auto=format&fit=crop&w=600&q=80',
    'description' => '',
    'rating' => '4.9',
    'link' => route('packages'),
])

<a href="{{ $link }}" {{ $attributes->merge(['class' => 'group bg-white rounded-xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1 flex flex-col border border-slate-100']) }}>
    <div class="relative h-56 w-full overflow-hidden bg-slate-100">
        <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
             src="{{ $image }}"
             alt="{{ $title }}"
             loading="lazy" />
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"></div>

        @if($rating)
            <div class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm text-slate-800 text-xs font-bold px-2.5 py-1 rounded-full flex items-center gap-1 shadow-sm">
                <x-lucide-star class="w-3.5 h-3.5 fill-amber-400 text-amber-400" />
                <span>{{ $rating }}</span>
            </div>
        @endif

        <div class="absolute bottom-3 left-3 text-white">
            <h3 class="text-lg font-bold leading-tight">{{ $title }}</h3>
            @if($location)
                <p class="text-xs text-white/85 flex items-center gap-1 mt-0.5">
                    <x-lucide-map-pin class="w-3 h-3 text-ocean-2" />
                    <span>{{ $location }}</span>
                </p>
            @endif
        </div>
    </div>

    @if($description || $slot->isNotEmpty())
        <div class="p-4 flex-1 flex flex-col justify-between">
            <p class="text-xs text-slate-500 leading-relaxed line-clamp-3">
                {{ $description ?: $slot }}
            </p>
        </div>
    @endif
</a>


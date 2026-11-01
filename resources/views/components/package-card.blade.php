@props([
    'title' => 'Tour Package',
    'price' => null,
    'slots' => null,
    'discountMinSlots' => null,
    'discountRate' => null,
    'description' => '',
    'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=600&q=80',
    'destinations' => [],
    'actionText' => 'View Detail',
])

<div {{ $attributes->merge(['class' => 'group relative bg-white rounded-2xl overflow-hidden shadow-md hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1.5 border border-slate-100 flex flex-col']) }}>
    <div class="relative h-56 w-full overflow-hidden bg-slate-100">
        <img class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105"
             src="{{ $image }}"
             alt="{{ $title }}"
             loading="lazy" />
        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-black/20 to-transparent"></div>

        <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
            <div class="flex items-center gap-1.5 flex-wrap">
                @if(!is_null($slots))
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold backdrop-blur-md {{ $slots > 0 ? 'bg-ocean-5/80 text-ocean-0 border border-ocean-3/30' : 'bg-rose-600/80 text-white' }}">
                        {{ $slots > 0 ? $slots . ' ' . __('Slots left') : __('Sold Out') }}
                    </span>
                @endif

                @if(!empty($discountMinSlots) && !empty($discountRate))
                    <span class="px-2.5 py-1 rounded-full text-xs font-bold backdrop-blur-md bg-summer-1/90 text-white border border-orange-300/40 shadow-sm flex items-center gap-1">
                        <x-lucide-badge-percent class="w-3.5 h-3.5" />
                        <span>{{ $discountRate }}% OFF</span>
                    </span>
                @endif
            </div>

            <span class="p-1.5 rounded-full bg-white/20 backdrop-blur-md text-white shrink-0">
                <x-lucide-ticket class="w-3.5 h-3.5" />
            </span>
        </div>

        <div class="absolute bottom-3 left-3 right-3 text-white">
            <h3 class="text-lg font-bold leading-tight drop-shadow-sm">{{ $title }}</h3>
            @if($price !== null)
                <p class="text-xs text-ocean-2 font-medium mt-0.5">
                    Rp {{ is_numeric($price) ? number_format($price, 0, ',', '.') : $price }}
                </p>
            @endif
        </div>
    </div>

    <div class="p-5 flex-1 flex flex-col justify-between">
        <div>
            @php
                $destList = collect($destinations)->values();
            @endphp
            @if($destList->isNotEmpty())
                <div class="flex flex-wrap gap-1 mb-3">
                    @foreach($destList->take(3) as $dest)
                        <span class="inline-flex items-center gap-1 text-[11px] font-medium px-2 py-0.5 rounded-md bg-ocean-0 text-ocean-4 border border-ocean-1">
                            <x-lucide-map-pin class="w-3 h-3" />
                            <span>{{ is_array($dest) ? ($dest['name'] ?? '') : (is_object($dest) ? $dest->name : $dest) }}</span>
                        </span>
                    @endforeach
                    @if($destList->count() > 3)
                        <span class="text-[11px] font-medium px-1.5 py-0.5 rounded-md bg-slate-100 text-slate-500">
                            +{{ $destList->count() - 3 }}
                        </span>
                    @endif
                </div>
            @endif

            @if($description)
                <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">
                    {{ $description }}
                </p>
            @endif
        </div>

        <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between">
            @if($price !== null)
                <div>
                    <span class="text-[10px] uppercase tracking-wider text-slate-400 font-medium">{{ __('Price') }}</span>
                    <p class="text-sm font-extrabold text-ocean-4">
                        Rp {{ is_numeric($price) ? number_format($price, 0, ',', '.') : $price }}
                    </p>
                </div>
            @endif

            <div class="ml-auto">
                {{ $action ?? '' }}
            </div>
        </div>
    </div>
</div>

@props(['listing'])

@php
    $colors = $listing->categoryColor;
    $isSold = $listing->status === 'sold';
    $coverPhoto = $listing->coverPhoto;
    $blok = optional($listing->user->primaryAddress)->blok
            ?? optional($listing->user->addresses->first())->blok;
@endphp

<a href="{{ route('listings.show', ['id' => $listing->id, 'slug' => $listing->slug]) }}"
   class="group block bg-white rounded-2xl overflow-hidden border border-gray-200 hover:border-[#3C3489] hover:shadow-md transition-all duration-200 relative">

    <!-- Image / Placeholder -->
    <div class="relative aspect-[4/3] bg-gray-100 overflow-hidden">
        @if($coverPhoto)
            <img src="{{ $coverPhoto->url }}"
                 alt="{{ $listing->title }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300 {{ $isSold ? 'opacity-60' : '' }}">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center"
                 style="background-color: {{ $colors['bg'] }}">
                @if($listing->category === 'preloved')
                    <svg class="w-12 h-12 opacity-40" style="color: {{ $colors['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7H4a1 1 0 00-1 1v10a1 1 0 001 1h16a1 1 0 001-1V8a1 1 0 00-1-1zM16 3H8L6 7h12l-2-4z"/>
                    </svg>
                @elseif($listing->category === 'jualan')
                    <svg class="w-12 h-12 opacity-40" style="color: {{ $colors['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                @else
                    <svg class="w-12 h-12 opacity-40" style="color: {{ $colors['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0H8m8 0a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2"/>
                    </svg>
                @endif
                <span class="mt-2 text-xs font-medium opacity-50" style="color: {{ $colors['text'] }}">Tanpa Foto</span>
            </div>
        @endif

        <!-- Category badge -->
        <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-xs font-semibold"
              style="background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}">
            {{ $colors['label'] }}
        </span>

        <!-- Sold overlay -->
        @if($isSold)
            <div class="absolute inset-0 flex items-center justify-center"
                 style="background-color: rgba(241,239,232,0.7)">
                <span class="px-4 py-1.5 rounded-full text-sm font-bold rotate-[-10deg]"
                      style="background-color: #F1EFE8; color: #444441; border: 2px solid #444441">
                    Terjual
                </span>
            </div>
        @endif
    </div>

    <!-- Card body -->
    <div class="p-3">
        <h3 class="font-semibold text-gray-900 text-sm leading-snug line-clamp-2 mb-1 group-hover:text-[#3C3489] transition-colors">
            {{ $listing->title }}
        </h3>

        <p class="text-base font-bold text-[#3C3489] mb-2">
            @if($listing->price)
                Rp {{ number_format($listing->price, 0, ',', '.') }}
            @elseif($listing->price_label)
                {{ $listing->price_label }}
            @else
                Harga Nego
            @endif
        </p>

        <div class="flex items-center gap-1 text-xs text-gray-500">
            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span class="truncate">{{ $listing->user->name ?? 'Anonim' }}</span>
            @if($blok)
                <span class="shrink-0">· Blok {{ $blok }}</span>
            @endif
        </div>
    </div>
</a>

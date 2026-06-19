<x-app-layout>
    <x-slot name="title">{{ $listing->title }}</x-slot>

    @php
        $colors = $listing->categoryColor;
        $isSold = $listing->status === 'sold';
        $photos = $listing->photos;
        $isOwner = auth()->check() && auth()->id() === $listing->user_id;
    @endphp

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-gray-500 mb-6">
            <a href="{{ route('home') }}" class="hover:text-[#3C3489]">Beranda</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <a href="{{ route($listing->category) }}" class="hover:text-[#3C3489] capitalize">{{ $listing->category }}</a>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-700 truncate max-w-[200px]">{{ $listing->title }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- Left: Gallery + Description --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Photo Gallery --}}
                @if($photos->count() > 0)
                    <div x-data="{ current: 0, total: {{ $photos->count() }} }" class="relative">
                        {{-- Main photo --}}
                        <div class="relative aspect-[4/3] bg-gray-100 rounded-2xl overflow-hidden">
                            @foreach($photos as $i => $photo)
                                <img src="{{ $photo->url }}" alt="{{ $listing->title }}"
                                     x-show="current === {{ $i }}"
                                     class="w-full h-full object-contain {{ $isSold ? 'opacity-60' : '' }}">
                            @endforeach

                            {{-- Sold overlay --}}
                            @if($isSold)
                                <div class="absolute inset-0 flex items-center justify-center" style="background-color: rgba(241,239,232,0.6)">
                                    <span class="px-8 py-3 rounded-full text-xl font-bold rotate-[-10deg]"
                                          style="background-color: #F1EFE8; color: #444441; border: 3px solid #444441">
                                        Sudah Terjual
                                    </span>
                                </div>
                            @endif

                            {{-- Navigation --}}
                            @if($photos->count() > 1)
                                <button @click="current = (current - 1 + total) % total"
                                        class="absolute left-3 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/90 rounded-full flex items-center justify-center shadow hover:bg-white transition">
                                    <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                </button>
                                <button @click="current = (current + 1) % total"
                                        class="absolute right-3 top-1/2 -translate-y-1/2 w-9 h-9 bg-white/90 rounded-full flex items-center justify-center shadow hover:bg-white transition">
                                    <svg class="w-5 h-5 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </button>
                                <div class="absolute bottom-3 right-3 bg-black/50 text-white text-xs px-2 py-1 rounded-full">
                                    <span x-text="current + 1"></span>/{{ $photos->count() }}
                                </div>
                            @endif
                        </div>

                        {{-- Thumbnails --}}
                        @if($photos->count() > 1)
                            <div class="flex gap-2 mt-3 overflow-x-auto pb-1">
                                @foreach($photos as $i => $photo)
                                    <button @click="current = {{ $i }}"
                                            :class="current === {{ $i }} ? 'ring-2 ring-[#3C3489] ring-offset-1' : 'opacity-60 hover:opacity-100'"
                                            class="shrink-0 w-16 h-16 rounded-xl overflow-hidden transition">
                                        <img src="{{ $photo->url }}" alt="" class="w-full h-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @else
                    <div class="aspect-[4/3] rounded-2xl flex items-center justify-center"
                         style="background-color: {{ $colors['bg'] }}">
                        <div class="text-center">
                            <svg class="w-16 h-16 mx-auto mb-2 opacity-40" style="color: {{ $colors['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <p class="text-sm font-medium opacity-50" style="color: {{ $colors['text'] }}">Tidak ada foto</p>
                        </div>
                        @if($isSold)
                            <div class="absolute inset-0 flex items-center justify-center">
                                <span class="px-8 py-3 rounded-full text-xl font-bold rotate-[-10deg]"
                                      style="background-color: #F1EFE8; color: #444441; border: 3px solid #444441">
                                    Sudah Terjual
                                </span>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Description --}}
                <div class="bg-white rounded-2xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 mb-3">Deskripsi</h2>
                    <div class="text-gray-600 text-sm leading-relaxed whitespace-pre-wrap">{{ $listing->description }}</div>
                </div>

                {{-- Subcategory --}}
                @if($listing->subcategory)
                    <div class="bg-white rounded-2xl border border-gray-200 p-6">
                        <h2 class="font-semibold text-gray-800 mb-3">Detail</h2>
                        <div class="text-sm text-gray-600">
                            <span class="font-medium text-gray-700">Subkategori:</span> {{ $listing->subcategory }}
                        </div>
                    </div>
                @endif
            </div>

            {{-- Right: Info card --}}
            <div class="space-y-4">

                {{-- Main info --}}
                <div class="bg-white rounded-2xl border border-gray-200 p-6 sticky top-20">

                    {{-- Category badge --}}
                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold mb-3"
                          style="background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}">
                        {{ $colors['label'] }}
                    </span>

                    <h1 class="text-xl font-bold text-gray-900 mb-2">{{ $listing->title }}</h1>

                    {{-- Price --}}
                    <div class="mb-4">
                        @if($listing->price)
                            <p class="text-2xl font-bold text-[#3C3489]">
                                Rp {{ number_format($listing->price, 0, ',', '.') }}
                            </p>
                        @elseif($listing->price_label)
                            <p class="text-xl font-bold text-[#3C3489]">{{ $listing->price_label }}</p>
                        @else
                            <p class="text-xl font-bold text-gray-500">Harga Nego</p>
                        @endif
                    </div>

                    {{-- Seller info --}}
                    <div class="border-t border-gray-100 pt-4 mb-5">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3">Informasi Penjual</p>
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 rounded-full bg-[#3C3489] text-white flex items-center justify-center font-bold text-sm shrink-0">
                                {{ strtoupper(substr($listing->user->name ?? 'A', 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm">{{ $listing->user->name ?? 'Anonim' }}</p>
                                @php
                                    $addr = $listing->user->primaryAddress ?? $listing->user->addresses->first();
                                @endphp
                                @if($addr)
                                    <p class="text-xs text-gray-500">Blok {{ $addr->blok }} No. {{ $addr->nomor_rumah }}</p>
                                @endif
                            </div>
                        </div>
                        <p class="text-xs text-gray-400">
                            Member sejak {{ optional($listing->user->created_at)->format('M Y') }}
                        </p>
                    </div>

                    {{-- WA button --}}
                    @if(!$isSold)
                        <a href="https://wa.me/{{ $waNumber }}?text={{ urlencode($waMessage) }}"
                           target="_blank" rel="noopener"
                           class="flex items-center justify-center gap-2 w-full py-3 bg-[#1B7F4F] text-white font-semibold rounded-xl hover:bg-[#16663f] transition mb-3">
                            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347z"/>
                                <path d="M12 0C5.373 0 0 5.373 0 12c0 2.126.554 4.121 1.524 5.855L0 24l6.294-1.506A11.95 11.95 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0zm0 22c-1.898 0-3.68-.51-5.21-1.4l-.374-.22-3.738.894.938-3.617-.243-.392A9.973 9.973 0 012 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10z"/>
                            </svg>
                            Hubungi via WhatsApp
                        </a>
                    @else
                        <div class="w-full py-3 text-center rounded-xl font-semibold text-sm"
                             style="background-color: #F1EFE8; color: #444441">
                            Barang Sudah Terjual
                        </div>
                    @endif

                    {{-- Share button --}}
                    <button onclick="navigator.clipboard.writeText(window.location.href).then(() => { this.textContent = 'Tautan Disalin!'; setTimeout(() => this.textContent = 'Salin Tautan', 2000) })"
                            class="w-full py-2.5 text-sm text-gray-600 border border-gray-200 rounded-xl hover:bg-gray-50 transition flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                        </svg>
                        Salin Tautan
                    </button>

                    {{-- Owner actions --}}
                    @if($isOwner)
                        <div class="mt-4 pt-4 border-t border-gray-100 space-y-2">
                            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2">Aksi Pemilik</p>
                            <a href="{{ route('listings.edit', $listing) }}"
                               class="block w-full py-2.5 text-sm text-center bg-blue-50 text-blue-700 font-medium rounded-xl hover:bg-blue-100 transition">
                                Edit Iklan
                            </a>
                            @if($listing->status !== 'sold')
                                <form method="POST" action="{{ route('listings.sold', $listing) }}"
                                      onsubmit="return confirm('Tandai iklan ini sebagai terjual?')">
                                    @csrf
                                    <button type="submit"
                                            class="w-full py-2.5 text-sm font-medium rounded-xl transition"
                                            style="background-color: #F1EFE8; color: #444441">
                                        Tandai Terjual
                                    </button>
                                </form>
                            @endif
                            <form method="POST" action="{{ route('listings.destroy', $listing) }}"
                                  onsubmit="return confirm('Hapus iklan ini? Tindakan tidak dapat dibatalkan.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="w-full py-2.5 text-sm font-medium rounded-xl bg-red-50 text-red-600 hover:bg-red-100 transition">
                                    Hapus Iklan
                                </button>
                            </form>
                        </div>
                    @endif

                    {{-- Meta info --}}
                    <div class="mt-4 pt-4 border-t border-gray-100 text-xs text-gray-400 space-y-1">
                        <p>Dipasang: {{ $listing->created_at->diffForHumans() }}</p>
                        @if($listing->approved_at)
                            <p>Disetujui: {{ $listing->approved_at->diffForHumans() }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

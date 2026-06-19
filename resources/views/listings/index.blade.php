<x-app-layout>
    <x-slot name="title">
        @if(isset($activeCategory))
            {{ ucfirst($activeCategory) }}
        @elseif(request('q'))
            Pencarian: {{ request('q') }}
        @else
            Beranda
        @endif
    </x-slot>

    {{-- Hero — GP2 dark teal with leaf accent --}}
    <section class="relative overflow-hidden" style="background: linear-gradient(135deg, #1D3D3A 0%, #24524D 60%, #1a3a37 100%);">
        {{-- Decorative leaf shapes --}}
        <div class="absolute inset-0 pointer-events-none overflow-hidden">
            <svg class="absolute -right-16 -top-16 w-80 h-80 opacity-10" viewBox="0 0 200 200" fill="none">
                <ellipse cx="80" cy="100" rx="70" ry="35" fill="#8DC63F" transform="rotate(-30 80 100)"/>
                <ellipse cx="120" cy="80" rx="60" ry="28" fill="#A4D65E" transform="rotate(20 120 80)"/>
                <ellipse cx="100" cy="140" rx="55" ry="25" fill="#8DC63F" transform="rotate(-10 100 140)"/>
            </svg>
            <svg class="absolute -left-10 bottom-0 w-64 h-64 opacity-10" viewBox="0 0 200 200" fill="none">
                <ellipse cx="100" cy="80" rx="65" ry="30" fill="#A4D65E" transform="rotate(40 100 80)"/>
                <ellipse cx="80" cy="120" rx="55" ry="25" fill="#8DC63F" transform="rotate(-20 80 120)"/>
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-14">
            <div class="flex flex-col md:flex-row items-center justify-between gap-8">
                <div>
                    {{-- Brand lockup --}}
                    <div class="flex items-center gap-3 mb-4">
                        <svg width="48" height="48" viewBox="0 0 34 34" fill="none">
                            <ellipse cx="10" cy="17" rx="4" ry="2" fill="#8DC63F" transform="rotate(-40 10 17)"/>
                            <ellipse cx="8.5" cy="13" rx="3.5" ry="1.8" fill="#8DC63F" transform="rotate(-55 8.5 13)"/>
                            <ellipse cx="10" cy="9.5" rx="3" ry="1.6" fill="#8DC63F" transform="rotate(-35 10 9.5)"/>
                            <ellipse cx="14" cy="16" rx="4" ry="2" fill="#A4D65E" transform="rotate(25 14 16)"/>
                            <ellipse cx="15" cy="12" rx="3.5" ry="1.8" fill="#A4D65E" transform="rotate(40 15 12)"/>
                            <ellipse cx="14.5" cy="8.5" rx="3" ry="1.6" fill="#A4D65E" transform="rotate(20 14.5 8.5)"/>
                            <ellipse cx="12" cy="7" rx="3" ry="1.5" fill="#8DC63F" transform="rotate(-10 12 7)"/>
                            <path d="M12 26 C12 26 10 18 10 13" stroke="#8DC63F" stroke-width="1.5" stroke-linecap="round"/>
                        </svg>
                        <div>
                            <h1 class="brand-serif text-white text-3xl md:text-4xl font-bold leading-none">Lapak Golden Park 2</h1>
                            <p class="text-[#8DC63F] text-sm tracking-wide">Forum Jual Beli · Golden Park 2</p>
                        </div>
                    </div>
                    <p class="text-white/70 mb-6 max-w-md">Temukan barang preloved, produk jualan, dan jasa dari sesama warga GP2. Hubungi langsung via WhatsApp.</p>
                    <div class="flex flex-wrap gap-3 text-sm">
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2.5 border border-white/10">
                            <span class="block text-2xl font-bold text-white">{{ $stats['active'] ?? 0 }}</span>
                            <span class="text-[#8DC63F] text-xs">Iklan Aktif</span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2.5 border border-white/10">
                            <span class="block text-2xl font-bold text-white">{{ $stats['sellers'] ?? 0 }}</span>
                            <span class="text-[#8DC63F] text-xs">Penjual</span>
                        </div>
                        <div class="bg-white/10 backdrop-blur-sm rounded-xl px-4 py-2.5 border border-white/10">
                            <span class="block text-2xl font-bold text-white">{{ $stats['sold'] ?? 0 }}</span>
                            <span class="text-[#8DC63F] text-xs">Terjual</span>
                        </div>
                    </div>
                </div>
                <div class="shrink-0 text-center md:text-right">
                    @auth
                        <a href="{{ route('listings.create') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 bg-[#8DC63F] text-[#1D3D3A] font-bold rounded-xl hover:bg-[#7CB833] transition text-lg shadow-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                            Pasang Iklan
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 bg-[#8DC63F] text-[#1D3D3A] font-bold rounded-xl hover:bg-[#7CB833] transition text-lg shadow-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                            </svg>
                            Pasang Iklan
                        </a>
                        <p class="text-white/50 text-xs mt-2">Daftar gratis sebagai warga GP2</p>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- Main content --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
         x-data="{
             activeTab: '{{ $activeCategory ?? 'semua' }}',
             setTab(tab) {
                 this.activeTab = tab;
             }
         }">

        {{-- Category tabs --}}
        <div class="flex flex-wrap items-center gap-2 mb-5">
            <a href="{{ route('home') }}"
               class="px-4 py-2 rounded-full text-sm font-semibold transition border
                      {{ !isset($activeCategory) && !request('q') ? 'bg-[#3C3489] text-white border-[#3C3489]' : 'bg-white text-gray-600 border-gray-200 hover:border-[#3C3489] hover:text-[#3C3489]' }}">
                Semua
            </a>
            <a href="{{ route('preloved') }}"
               class="px-4 py-2 rounded-full text-sm font-semibold transition border
                      {{ ($activeCategory ?? '') === 'preloved' ? 'border-transparent' : 'bg-white text-gray-600 border-gray-200 hover:border-[#3C3489] hover:text-[#3C3489]' }}"
               style="{{ ($activeCategory ?? '') === 'preloved' ? 'background-color:#EEEDFE; color:#3C3489' : '' }}">
                Preloved
            </a>
            <a href="{{ route('jualan') }}"
               class="px-4 py-2 rounded-full text-sm font-semibold transition border
                      {{ ($activeCategory ?? '') === 'jualan' ? 'border-transparent' : 'bg-white text-gray-600 border-gray-200 hover:border-[#085041] hover:text-[#085041]' }}"
               style="{{ ($activeCategory ?? '') === 'jualan' ? 'background-color:#E1F5EE; color:#085041' : '' }}">
                Jualan
            </a>
            <a href="{{ route('jasa') }}"
               class="px-4 py-2 rounded-full text-sm font-semibold transition border
                      {{ ($activeCategory ?? '') === 'jasa' ? 'border-transparent' : 'bg-white text-gray-600 border-gray-200 hover:border-[#633806] hover:text-[#633806]' }}"
               style="{{ ($activeCategory ?? '') === 'jasa' ? 'background-color:#FAEEDA; color:#633806' : '' }}">
                Jasa
            </a>

            {{-- Sort dropdown --}}
            <div class="ml-auto">
                <form method="GET" action="{{ request()->url() }}" id="sortForm">
                    @foreach(request()->except('sort') as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <select name="sort" onchange="document.getElementById('sortForm').submit()"
                            class="text-sm border border-gray-200 rounded-lg px-3 py-2 bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#3C3489]">
                        <option value="terbaru" {{ request('sort', 'terbaru') === 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="harga_asc" {{ request('sort') === 'harga_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="harga_desc" {{ request('sort') === 'harga_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                    </select>
                </form>
            </div>
        </div>

        {{-- Subcategory pills --}}
        @if(isset($subcategories) && $subcategories->count() > 0)
            <div class="flex flex-wrap gap-2 mb-5">
                <a href="{{ request()->fullUrlWithoutQuery(['subcategory']) }}"
                   class="px-3 py-1 rounded-full text-xs font-medium border transition
                          {{ !request('subcategory') ? 'bg-gray-800 text-white border-gray-800' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-100' }}">
                    Semua
                </a>
                @foreach($subcategories as $sub)
                    <a href="{{ request()->fullUrlWithQuery(['subcategory' => $sub->slug]) }}"
                       class="px-3 py-1 rounded-full text-xs font-medium border transition
                              {{ request('subcategory') === $sub->slug ? 'bg-gray-800 text-white border-gray-800' : 'bg-white text-gray-600 border-gray-200 hover:bg-gray-100' }}">
                        {{ $sub->name }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Search result info --}}
        @if(request('q'))
            <div class="mb-4 text-sm text-gray-600">
                Hasil pencarian untuk <strong>"{{ request('q') }}"</strong> — {{ $listings->total() }} iklan ditemukan
            </div>
        @endif

        {{-- Listings grid --}}
        @if($listings->count() > 0)
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 md:gap-4">
                @foreach($listings as $listing)
                    <x-listing-card :listing="$listing" />
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-8">
                {{ $listings->withQueryString()->links() }}
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-20 text-center">
                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-700 mb-1">Belum ada iklan</h3>
                <p class="text-gray-500 text-sm mb-6">
                    @if(request('q'))
                        Tidak ada iklan yang cocok dengan pencarian Anda.
                    @else
                        Jadilah yang pertama pasang iklan di sini!
                    @endif
                </p>
                @auth
                    <a href="{{ route('listings.create') }}"
                       class="px-5 py-2.5 bg-[#3C3489] text-white font-semibold rounded-xl hover:bg-[#2f2870] transition">
                        Pasang Iklan
                    </a>
                @else
                    <a href="{{ route('register') }}"
                       class="px-5 py-2.5 bg-[#3C3489] text-white font-semibold rounded-xl hover:bg-[#2f2870] transition">
                        Daftar &amp; Pasang Iklan
                    </a>
                @endauth
            </div>
        @endif
    </div>
</x-app-layout>

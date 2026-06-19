<x-admin-layout>
    <x-slot name="title">Detail Iklan</x-slot>

    @php
        $colors = $listing->categoryColor;
        $isSold = $listing->status === 'sold';
        $isPending = !$listing->is_approved && $listing->status !== 'rejected';
    @endphp

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('admin.listings.index') }}" class="hover:text-[#3C3489]">Semua Iklan</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-gray-700 truncate">{{ $listing->title }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: Main info --}}
        <div class="lg:col-span-2 space-y-6">

            {{-- Photos --}}
            @if($listing->photos->count() > 0)
                <div class="bg-white rounded-2xl border border-gray-200 p-5"
                     x-data="{ current: 0, total: {{ $listing->photos->count() }} }">
                    <h2 class="font-semibold text-gray-800 mb-3">Foto ({{ $listing->photos->count() }})</h2>
                    <div class="relative aspect-[4/3] bg-gray-100 rounded-xl overflow-hidden mb-3">
                        @foreach($listing->photos as $i => $photo)
                            <img src="{{ $photo->url }}" alt=""
                                 x-show="current === {{ $i }}"
                                 class="w-full h-full object-contain">
                        @endforeach
                        @if($listing->photos->count() > 1)
                            <button @click="current = (current - 1 + total) % total"
                                    class="absolute left-3 top-1/2 -translate-y-1/2 w-8 h-8 bg-white/90 rounded-full flex items-center justify-center shadow">
                                <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>
                            <button @click="current = (current + 1) % total"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 bg-white/90 rounded-full flex items-center justify-center shadow">
                                <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>
                        @endif
                    </div>
                    @if($listing->photos->count() > 1)
                        <div class="flex gap-2 overflow-x-auto">
                            @foreach($listing->photos as $i => $photo)
                                <button @click="current = {{ $i }}"
                                        :class="current === {{ $i }} ? 'ring-2 ring-[#3C3489] ring-offset-1' : 'opacity-50'"
                                        class="shrink-0 w-14 h-14 rounded-lg overflow-hidden">
                                    <img src="{{ $photo->url }}" alt="" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="bg-white rounded-2xl border border-gray-200 p-5">
                    <div class="aspect-[4/3] rounded-xl flex items-center justify-center"
                         style="background-color: {{ $colors['bg'] }}">
                        <p class="text-sm font-medium opacity-50" style="color: {{ $colors['text'] }}">Tidak ada foto</p>
                    </div>
                </div>
            @endif

            {{-- Description --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Deskripsi</h2>
                <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-wrap">{{ $listing->description }}</p>
            </div>
        </div>

        {{-- Right: Side panel --}}
        <div class="space-y-4">

            {{-- Listing info --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <div class="flex items-center gap-2 mb-3">
                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold"
                          style="background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}">
                        {{ $colors['label'] }}
                    </span>
                    @if($isPending)
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Menunggu</span>
                    @elseif($listing->status === 'active' && $listing->is_approved)
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                    @elseif($isSold)
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold" style="background-color:#F1EFE8;color:#444441">Terjual</span>
                    @elseif($listing->status === 'rejected')
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Ditolak</span>
                    @endif
                </div>

                <h1 class="text-lg font-bold text-gray-900 mb-2">{{ $listing->title }}</h1>

                @if($listing->price)
                    <p class="text-xl font-bold text-[#3C3489] mb-3">Rp {{ number_format($listing->price, 0, ',', '.') }}</p>
                @elseif($listing->price_label)
                    <p class="text-lg font-bold text-[#3C3489] mb-3">{{ $listing->price_label }}</p>
                @else
                    <p class="text-base text-gray-400 italic mb-3">Harga Nego</p>
                @endif

                @if($listing->subcategory)
                    <p class="text-sm text-gray-500 mb-3">Subkategori: <span class="font-medium text-gray-700">{{ $listing->subcategory }}</span></p>
                @endif

                <div class="border-t border-gray-100 pt-3 space-y-1.5 text-sm text-gray-500">
                    <p>ID: <span class="font-mono text-gray-700">#{{ $listing->id }}</span></p>
                    <p>Dipasang: <span class="text-gray-700">{{ $listing->created_at->format('d M Y H:i') }}</span></p>
                    @if($listing->approved_at)
                        <p>Disetujui: <span class="text-gray-700">{{ $listing->approved_at->format('d M Y H:i') }}</span></p>
                    @endif
                    @if($listing->sold_at)
                        <p>Terjual: <span class="text-gray-700">{{ $listing->sold_at->format('d M Y H:i') }}</span></p>
                    @endif
                    <p>WA: <span class="text-gray-700">{{ $listing->contact_wa }}</span></p>
                </div>
            </div>

            {{-- Seller info --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Penjual</h2>
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-[#3C3489] text-white flex items-center justify-center font-bold text-sm shrink-0">
                        {{ strtoupper(substr($listing->user->name ?? 'A', 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">{{ $listing->user->name }}</p>
                        <p class="text-xs text-gray-400">{{ $listing->user->email }}</p>
                    </div>
                </div>
                @php $addr = $listing->user->primaryAddress ?? $listing->user->addresses->first(); @endphp
                @if($addr)
                    <p class="text-sm text-gray-500 mb-2">Alamat: <span class="font-medium text-gray-700">{{ $addr->label }}</span></p>
                @endif
                <p class="text-sm text-gray-500">WA: <span class="font-medium text-gray-700">{{ $listing->user->whatsapp_number }}</span></p>
                <a href="{{ route('admin.users.show', $listing->user) }}"
                   class="block mt-3 text-center text-sm text-[#3C3489] font-medium hover:underline">
                    Lihat Profil Member
                </a>
            </div>

            {{-- Admin Actions --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h2 class="font-semibold text-gray-800 mb-3">Aksi Admin</h2>
                <div class="space-y-2">
                    @if($isPending)
                        <form method="POST" action="{{ route('admin.listings.approve', $listing) }}">
                            @csrf
                            <button type="submit"
                                    class="w-full py-2.5 text-sm font-semibold bg-green-100 text-green-700 rounded-xl hover:bg-green-200 transition">
                                Setujui Iklan
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.listings.reject', $listing) }}"
                              onsubmit="return confirm('Tolak iklan ini?')">
                            @csrf
                            <button type="submit"
                                    class="w-full py-2.5 text-sm font-semibold bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition">
                                Tolak Iklan
                            </button>
                        </form>
                    @endif

                    @if($listing->status !== 'sold' && $listing->is_approved)
                        <form method="POST" action="{{ route('admin.listings.sold', $listing) }}"
                              onsubmit="return confirm('Tandai iklan ini sebagai terjual?')">
                            @csrf
                            <button type="submit"
                                    class="w-full py-2.5 text-sm font-semibold rounded-xl transition"
                                    style="background-color: #F1EFE8; color: #444441">
                                Tandai Terjual
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('listings.show', ['id' => $listing->id, 'slug' => $listing->slug]) }}"
                       target="_blank"
                       class="block w-full py-2.5 text-sm font-medium text-center bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition">
                        Lihat di Marketplace
                    </a>

                    <form method="POST" action="{{ route('admin.listings.destroy', $listing) }}"
                          onsubmit="return confirm('Hapus permanen iklan ini? Tindakan tidak dapat dibatalkan.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="w-full py-2.5 text-sm font-semibold bg-red-50 text-red-600 rounded-xl hover:bg-red-100 transition">
                            Hapus Permanen
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>

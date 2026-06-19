<x-app-layout>
    <x-slot name="title">Dashboard</x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Dashboard Saya</h1>
                <p class="text-gray-500 text-sm mt-1">Halo, {{ auth()->user()->name }}! Kelola iklan Anda di sini.</p>
            </div>
            <a href="{{ route('listings.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#3C3489] text-white font-semibold rounded-xl hover:bg-[#2f2870] transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Pasang Iklan Baru
            </a>
        </div>

        {{-- Stats --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-8">
            @php
                $total = $listings->total();
                $aktif = $listings->getCollection()->where('status', 'active')->where('is_approved', true)->count();
                $menunggu = $listings->getCollection()->where('is_approved', false)->count();
                $terjual = $listings->getCollection()->where('status', 'sold')->count();
            @endphp
            <div class="bg-white rounded-2xl border border-gray-200 p-4">
                <p class="text-2xl font-bold text-gray-900">{{ $listings->total() }}</p>
                <p class="text-sm text-gray-500 mt-0.5">Total Iklan</p>
            </div>
            <div class="bg-[#E1F5EE] rounded-2xl border border-green-100 p-4">
                <p class="text-2xl font-bold text-[#085041]">{{ $listings->getCollection()->where('status', 'active')->where('is_approved', true)->count() }}</p>
                <p class="text-sm text-[#085041] mt-0.5">Aktif</p>
            </div>
            <div class="bg-amber-50 rounded-2xl border border-amber-100 p-4">
                <p class="text-2xl font-bold text-amber-700">{{ $listings->getCollection()->where('is_approved', false)->count() }}</p>
                <p class="text-sm text-amber-700 mt-0.5">Menunggu Review</p>
            </div>
            <div class="bg-[#F1EFE8] rounded-2xl border border-gray-200 p-4">
                <p class="text-2xl font-bold text-[#444441]">{{ $listings->getCollection()->where('status', 'sold')->count() }}</p>
                <p class="text-sm text-[#444441] mt-0.5">Terjual</p>
            </div>
        </div>

        {{-- Listings table --}}
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800">Iklan Saya</h2>
            </div>

            @if($listings->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3 text-left">Iklan</th>
                                <th class="px-6 py-3 text-left">Kategori</th>
                                <th class="px-6 py-3 text-left">Harga</th>
                                <th class="px-6 py-3 text-left">Status</th>
                                <th class="px-6 py-3 text-left">Tanggal</th>
                                <th class="px-6 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($listings as $listing)
                                @php $colors = $listing->categoryColor; @endphp
                                <tr class="hover:bg-gray-50 transition">
                                    {{-- Foto & Judul --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-3">
                                            @if($listing->coverPhoto)
                                                <img src="{{ $listing->coverPhoto->url }}" alt=""
                                                     class="w-12 h-12 rounded-xl object-cover shrink-0 border border-gray-100">
                                            @else
                                                <div class="w-12 h-12 rounded-xl shrink-0 flex items-center justify-center"
                                                     style="background-color: {{ $colors['bg'] }}">
                                                    <svg class="w-6 h-6 opacity-50" style="color: {{ $colors['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                    </svg>
                                                </div>
                                            @endif
                                            <div class="min-w-0">
                                                <a href="{{ route('listings.show', ['id' => $listing->id, 'slug' => $listing->slug]) }}"
                                                   class="font-medium text-gray-900 hover:text-[#3C3489] line-clamp-1 transition">
                                                    {{ $listing->title }}
                                                </a>
                                                @if($listing->subcategory)
                                                    <p class="text-xs text-gray-400 mt-0.5">{{ $listing->subcategory }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kategori --}}
                                    <td class="px-6 py-4">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold"
                                              style="background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}">
                                            {{ $colors['label'] }}
                                        </span>
                                    </td>

                                    {{-- Harga --}}
                                    <td class="px-6 py-4 text-gray-700">
                                        @if($listing->price)
                                            Rp {{ number_format($listing->price, 0, ',', '.') }}
                                        @elseif($listing->price_label)
                                            {{ $listing->price_label }}
                                        @else
                                            <span class="text-gray-400 italic">Nego</span>
                                        @endif
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-6 py-4">
                                        @if(!$listing->is_approved && $listing->status !== 'rejected')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Menunggu</span>
                                        @elseif($listing->status === 'active' && $listing->is_approved)
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                                        @elseif($listing->status === 'sold')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold" style="background-color: #F1EFE8; color: #444441">Terjual</span>
                                        @elseif($listing->status === 'rejected')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Ditolak</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">{{ $listing->status }}</span>
                                        @endif
                                    </td>

                                    {{-- Tanggal --}}
                                    <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                                        {{ $listing->created_at->format('d M Y') }}
                                    </td>

                                    {{-- Aksi --}}
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('listings.edit', $listing) }}"
                                               class="px-3 py-1.5 text-xs font-medium bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition">
                                                Edit
                                            </a>
                                            @if($listing->status !== 'sold')
                                                <form method="POST" action="{{ route('listings.sold', $listing) }}"
                                                      onsubmit="return confirm('Tandai sebagai terjual?')">
                                                    @csrf
                                                    <button type="submit"
                                                            class="px-3 py-1.5 text-xs font-medium rounded-lg transition"
                                                            style="background-color: #F1EFE8; color: #444441">
                                                        Terjual
                                                    </button>
                                                </form>
                                            @endif
                                            <form method="POST" action="{{ route('listings.destroy', $listing) }}"
                                                  onsubmit="return confirm('Hapus iklan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-3 py-1.5 text-xs font-medium bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $listings->links() }}
                </div>
            @else
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-gray-700 mb-1">Belum ada iklan</h3>
                    <p class="text-gray-500 text-sm mb-4">Mulai pasang iklan pertama Anda sekarang!</p>
                    <a href="{{ route('listings.create') }}"
                       class="px-5 py-2.5 bg-[#3C3489] text-white font-semibold rounded-xl hover:bg-[#2f2870] transition text-sm">
                        Pasang Iklan
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

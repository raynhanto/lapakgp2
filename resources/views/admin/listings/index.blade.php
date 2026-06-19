<x-admin-layout>
    <x-slot name="title">Semua Iklan</x-slot>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Semua Iklan</h1>
            <p class="text-sm text-gray-500 mt-0.5">Total {{ $listings->total() }} iklan</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('admin.listings.index') }}" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                <select name="status"
                        class="text-sm border border-gray-300 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#3C3489]">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="sold" {{ request('status') === 'sold' ? 'selected' : '' }}>Terjual</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Kategori</label>
                <select name="category"
                        class="text-sm border border-gray-300 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#3C3489]">
                    <option value="">Semua Kategori</option>
                    <option value="preloved" {{ request('category') === 'preloved' ? 'selected' : '' }}>Preloved</option>
                    <option value="jualan" {{ request('category') === 'jualan' ? 'selected' : '' }}>Jualan</option>
                    <option value="jasa" {{ request('category') === 'jasa' ? 'selected' : '' }}>Jasa</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Cari</label>
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Judul atau penjual..."
                       class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#3C3489]">
            </div>
            <button type="submit"
                    class="px-4 py-2 bg-[#3C3489] text-white text-sm font-medium rounded-lg hover:bg-[#2f2870] transition">
                Filter
            </button>
            @if(request()->hasAny(['status', 'category', 'q']))
                <a href="{{ route('admin.listings.index') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        @if($listings->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3 text-left">Iklan</th>
                            <th class="px-6 py-3 text-left">Kategori</th>
                            <th class="px-6 py-3 text-left">Penjual</th>
                            <th class="px-6 py-3 text-left">Status</th>
                            <th class="px-6 py-3 text-left">Tanggal</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($listings as $listing)
                            @php $colors = $listing->categoryColor; @endphp
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        @if($listing->coverPhoto)
                                            <img src="{{ $listing->coverPhoto->url }}" alt=""
                                                 class="w-10 h-10 rounded-xl object-cover border border-gray-100 shrink-0">
                                        @else
                                            <div class="w-10 h-10 rounded-xl shrink-0 flex items-center justify-center"
                                                 style="background-color: {{ $colors['bg'] }}">
                                                <svg class="w-5 h-5 opacity-40" style="color: {{ $colors['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.listings.show', $listing) }}"
                                               class="font-medium text-gray-900 hover:text-[#3C3489] line-clamp-1 transition">
                                                {{ $listing->title }}
                                            </a>
                                            @if($listing->price)
                                                <p class="text-xs text-gray-400">Rp {{ number_format($listing->price, 0, ',', '.') }}</p>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold"
                                          style="background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}">
                                        {{ $colors['label'] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('admin.users.show', $listing->user) }}"
                                       class="text-gray-700 hover:text-[#3C3489]">
                                        {{ $listing->user->name ?? '-' }}
                                    </a>
                                </td>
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
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">{{ $listing->status }}</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-500 whitespace-nowrap text-xs">
                                    {{ $listing->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-1.5">
                                        <a href="{{ route('admin.listings.show', $listing) }}"
                                           class="px-2.5 py-1.5 text-xs font-medium bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                                            Detail
                                        </a>
                                        @if(!$listing->is_approved && $listing->status !== 'rejected')
                                            <form method="POST" action="{{ route('admin.listings.approve', $listing) }}">
                                                @csrf
                                                <button class="px-2.5 py-1.5 text-xs font-medium bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition">
                                                    Setujui
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.listings.reject', $listing) }}"
                                                  onsubmit="return confirm('Tolak iklan ini?')">
                                                @csrf
                                                <button class="px-2.5 py-1.5 text-xs font-medium bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition">
                                                    Tolak
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.listings.destroy', $listing) }}"
                                              onsubmit="return confirm('Hapus iklan ini secara permanen?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="px-2.5 py-1.5 text-xs font-medium bg-red-50 text-red-500 rounded-lg hover:bg-red-100 transition">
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
                {{ $listings->withQueryString()->links() }}
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                </div>
                <p class="text-gray-500 text-sm">Tidak ada iklan yang cocok dengan filter.</p>
            </div>
        @endif
    </div>
</x-admin-layout>

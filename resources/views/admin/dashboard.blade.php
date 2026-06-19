<x-admin-layout>
    <x-slot name="title">Dashboard Admin</x-slot>

    {{-- Stats cards --}}
    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
        <div class="bg-white rounded-2xl border border-gray-200 p-5">
            <p class="text-3xl font-bold text-gray-900">{{ $stats['total'] }}</p>
            <p class="text-sm text-gray-500 mt-1">Total Iklan</p>
        </div>
        <div class="bg-amber-50 rounded-2xl border border-amber-100 p-5">
            <p class="text-3xl font-bold text-amber-700">{{ $stats['pending'] }}</p>
            <p class="text-sm text-amber-600 mt-1">Menunggu Review</p>
        </div>
        <div class="bg-[#E1F5EE] rounded-2xl border border-green-100 p-5">
            <p class="text-3xl font-bold text-[#085041]">{{ $stats['active'] }}</p>
            <p class="text-sm text-[#085041] mt-1">Aktif</p>
        </div>
        <div class="bg-[#F1EFE8] rounded-2xl border border-gray-200 p-5">
            <p class="text-3xl font-bold text-[#444441]">{{ $stats['sold'] }}</p>
            <p class="text-sm text-[#444441] mt-1">Terjual</p>
        </div>
        <div class="bg-[#EEEDFE] rounded-2xl border border-purple-100 p-5">
            <p class="text-3xl font-bold text-[#3C3489]">{{ $stats['members'] }}</p>
            <p class="text-sm text-[#3C3489] mt-1">Member</p>
        </div>
    </div>

    {{-- Pending listings --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        <div class="flex items-center justify-between px-6 py-4 border-b border-gray-100">
            <div>
                <h2 class="font-semibold text-gray-800">Iklan Menunggu Persetujuan</h2>
                <p class="text-xs text-gray-500 mt-0.5">Tinjau dan setujui iklan dari member</p>
            </div>
            <a href="{{ route('admin.listings.pending') }}"
               class="text-sm text-[#3C3489] font-medium hover:underline">Lihat Semua</a>
        </div>

        @if($pendingListings->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3 text-left">Iklan</th>
                            <th class="px-6 py-3 text-left">Kategori</th>
                            <th class="px-6 py-3 text-left">Penjual</th>
                            <th class="px-6 py-3 text-left">Tanggal</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($pendingListings as $listing)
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
                                                <svg class="w-5 h-5 opacity-50" style="color: {{ $colors['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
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
                                       class="text-gray-700 hover:text-[#3C3489]">{{ $listing->user->name }}</a>
                                </td>
                                <td class="px-6 py-4 text-gray-500 whitespace-nowrap">{{ $listing->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.listings.show', $listing) }}"
                                           class="px-3 py-1.5 text-xs font-medium bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                                            Detail
                                        </a>
                                        <form method="POST" action="{{ route('admin.listings.approve', $listing) }}">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1.5 text-xs font-medium bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition">
                                                Setujui
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.listings.reject', $listing) }}"
                                              onsubmit="return confirm('Tolak iklan ini?')">
                                            @csrf
                                            <button type="submit"
                                                    class="px-3 py-1.5 text-xs font-medium bg-red-100 text-red-600 rounded-lg hover:bg-red-200 transition">
                                                Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-16 text-center">
                <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mb-3">
                    <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h3 class="text-base font-semibold text-gray-700 mb-1">Tidak ada iklan yang menunggu</h3>
                <p class="text-sm text-gray-400">Semua iklan sudah ditinjau.</p>
            </div>
        @endif
    </div>

    {{-- Recent activity --}}
    @if(isset($recentListings) && $recentListings->count() > 0)
        <div class="mt-6 bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h2 class="font-semibold text-gray-800">Iklan Terbaru</h2>
            </div>
            <div class="divide-y divide-gray-100">
                @foreach($recentListings as $listing)
                    @php $colors = $listing->categoryColor; @endphp
                    <div class="flex items-center gap-4 px-6 py-3">
                        <span class="px-2 py-0.5 rounded-full text-xs font-semibold"
                              style="background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}">
                            {{ $colors['label'] }}
                        </span>
                        <a href="{{ route('admin.listings.show', $listing) }}"
                           class="flex-1 text-sm text-gray-800 font-medium hover:text-[#3C3489] truncate">
                            {{ $listing->title }}
                        </a>
                        <span class="text-xs text-gray-400 shrink-0">{{ $listing->created_at->diffForHumans() }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</x-admin-layout>

<x-admin-layout>
    <x-slot name="title">Iklan Menunggu Persetujuan</x-slot>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Iklan Menunggu Persetujuan</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $listings->total() }} iklan perlu ditinjau</p>
        </div>
    </div>

    @if($listings->count() > 0)
        <div class="space-y-4">
            @foreach($listings as $listing)
                @php $colors = $listing->categoryColor; @endphp
                <div class="bg-white rounded-2xl border border-amber-200 p-5 flex flex-col sm:flex-row gap-4">
                    {{-- Foto --}}
                    <div class="shrink-0">
                        @if($listing->coverPhoto)
                            <img src="{{ $listing->coverPhoto->url }}" alt=""
                                 class="w-24 h-24 rounded-xl object-cover border border-gray-100">
                        @else
                            <div class="w-24 h-24 rounded-xl flex items-center justify-center"
                                 style="background-color: {{ $colors['bg'] }}">
                                <svg class="w-10 h-10 opacity-40" style="color: {{ $colors['text'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <div class="flex items-start gap-2 mb-1">
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold shrink-0"
                                  style="background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}">
                                {{ $colors['label'] }}
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700 shrink-0">
                                Menunggu
                            </span>
                        </div>
                        <h3 class="font-semibold text-gray-900 mb-1">{{ $listing->title }}</h3>
                        <p class="text-sm text-gray-500 line-clamp-2 mb-2">{{ $listing->description }}</p>
                        <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-gray-400">
                            <span>Penjual: <span class="font-medium text-gray-600">{{ $listing->user->name }}</span></span>
                            @if($listing->price)
                                <span>Harga: <span class="font-medium text-gray-600">Rp {{ number_format($listing->price, 0, ',', '.') }}</span></span>
                            @endif
                            <span>Dikirim: <span class="font-medium text-gray-600">{{ $listing->created_at->diffForHumans() }}</span></span>
                            <span>Foto: <span class="font-medium text-gray-600">{{ $listing->photos->count() }}</span></span>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-row sm:flex-col items-center gap-2 shrink-0">
                        <a href="{{ route('admin.listings.show', $listing) }}"
                           class="px-4 py-2 text-sm font-medium bg-gray-100 text-gray-700 rounded-xl hover:bg-gray-200 transition w-full text-center">
                            Detail
                        </a>
                        <form method="POST" action="{{ route('admin.listings.approve', $listing) }}" class="w-full">
                            @csrf
                            <button type="submit"
                                    class="w-full px-4 py-2 text-sm font-medium bg-green-100 text-green-700 rounded-xl hover:bg-green-200 transition">
                                Setujui
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.listings.reject', $listing) }}"
                              onsubmit="return confirm('Tolak dan hapus iklan ini?')" class="w-full">
                            @csrf
                            <button type="submit"
                                    class="w-full px-4 py-2 text-sm font-medium bg-red-100 text-red-600 rounded-xl hover:bg-red-200 transition">
                                Tolak
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $listings->links() }}
        </div>
    @else
        <div class="bg-white rounded-2xl border border-gray-200 flex flex-col items-center justify-center py-20 text-center">
            <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mb-4">
                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-gray-700 mb-1">Tidak ada iklan yang menunggu</h3>
            <p class="text-sm text-gray-400">Semua iklan sudah ditinjau. Keren!</p>
        </div>
    @endif
</x-admin-layout>

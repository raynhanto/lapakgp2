<x-admin-layout>
    <x-slot name="title">Detail Member</x-slot>

    {{-- Breadcrumb --}}
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-6">
        <a href="{{ route('admin.users.index') }}" class="hover:text-[#3C3489]">Member</a>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
        </svg>
        <span class="text-gray-700">{{ $user->name }}</span>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: User profile --}}
        <div class="space-y-4">
            {{-- Profile card --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <div class="flex flex-col items-center text-center mb-5">
                    <div class="w-16 h-16 rounded-full bg-[#3C3489] text-white flex items-center justify-center font-bold text-2xl mb-3">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h2 class="text-lg font-bold text-gray-900">{{ $user->name }}</h2>
                    <p class="text-sm text-gray-500">{{ $user->email }}</p>
                    <div class="mt-2">
                        @if($user->role === 'admin')
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">Admin</span>
                        @elseif($user->is_active)
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">Nonaktif</span>
                        @endif
                    </div>
                </div>

                <div class="space-y-3 text-sm border-t border-gray-100 pt-4">
                    <div class="flex justify-between">
                        <span class="text-gray-500">WhatsApp</span>
                        <span class="font-medium text-gray-700">{{ $user->whatsapp_number ?? '-' }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Bergabung</span>
                        <span class="font-medium text-gray-700">{{ $user->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Total Iklan</span>
                        <span class="font-medium text-gray-700">{{ $user->listings->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Iklan Aktif</span>
                        <span class="font-medium text-green-700">{{ $user->listings->where('status', 'active')->where('is_approved', true)->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Terjual</span>
                        <span class="font-medium text-gray-700">{{ $user->listings->where('status', 'sold')->count() }}</span>
                    </div>
                </div>
            </div>

            {{-- Addresses --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-5">
                <h3 class="font-semibold text-gray-800 mb-3">Alamat</h3>
                @if($user->addresses->count() > 0)
                    <div class="space-y-2">
                        @foreach($user->addresses as $addr)
                            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                                <span class="text-sm text-gray-700">{{ $addr->label }}</span>
                                @if($addr->is_primary)
                                    <span class="text-xs text-[#3C3489] font-medium">Utama</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-400">Tidak ada alamat tersimpan.</p>
                @endif
            </div>

            {{-- Admin actions --}}
            @if($user->role !== 'admin')
                <div class="bg-white rounded-2xl border border-gray-200 p-5">
                    <h3 class="font-semibold text-gray-800 mb-3">Aksi Admin</h3>
                    <div class="space-y-2">
                        @if($user->is_active)
                            <form method="POST" action="{{ route('admin.users.deactivate', $user) }}"
                                  onsubmit="return confirm('Nonaktifkan akun ini? Member tidak bisa login.')">
                                @csrf
                                <button class="w-full py-2.5 text-sm font-medium bg-amber-100 text-amber-700 rounded-xl hover:bg-amber-200 transition">
                                    Nonaktifkan Akun
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('admin.users.activate', $user) }}">
                                @csrf
                                <button class="w-full py-2.5 text-sm font-medium bg-green-100 text-green-700 rounded-xl hover:bg-green-200 transition">
                                    Aktifkan Akun
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @endif
        </div>

        {{-- Right: Listings --}}
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="font-semibold text-gray-800">Iklan dari {{ $user->name }}</h2>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $user->listings->count() }} iklan total</p>
                </div>

                @if($user->listings->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                                <tr>
                                    <th class="px-6 py-3 text-left">Iklan</th>
                                    <th class="px-6 py-3 text-left">Kategori</th>
                                    <th class="px-6 py-3 text-left">Status</th>
                                    <th class="px-6 py-3 text-left">Tanggal</th>
                                    <th class="px-6 py-3 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($user->listings()->with('coverPhoto')->latest()->get() as $listing)
                                    @php $colors = $listing->categoryColor; @endphp
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                @if($listing->coverPhoto)
                                                    <img src="{{ $listing->coverPhoto->url }}" alt=""
                                                         class="w-9 h-9 rounded-lg object-cover border border-gray-100 shrink-0">
                                                @else
                                                    <div class="w-9 h-9 rounded-lg shrink-0"
                                                         style="background-color: {{ $colors['bg'] }}"></div>
                                                @endif
                                                <a href="{{ route('admin.listings.show', $listing) }}"
                                                   class="font-medium text-gray-800 hover:text-[#3C3489] line-clamp-1 transition">
                                                    {{ $listing->title }}
                                                </a>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold"
                                                  style="background-color: {{ $colors['bg'] }}; color: {{ $colors['text'] }}">
                                                {{ $colors['label'] }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if(!$listing->is_approved && $listing->status !== 'rejected')
                                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Menunggu</span>
                                            @elseif($listing->status === 'active' && $listing->is_approved)
                                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                                            @elseif($listing->status === 'sold')
                                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold" style="background-color:#F1EFE8;color:#444441">Terjual</span>
                                            @else
                                                <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-700">{{ $listing->status }}</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-gray-400 text-xs whitespace-nowrap">
                                            {{ $listing->created_at->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex items-center justify-end gap-2">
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
                                                @endif
                                                <form method="POST" action="{{ route('admin.listings.destroy', $listing) }}"
                                                      onsubmit="return confirm('Hapus iklan ini?')">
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
                @else
                    <div class="flex flex-col items-center justify-center py-16 text-center">
                        <p class="text-gray-400 text-sm">Member ini belum pernah pasang iklan.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-admin-layout>

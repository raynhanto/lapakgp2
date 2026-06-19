<x-admin-layout>
    <x-slot name="title">Member</x-slot>

    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900">Member</h1>
            <p class="text-sm text-gray-500 mt-0.5">{{ $users->total() }} pengguna terdaftar</p>
        </div>
    </div>

    {{-- Search --}}
    <div class="bg-white rounded-2xl border border-gray-200 p-4 mb-6">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-wrap gap-3 items-end">
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Cari Member</label>
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Nama atau email..."
                       class="text-sm border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#3C3489] w-64">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                <select name="status"
                        class="text-sm border border-gray-300 rounded-lg px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-[#3C3489]">
                    <option value="">Semua</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <button type="submit"
                    class="px-4 py-2 bg-[#3C3489] text-white text-sm font-medium rounded-lg hover:bg-[#2f2870] transition">
                Cari
            </button>
            @if(request()->hasAny(['q', 'status']))
                <a href="{{ route('admin.users.index') }}"
                   class="px-4 py-2 bg-gray-100 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-200 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
        @if($users->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3 text-left">Member</th>
                            <th class="px-6 py-3 text-left">WhatsApp</th>
                            <th class="px-6 py-3 text-left">Alamat</th>
                            <th class="px-6 py-3 text-center">Iklan</th>
                            <th class="px-6 py-3 text-left">Tgl Daftar</th>
                            <th class="px-6 py-3 text-left">Status</th>
                            <th class="px-6 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($users as $user)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full bg-[#EEEDFE] text-[#3C3489] flex items-center justify-center font-bold text-sm shrink-0">
                                            {{ strtoupper(substr($user->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <a href="{{ route('admin.users.show', $user) }}"
                                               class="font-medium text-gray-900 hover:text-[#3C3489]">
                                                {{ $user->name }}
                                            </a>
                                            <p class="text-xs text-gray-400">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-gray-600">{{ $user->whatsapp_number ?? '-' }}</td>
                                <td class="px-6 py-4 text-gray-600">
                                    @php $addr = $user->primaryAddress ?? $user->addresses->first(); @endphp
                                    {{ $addr ? $addr->label : '-' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="font-semibold text-gray-700">{{ $user->listings_count ?? $user->listings()->count() }}</span>
                                </td>
                                <td class="px-6 py-4 text-gray-500 whitespace-nowrap text-xs">
                                    {{ $user->created_at->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if($user->role === 'admin')
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">Admin</span>
                                    @elseif($user->is_active)
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">Aktif</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.show', $user) }}"
                                           class="px-3 py-1.5 text-xs font-medium bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition">
                                            Detail
                                        </a>
                                        @if($user->role !== 'admin')
                                            @if($user->is_active)
                                                <form method="POST" action="{{ route('admin.users.deactivate', $user) }}"
                                                      onsubmit="return confirm('Nonaktifkan akun {{ addslashes($user->name) }}?')">
                                                    @csrf
                                                    <button class="px-3 py-1.5 text-xs font-medium bg-amber-100 text-amber-700 rounded-lg hover:bg-amber-200 transition">
                                                        Nonaktifkan
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.users.activate', $user) }}">
                                                    @csrf
                                                    <button class="px-3 py-1.5 text-xs font-medium bg-green-100 text-green-700 rounded-lg hover:bg-green-200 transition">
                                                        Aktifkan
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-100">
                {{ $users->withQueryString()->links() }}
            </div>
        @else
            <div class="flex flex-col items-center justify-center py-16">
                <p class="text-gray-500 text-sm">Tidak ada member yang ditemukan.</p>
            </div>
        @endif
    </div>
</x-admin-layout>

<x-app-layout>
    <x-slot name="title">Profil Saya</x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Profil Saya</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola informasi akun Anda</p>
        </div>

        {{-- Info personal --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6">
            <h2 class="font-semibold text-gray-800 mb-5">Informasi Personal</h2>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Asli</label>
                        <input id="name" type="text" name="name" required
                               value="{{ old('name', auth()->user()->name) }}"
                               class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]
                                      {{ $errors->has('name') ? 'border-red-400' : 'border-gray-300' }}">
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input id="email" type="email" name="email" required
                               value="{{ old('email', auth()->user()->email) }}"
                               class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]
                                      {{ $errors->has('email') ? 'border-red-400' : 'border-gray-300' }}">
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="whatsapp_number" class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                        <input id="whatsapp_number" type="tel" name="whatsapp_number"
                               value="{{ old('whatsapp_number', auth()->user()->whatsapp_number) }}"
                               class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]
                                      {{ $errors->has('whatsapp_number') ? 'border-red-400' : 'border-gray-300' }}"
                               placeholder="08xxxxxxxxxx">
                        @error('whatsapp_number')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="mt-5 flex justify-end">
                    <button type="submit"
                            class="px-5 py-2.5 bg-[#3C3489] text-white font-semibold rounded-xl hover:bg-[#2f2870] transition text-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- Ganti Password --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6">
            <h2 class="font-semibold text-gray-800 mb-5">Ganti Password</h2>
            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="change_password" value="1">

                <div class="space-y-4">
                    <div>
                        <label for="current_password" class="block text-sm font-medium text-gray-700 mb-1">Password Saat Ini</label>
                        <input id="current_password" type="password" name="current_password"
                               class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]
                                      {{ $errors->has('current_password') ? 'border-red-400' : 'border-gray-300' }}"
                               placeholder="Masukkan password lama">
                        @error('current_password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="new_password" class="block text-sm font-medium text-gray-700 mb-1">Password Baru</label>
                        <input id="new_password" type="password" name="password"
                               class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]
                                      {{ $errors->has('password') ? 'border-red-400' : 'border-gray-300' }}"
                               placeholder="Minimal 8 karakter">
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation"
                               class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]"
                               placeholder="Ulangi password baru">
                    </div>
                </div>

                <div class="mt-5 flex justify-end">
                    <button type="submit"
                            class="px-5 py-2.5 bg-gray-800 text-white font-semibold rounded-xl hover:bg-gray-700 transition text-sm">
                        Ganti Password
                    </button>
                </div>
            </form>
        </div>

        {{-- Alamat --}}
        <div class="bg-white rounded-2xl border border-gray-200 p-6 mb-6">
            <h2 class="font-semibold text-gray-800 mb-4">Alamat Saya</h2>

            @if(auth()->user()->addresses->count() > 0)
                <div class="space-y-2 mb-5">
                    @foreach(auth()->user()->addresses as $address)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl border border-gray-200">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-[#EEEDFE] flex items-center justify-center">
                                    <svg class="w-4 h-4 text-[#3C3489]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">{{ $address->label }}</p>
                                    @if($address->is_primary)
                                        <span class="text-xs text-[#3C3489] font-medium">Utama</span>
                                    @endif
                                </div>
                            </div>
                            <form method="POST" action="{{ route('profile.addresses.destroy', $address) }}"
                                  onsubmit="return confirm('Hapus alamat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 p-1.5 rounded-lg hover:bg-red-50 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-400 mb-4">Belum ada alamat tersimpan.</p>
            @endif

            {{-- Tambah Alamat --}}
            <div class="border-t border-gray-100 pt-4" x-data="{ open: false }">
                <button @click="open = !open" type="button"
                        class="flex items-center gap-2 text-sm font-medium text-[#3C3489] hover:text-[#2f2870]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Alamat
                </button>

                <div x-show="open" x-transition class="mt-4">
                    <form method="POST" action="{{ route('profile.addresses.store') }}" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Blok</label>
                                <select name="blok" required
                                        class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]">
                                    <option value="">Pilih...</option>
                                    @foreach(range('A', 'Z') as $letter)
                                        <option value="{{ $letter }}">Blok {{ $letter }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Rumah</label>
                                <input type="number" name="nomor_rumah" min="1" required
                                       class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]"
                                       placeholder="1">
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <input type="checkbox" name="is_primary" id="is_primary" value="1"
                                   class="rounded border-gray-300 text-[#3C3489] focus:ring-[#3C3489]">
                            <label for="is_primary" class="text-sm text-gray-700">Jadikan alamat utama</label>
                        </div>
                        <button type="submit"
                                class="px-5 py-2.5 bg-[#3C3489] text-white font-semibold rounded-xl hover:bg-[#2f2870] transition text-sm">
                            Simpan Alamat
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Account info --}}
        <div class="bg-gray-50 rounded-2xl border border-gray-200 p-6 text-sm text-gray-500">
            <p>Bergabung sejak: <span class="font-medium text-gray-700">{{ auth()->user()->created_at->format('d F Y') }}</span></p>
            <p class="mt-1">Total iklan: <span class="font-medium text-gray-700">{{ auth()->user()->listings()->count() }}</span></p>
        </div>
    </div>
</x-app-layout>

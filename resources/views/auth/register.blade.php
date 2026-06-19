<x-guest-layout>
    <div class="mb-6 text-center">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 font-bold text-2xl text-[#3C3489] mb-1">
            <svg class="w-7 h-7" viewBox="0 0 32 32" fill="none">
                <rect width="32" height="32" rx="8" fill="#3C3489"/>
                <path d="M7 22V14l9-6 9 6v8H7z" fill="#fff" opacity=".9"/>
                <rect x="13" y="17" width="6" height="5" rx="1" fill="#3C3489"/>
            </svg>
            Lapak Golden Park 2
        </a>
        <p class="text-gray-500 text-sm">Daftar sebagai warga Golden Park 2</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        {{-- Nama Asli --}}
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Asli <span class="text-red-500">*</span></label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489] focus:border-transparent
                          {{ $errors->has('name') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}"
                   placeholder="Nama lengkap sesuai KTP">
            @error('name')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489] focus:border-transparent
                          {{ $errors->has('email') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}"
                   placeholder="email@contoh.com">
            @error('email')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nomor WhatsApp --}}
        <div>
            <label for="whatsapp_number" class="block text-sm font-medium text-gray-700 mb-1">
                Nomor WhatsApp <span class="text-red-500">*</span>
            </label>
            <input id="whatsapp_number" type="tel" name="whatsapp_number" value="{{ old('whatsapp_number') }}" required
                   class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489] focus:border-transparent
                          {{ $errors->has('whatsapp_number') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}"
                   placeholder="08xxxxxxxxxx">
            <p class="mt-1 text-xs text-gray-400">Format: 081xxx atau 628xxx (tanpa spasi/tanda hubung)</p>
            @error('whatsapp_number')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Blok & Nomor Rumah --}}
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="blok" class="block text-sm font-medium text-gray-700 mb-1">Blok <span class="text-red-500">*</span></label>
                <select id="blok" name="blok" required
                        class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489] focus:border-transparent
                               {{ $errors->has('blok') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}">
                    <option value="">Pilih...</option>
                    @foreach(range('A', 'Z') as $letter)
                        <option value="{{ $letter }}" {{ old('blok') === $letter ? 'selected' : '' }}>
                            Blok {{ $letter }}
                        </option>
                    @endforeach
                </select>
                @error('blok')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="nomor_rumah" class="block text-sm font-medium text-gray-700 mb-1">No. Rumah <span class="text-red-500">*</span></label>
                <input id="nomor_rumah" type="number" name="nomor_rumah" value="{{ old('nomor_rumah') }}" required min="1"
                       class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489] focus:border-transparent
                              {{ $errors->has('nomor_rumah') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}"
                       placeholder="1">
                @error('nomor_rumah')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Password --}}
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489] focus:border-transparent
                          {{ $errors->has('password') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}"
                   placeholder="Minimal 8 karakter">
            @error('password')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Confirm Password --}}
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489] focus:border-transparent
                          {{ $errors->has('password_confirmation') ? 'border-red-400 bg-red-50' : 'border-gray-300' }}"
                   placeholder="Ulangi password">
            @error('password_confirmation')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit"
                class="w-full py-3 bg-[#3C3489] text-white font-semibold rounded-xl hover:bg-[#2f2870] transition mt-2">
            Daftar Sekarang
        </button>

        <p class="text-center text-sm text-gray-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-[#3C3489] font-semibold hover:underline">Masuk</a>
        </p>
    </form>
</x-guest-layout>

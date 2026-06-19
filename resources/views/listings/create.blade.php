<x-app-layout>
    <x-slot name="title">Pasang Iklan</x-slot>

    {{-- FilePond CSS --}}
    <link href="https://unpkg.com/filepond@^4/dist/filepond.min.css" rel="stylesheet"/>
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css" rel="stylesheet"/>

    @php
        $subcategoriesAll = \App\Models\Subcategory::orderBy('sort_order')->get()->groupBy('category');
    @endphp

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Header --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Pasang Iklan</h1>
            <p class="text-gray-500 text-sm mt-1">Isi formulir di bawah untuk memasang iklan baru. Iklan akan ditinjau oleh admin sebelum ditampilkan.</p>
        </div>

        <form method="POST" action="{{ route('listings.store') }}"
              x-data="{
                  category: '{{ old('category', 'preloved') }}',
                  subcategories: {
                      preloved: {{ json_encode($subcategoriesAll->get('preloved', collect())->pluck('name')->values()) }},
                      jualan: {{ json_encode($subcategoriesAll->get('jualan', collect())->pluck('name')->values()) }},
                      jasa: {{ json_encode($subcategoriesAll->get('jasa', collect())->pluck('name')->values()) }},
                  },
                  get currentSubs() { return this.subcategories[this.category] || [] },
                  descLength: {{ strlen(old('description', '')) }},
                  maxDesc: 2000,
              }"
              class="space-y-6">
            @csrf

            {{-- Kategori --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h2 class="font-semibold text-gray-800 mb-4">Kategori <span class="text-red-500">*</span></h2>
                <div class="grid grid-cols-3 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="category" value="preloved" x-model="category" class="sr-only">
                        <div :class="category === 'preloved' ? 'ring-2 ring-[#3C3489]' : 'border border-gray-200'"
                             class="rounded-xl p-4 text-center transition" style="background-color: #EEEDFE">
                            <svg class="w-7 h-7 mx-auto mb-1" style="color: #3C3489" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7H4a1 1 0 00-1 1v10a1 1 0 001 1h16a1 1 0 001-1V8a1 1 0 00-1-1zM16 3H8L6 7h12l-2-4z"/>
                            </svg>
                            <p class="text-sm font-semibold" style="color: #3C3489">Preloved</p>
                            <p class="text-xs mt-0.5 opacity-60" style="color: #3C3489">Barang bekas</p>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="category" value="jualan" x-model="category" class="sr-only">
                        <div :class="category === 'jualan' ? 'ring-2 ring-[#085041]' : 'border border-gray-200'"
                             class="rounded-xl p-4 text-center transition" style="background-color: #E1F5EE">
                            <svg class="w-7 h-7 mx-auto mb-1" style="color: #085041" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            <p class="text-sm font-semibold" style="color: #085041">Jualan</p>
                            <p class="text-xs mt-0.5 opacity-60" style="color: #085041">Produk baru</p>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="category" value="jasa" x-model="category" class="sr-only">
                        <div :class="category === 'jasa' ? 'ring-2 ring-[#633806]' : 'border border-gray-200'"
                             class="rounded-xl p-4 text-center transition" style="background-color: #FAEEDA">
                            <svg class="w-7 h-7 mx-auto mb-1" style="color: #633806" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2-2v2m8 0H8m8 0a2 2 0 012 2v6a2 2 0 01-2 2H8a2 2 0 01-2-2V8a2 2 0 012-2"/>
                            </svg>
                            <p class="text-sm font-semibold" style="color: #633806">Jasa</p>
                            <p class="text-xs mt-0.5 opacity-60" style="color: #633806">Layanan/skill</p>
                        </div>
                    </label>
                </div>
                @error('category')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Detail Iklan --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-5">
                <h2 class="font-semibold text-gray-800">Detail Iklan</h2>

                {{-- Subkategori --}}
                <div x-show="currentSubs.length > 0">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Subkategori</label>
                    <select name="subcategory"
                            class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]">
                        <option value="">-- Pilih subkategori --</option>
                        <template x-for="sub in currentSubs" :key="sub">
                            <option :value="sub" x-text="sub"
                                    :selected="sub === '{{ old('subcategory') }}'"></option>
                        </template>
                    </select>
                    @error('subcategory')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Judul --}}
                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Iklan <span class="text-red-500">*</span></label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}" required
                           class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489] focus:border-transparent
                                  {{ $errors->has('title') ? 'border-red-400' : 'border-gray-300' }}"
                           placeholder="Contoh: Sepeda lipat Polygon kondisi 90%">
                    @error('title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Deskripsi --}}
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="description" class="text-sm font-medium text-gray-700">Deskripsi <span class="text-red-500">*</span></label>
                        <span class="text-xs text-gray-400"><span x-text="descLength"></span>/{{ 2000 }}</span>
                    </div>
                    <textarea id="description" name="description" rows="5" required
                              x-on:input="descLength = $event.target.value.length"
                              :class="descLength > maxDesc ? 'border-red-400' : 'border-gray-300'"
                              class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489] focus:border-transparent resize-none"
                              placeholder="Jelaskan barang/jasa Anda secara detail: kondisi, alasan jual, ukuran, dll.">{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Harga --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-4">
                <h2 class="font-semibold text-gray-800">Harga</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp)</label>
                        <div class="relative">
                            <span class="absolute left-3 top-2.5 text-sm text-gray-400 font-medium">Rp</span>
                            <input id="price" type="number" name="price" value="{{ old('price') }}" min="0"
                                   class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489] focus:border-transparent"
                                   placeholder="Kosongkan jika nego">
                        </div>
                        <p class="mt-1 text-xs text-gray-400">Kosongkan jika harga nego</p>
                    </div>
                    <div>
                        <label for="price_label" class="block text-sm font-medium text-gray-700 mb-1">Label Harga</label>
                        <input id="price_label" type="text" name="price_label" value="{{ old('price_label') }}"
                               class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489] focus:border-transparent"
                               placeholder="Contoh: Nego, Gratis, Barter">
                        <p class="mt-1 text-xs text-gray-400">Teks yang tampil jika harga kosong</p>
                    </div>
                </div>
            </div>

            {{-- Kontak --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h2 class="font-semibold text-gray-800 mb-4">Nomor WhatsApp</h2>
                <input id="contact_wa" type="tel" name="contact_wa"
                       value="{{ old('contact_wa', auth()->user()->whatsapp_number) }}" required
                       class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489] focus:border-transparent
                              {{ $errors->has('contact_wa') ? 'border-red-400' : '' }}"
                       placeholder="08xxxxxxxxxx">
                @error('contact_wa')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Foto --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h2 class="font-semibold text-gray-800 mb-1">Foto Iklan</h2>
                <p class="text-sm text-gray-500 mb-4">Tambahkan hingga 8 foto. Foto pertama akan menjadi foto utama.</p>

                <input type="file" id="photos" name="photos[]" multiple accept="image/*">
                {{-- Hidden inputs for temp filenames will be managed by FilePond --}}

                @error('photos')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
                @error('photos.*')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('dashboard') }}"
                   class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 bg-[#3C3489] text-white font-semibold rounded-xl hover:bg-[#2f2870] transition">
                    Pasang Iklan
                </button>
            </div>
        </form>
    </div>

    {{-- FilePond JS --}}
    <script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.js"></script>
    <script src="https://unpkg.com/filepond-plugin-file-validate-type/dist/filepond-plugin-file-validate-type.min.js"></script>
    <script src="https://unpkg.com/filepond-plugin-file-validate-size/dist/filepond-plugin-file-validate-size.min.js"></script>
    <script src="https://unpkg.com/filepond@^4/dist/filepond.min.js"></script>
    <script>
        FilePond.registerPlugin(
            FilePondPluginImagePreview,
            FilePondPluginFileValidateType,
            FilePondPluginFileValidateSize
        );

        const inputEl = document.querySelector('#photos');
        const pond = FilePond.create(inputEl, {
            allowMultiple: true,
            maxFiles: 8,
            maxFileSize: '5MB',
            acceptedFileTypes: ['image/*'],
            labelIdle: 'Seret & lepas foto, atau <span class="filepond--label-action">Pilih File</span>',
            labelMaxFileSizeExceeded: 'File terlalu besar',
            labelMaxFileSize: 'Maksimal 5 MB',
            labelFileTypeNotAllowed: 'Hanya file gambar yang diperbolehkan',
            server: {
                process: {
                    url: '{{ route('photos.upload') }}',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    onload: (response) => {
                        // Add hidden input with temp filename
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'photos[]';
                        input.value = response;
                        input.dataset.filepond = response;
                        document.querySelector('form').appendChild(input);
                        return response;
                    },
                },
                revert: {
                    url: '{{ route('photos.revert') }}',
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    onload: (response) => {
                        // Remove the hidden input that matched this file
                        const inputs = document.querySelectorAll('input[data-filepond]');
                        inputs.forEach(input => {
                            if (input.dataset.filepond === response) {
                                input.remove();
                            }
                        });
                    },
                },
            },
        });
    </script>
</x-app-layout>

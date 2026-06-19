<x-app-layout>
    <x-slot name="title">Edit Iklan</x-slot>

    {{-- FilePond CSS --}}
    <link href="https://unpkg.com/filepond@^4/dist/filepond.min.css" rel="stylesheet"/>
    <link href="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.min.css" rel="stylesheet"/>

    @php
        $subcategoriesAll = \App\Models\Subcategory::orderBy('sort_order')->get()->groupBy('category');
    @endphp

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <div class="mb-6">
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                <a href="{{ route('dashboard') }}" class="hover:text-[#3C3489]">Dashboard</a>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-gray-700">Edit Iklan</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Iklan</h1>
        </div>

        <form method="POST" action="{{ route('listings.update', $listing) }}"
              x-data="{
                  category: '{{ old('category', $listing->category) }}',
                  subcategories: {
                      preloved: {{ json_encode($subcategoriesAll->get('preloved', collect())->pluck('name')->values()) }},
                      jualan: {{ json_encode($subcategoriesAll->get('jualan', collect())->pluck('name')->values()) }},
                      jasa: {{ json_encode($subcategoriesAll->get('jasa', collect())->pluck('name')->values()) }},
                  },
                  get currentSubs() { return this.subcategories[this.category] || [] },
                  descLength: {{ strlen(old('description', $listing->description ?? '')) }},
                  maxDesc: 2000,
              }"
              class="space-y-6">
            @csrf
            @method('PUT')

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
                        </div>
                    </label>
                </div>
                @error('category')
                    <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Detail --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6 space-y-5">
                <h2 class="font-semibold text-gray-800">Detail Iklan</h2>

                <div x-show="currentSubs.length > 0">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Subkategori</label>
                    <select name="subcategory"
                            class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]">
                        <option value="">-- Pilih subkategori --</option>
                        <template x-for="sub in currentSubs" :key="sub">
                            <option :value="sub" x-text="sub"
                                    :selected="sub === '{{ old('subcategory', $listing->subcategory) }}'"></option>
                        </template>
                    </select>
                </div>

                <div>
                    <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Iklan <span class="text-red-500">*</span></label>
                    <input id="title" type="text" name="title" required
                           value="{{ old('title', $listing->title) }}"
                           class="w-full px-3 py-2.5 text-sm border rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]
                                  {{ $errors->has('title') ? 'border-red-400' : 'border-gray-300' }}"
                           placeholder="Judul iklan Anda">
                    @error('title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="description" class="text-sm font-medium text-gray-700">Deskripsi <span class="text-red-500">*</span></label>
                        <span class="text-xs text-gray-400"><span x-text="descLength"></span>/2000</span>
                    </div>
                    <textarea id="description" name="description" rows="5" required
                              x-on:input="descLength = $event.target.value.length"
                              class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489] resize-none">{{ old('description', $listing->description) }}</textarea>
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
                            <span class="absolute left-3 top-2.5 text-sm text-gray-400">Rp</span>
                            <input id="price" type="number" name="price" min="0"
                                   value="{{ old('price', $listing->price) }}"
                                   class="w-full pl-10 pr-4 py-2.5 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]"
                                   placeholder="Kosongkan jika nego">
                        </div>
                    </div>
                    <div>
                        <label for="price_label" class="block text-sm font-medium text-gray-700 mb-1">Label Harga</label>
                        <input id="price_label" type="text" name="price_label"
                               value="{{ old('price_label', $listing->price_label) }}"
                               class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]"
                               placeholder="Nego, Gratis, dll.">
                    </div>
                </div>
            </div>

            {{-- Kontak --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h2 class="font-semibold text-gray-800 mb-4">Nomor WhatsApp</h2>
                <input type="tel" name="contact_wa"
                       value="{{ old('contact_wa', $listing->contact_wa) }}" required
                       class="w-full px-3 py-2.5 text-sm border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#3C3489]"
                       placeholder="08xxxxxxxxxx">
                @error('contact_wa')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Foto yang ada --}}
            @if($listing->photos->count() > 0)
                <div class="bg-white rounded-2xl border border-gray-200 p-6">
                    <h2 class="font-semibold text-gray-800 mb-4">Foto Saat Ini</h2>
                    <div class="grid grid-cols-4 gap-3">
                        @foreach($listing->photos as $photo)
                            <div class="relative group">
                                <img src="{{ $photo->url }}" alt="" class="w-full aspect-square object-cover rounded-xl border border-gray-200">
                                @if($photo->is_cover)
                                    <span class="absolute top-1 left-1 text-xs bg-[#3C3489] text-white px-1.5 py-0.5 rounded-md font-medium">Cover</span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-3 text-xs text-gray-400">Foto baru yang diunggah akan ditambahkan ke daftar foto iklan ini.</p>
                </div>
            @endif

            {{-- Tambah Foto Baru --}}
            <div class="bg-white rounded-2xl border border-gray-200 p-6">
                <h2 class="font-semibold text-gray-800 mb-1">Tambah Foto Baru</h2>
                <p class="text-sm text-gray-500 mb-4">Maksimal 8 foto total. Format: JPG, PNG, WEBP. Ukuran maks 5 MB/foto.</p>
                <input type="file" id="photos_new" name="photos[]" multiple accept="image/*">
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('dashboard') }}"
                   class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-xl hover:bg-gray-50 transition">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2.5 bg-[#3C3489] text-white font-semibold rounded-xl hover:bg-[#2f2870] transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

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

        const inputEl = document.querySelector('#photos_new');
        const pond = FilePond.create(inputEl, {
            allowMultiple: true,
            maxFiles: 8,
            maxFileSize: '5MB',
            acceptedFileTypes: ['image/*'],
            labelIdle: 'Seret & lepas foto baru, atau <span class="filepond--label-action">Pilih File</span>',
            server: {
                process: {
                    url: '{{ route('photos.upload') }}',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    },
                    onload: (response) => {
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
                        document.querySelectorAll('input[data-filepond]').forEach(input => {
                            if (input.dataset.filepond === response) input.remove();
                        });
                    },
                },
            },
        });
    </script>
</x-app-layout>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' — Lapak Golden Park 2' : 'Lapak Golden Park 2' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        .brand-serif { font-family: Georgia, 'Times New Roman', serif; }
    </style>
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-900">

    <!-- Navbar — GP2 dark teal -->
    <nav class="bg-[#1D3D3A] sticky top-0 z-40 shadow-md" x-data="{ mobileOpen: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <!-- Logo -->
                <div class="flex items-center gap-6">
                    <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                        <!-- GP2-style leaf SVG -->
                        <svg width="34" height="34" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="34" height="34" rx="8" fill="#1D3D3A"/>
                            <!-- Branch stem -->
                            <path d="M17 28 C17 28 12 20 12 14" stroke="#8DC63F" stroke-width="1.5" stroke-linecap="round"/>
                            <!-- Leaves left -->
                            <ellipse cx="10" cy="17" rx="4" ry="2" fill="#8DC63F" transform="rotate(-40 10 17)"/>
                            <ellipse cx="8.5" cy="13" rx="3.5" ry="1.8" fill="#8DC63F" transform="rotate(-55 8.5 13)"/>
                            <ellipse cx="10" cy="9.5" rx="3" ry="1.6" fill="#8DC63F" transform="rotate(-35 10 9.5)"/>
                            <!-- Leaves right -->
                            <ellipse cx="14" cy="16" rx="4" ry="2" fill="#A4D65E" transform="rotate(25 14 16)"/>
                            <ellipse cx="15" cy="12" rx="3.5" ry="1.8" fill="#A4D65E" transform="rotate(40 15 12)"/>
                            <ellipse cx="14.5" cy="8.5" rx="3" ry="1.6" fill="#A4D65E" transform="rotate(20 14.5 8.5)"/>
                            <!-- Top leaf -->
                            <ellipse cx="12" cy="7" rx="3" ry="1.5" fill="#8DC63F" transform="rotate(-10 12 7)"/>
                        </svg>
                        <div class="leading-tight">
                            <span class="brand-serif text-white font-bold text-lg tracking-wide block leading-none">Lapak Golden Park 2</span>
                            <span class="text-[#8DC63F] text-[10px] leading-none tracking-wider">@GoldenPark2</span>
                        </div>
                    </a>

                    <!-- Desktop nav links -->
                    <div class="hidden md:flex items-center gap-1">
                        <a href="{{ route('home') }}"
                           class="px-3 py-1.5 rounded-lg text-sm font-medium transition
                                  {{ request()->routeIs('home') ? 'bg-white/15 text-white' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                            Semua
                        </a>
                        <a href="{{ route('preloved') }}"
                           class="px-3 py-1.5 rounded-lg text-sm font-medium transition
                                  {{ request()->routeIs('preloved') ? 'bg-[#EEEDFE] text-[#3C3489]' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                            Preloved
                        </a>
                        <a href="{{ route('jualan') }}"
                           class="px-3 py-1.5 rounded-lg text-sm font-medium transition
                                  {{ request()->routeIs('jualan') ? 'bg-[#E1F5EE] text-[#085041]' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                            Jualan
                        </a>
                        <a href="{{ route('jasa') }}"
                           class="px-3 py-1.5 rounded-lg text-sm font-medium transition
                                  {{ request()->routeIs('jasa') ? 'bg-[#FAEEDA] text-[#633806]' : 'text-white/70 hover:text-white hover:bg-white/10' }}">
                            Jasa
                        </a>
                    </div>
                </div>

                <!-- Search bar -->
                <div class="hidden md:flex flex-1 max-w-sm mx-4">
                    <form action="{{ route('search') }}" method="GET" class="w-full">
                        <div class="relative">
                            <input type="text" name="q" value="{{ request('q') }}"
                                   placeholder="Cari barang atau jasa..."
                                   class="w-full pl-9 pr-4 py-2 text-sm bg-white/10 border border-white/20 rounded-lg text-white placeholder-white/50 focus:outline-none focus:ring-2 focus:ring-[#8DC63F] focus:bg-white/20 transition">
                            <svg class="absolute left-3 top-2.5 w-4 h-4 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                            </svg>
                        </div>
                    </form>
                </div>

                <!-- Auth links -->
                <div class="hidden md:flex items-center gap-2">
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.outside="open = false"
                                    class="flex items-center gap-2 text-sm font-medium text-white/80 hover:text-white px-3 py-2 rounded-lg hover:bg-white/10 transition">
                                <span class="w-7 h-7 rounded-full bg-[#8DC63F] text-[#1D3D3A] flex items-center justify-center text-xs font-bold">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                                <svg class="w-4 h-4 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="open" x-transition
                                 class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-xl shadow-lg py-1 z-50">
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Dashboard</a>
                                <a href="{{ route('listings.create') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Pasang Iklan</a>
                                <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profil Saya</a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-sm text-[#1D3D3A] font-semibold hover:bg-gray-50">Admin Panel</a>
                                @endif
                                <div class="border-t border-gray-100 my-1"></div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">Keluar</button>
                                </form>
                            </div>
                        </div>
                        <a href="{{ route('listings.create') }}"
                           class="px-4 py-2 bg-[#8DC63F] text-[#1D3D3A] text-sm font-bold rounded-lg hover:bg-[#7CB833] transition shadow-sm">
                            + Pasang Iklan
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-medium text-white/80 hover:text-white">Masuk</a>
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 bg-[#8DC63F] text-[#1D3D3A] text-sm font-bold rounded-lg hover:bg-[#7CB833] transition shadow-sm">
                            Daftar
                        </a>
                    @endauth
                </div>

                <!-- Mobile hamburger -->
                <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg text-white/70 hover:text-white hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="mobileOpen" x-transition class="md:hidden border-t border-white/10 bg-[#172e2b]">
            <div class="px-4 py-3">
                <form action="{{ route('search') }}" method="GET" class="mb-3">
                    <div class="relative">
                        <input type="text" name="q" value="{{ request('q') }}"
                               placeholder="Cari barang atau jasa..."
                               class="w-full pl-9 pr-4 py-2 text-sm bg-white/10 border border-white/20 rounded-lg text-white placeholder-white/50 focus:outline-none">
                        <svg class="absolute left-3 top-2.5 w-4 h-4 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                        </svg>
                    </div>
                </form>
                <div class="flex flex-wrap gap-2 mb-3">
                    <a href="{{ route('home') }}" class="px-3 py-1.5 rounded-lg text-sm font-medium text-white/80 hover:text-white bg-white/10">Semua</a>
                    <a href="{{ route('preloved') }}" class="px-3 py-1.5 rounded-lg text-sm font-medium bg-[#EEEDFE] text-[#3C3489]">Preloved</a>
                    <a href="{{ route('jualan') }}" class="px-3 py-1.5 rounded-lg text-sm font-medium bg-[#E1F5EE] text-[#085041]">Jualan</a>
                    <a href="{{ route('jasa') }}" class="px-3 py-1.5 rounded-lg text-sm font-medium bg-[#FAEEDA] text-[#633806]">Jasa</a>
                </div>
                @auth
                    <div class="flex items-center gap-3 py-2 border-t border-white/10">
                        <span class="w-8 h-8 rounded-full bg-[#8DC63F] text-[#1D3D3A] flex items-center justify-center text-sm font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <span class="text-sm font-medium text-white">{{ auth()->user()->name }}</span>
                    </div>
                    <a href="{{ route('dashboard') }}" class="block py-2 text-sm text-white/80">Dashboard</a>
                    <a href="{{ route('listings.create') }}" class="block py-2 text-sm text-[#8DC63F] font-semibold">+ Pasang Iklan</a>
                    <a href="{{ route('profile.edit') }}" class="block py-2 text-sm text-white/80">Profil Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="py-2 text-sm text-red-400">Keluar</button>
                    </form>
                @else
                    <div class="flex gap-2 pt-2 border-t border-white/10">
                        <a href="{{ route('login') }}" class="flex-1 text-center px-4 py-2 text-sm font-medium border border-white/30 rounded-lg text-white/80">Masuk</a>
                        <a href="{{ route('register') }}" class="flex-1 text-center px-4 py-2 text-sm font-bold bg-[#8DC63F] text-[#1D3D3A] rounded-lg">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Flash messages -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
             class="fixed top-20 right-4 z-50 flex items-center gap-3 bg-[#f0f9e6] border border-[#8DC63F] text-[#1D3D3A] px-4 py-3 rounded-xl shadow-lg max-w-sm">
            <svg class="w-5 h-5 text-[#8DC63F] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span class="text-sm">{{ session('success') }}</span>
            <button @click="show = false" class="ml-auto text-[#1D3D3A]/50 hover:text-[#1D3D3A]">✕</button>
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             class="fixed top-20 right-4 z-50 flex items-center gap-3 bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-xl shadow-lg max-w-sm">
            <svg class="w-5 h-5 text-red-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12A9 9 0 1 1 3 12a9 9 0 0 1 18 0z"/>
            </svg>
            <span class="text-sm">{{ session('error') }}</span>
            <button @click="show = false" class="ml-auto text-red-400 hover:text-red-600">✕</button>
        </div>
    @endif

    @if($errors->any())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                <strong class="font-semibold">Terdapat kesalahan:</strong>
                <ul class="list-disc list-inside mt-1 space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main>{{ $slot }}</main>

    <!-- Footer -->
    <footer class="mt-16 bg-[#1D3D3A] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col md:flex-row items-start justify-between gap-8">
                <!-- Brand -->
                <div>
                    <div class="flex items-center gap-2.5 mb-3">
                        <svg width="32" height="32" viewBox="0 0 34 34" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="34" height="34" rx="8" fill="#172e2b"/>
                            <path d="M17 28 C17 28 12 20 12 14" stroke="#8DC63F" stroke-width="1.5" stroke-linecap="round"/>
                            <ellipse cx="10" cy="17" rx="4" ry="2" fill="#8DC63F" transform="rotate(-40 10 17)"/>
                            <ellipse cx="8.5" cy="13" rx="3.5" ry="1.8" fill="#8DC63F" transform="rotate(-55 8.5 13)"/>
                            <ellipse cx="10" cy="9.5" rx="3" ry="1.6" fill="#8DC63F" transform="rotate(-35 10 9.5)"/>
                            <ellipse cx="14" cy="16" rx="4" ry="2" fill="#A4D65E" transform="rotate(25 14 16)"/>
                            <ellipse cx="15" cy="12" rx="3.5" ry="1.8" fill="#A4D65E" transform="rotate(40 15 12)"/>
                            <ellipse cx="14.5" cy="8.5" rx="3" ry="1.6" fill="#A4D65E" transform="rotate(20 14.5 8.5)"/>
                            <ellipse cx="12" cy="7" rx="3" ry="1.5" fill="#8DC63F" transform="rotate(-10 12 7)"/>
                        </svg>
                        <div>
                            <span class="brand-serif font-bold text-lg text-white block leading-none">Lapak Golden Park 2</span>
                            <span class="text-[#8DC63F] text-[10px] tracking-wider">@GoldenPark2</span>
                        </div>
                    </div>
                    <p class="text-white/60 text-sm max-w-xs">Forum Jual Beli Warga Golden Park 2, Cisauk — Serpong.</p>
                </div>

                <!-- Links -->
                <div class="flex gap-12 text-sm">
                    <div>
                        <p class="text-[#8DC63F] font-semibold mb-2">Kategori</p>
                        <div class="space-y-1.5">
                            <a href="{{ route('preloved') }}" class="block text-white/60 hover:text-white transition">Preloved</a>
                            <a href="{{ route('jualan') }}" class="block text-white/60 hover:text-white transition">Jualan</a>
                            <a href="{{ route('jasa') }}" class="block text-white/60 hover:text-white transition">Jasa</a>
                        </div>
                    </div>
                    <div>
                        <p class="text-[#8DC63F] font-semibold mb-2">Akun</p>
                        <div class="space-y-1.5">
                            @auth
                                <a href="{{ route('dashboard') }}" class="block text-white/60 hover:text-white transition">Dashboard</a>
                                <a href="{{ route('listings.create') }}" class="block text-white/60 hover:text-white transition">Pasang Iklan</a>
                            @else
                                <a href="{{ route('login') }}" class="block text-white/60 hover:text-white transition">Masuk</a>
                                <a href="{{ route('register') }}" class="block text-white/60 hover:text-white transition">Daftar</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-white/10 flex flex-col md:flex-row items-center justify-between gap-2 text-xs text-white/40">
                <span>© {{ date('Y') }} Lapak Golden Park 2 — Komunitas Warga Golden Park 2</span>
                <span>Powered by warga, untuk warga 🌿</span>
            </div>
        </div>
    </footer>

</body>
</html>

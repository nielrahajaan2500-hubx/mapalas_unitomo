<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'MAPALAS UNITOMO - Eksplorasi Alam, Ekspresi Seni, Dedikasi Organisasi')</title>
    
    <!-- Google Fonts & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hanken+Grotesk:ital,wght@0,300..900;1,300..900&family=JetBrains+Mono:wght@400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet"/>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-background text-on-surface antialiased selection:bg-secondary-container selection:text-on-secondary-container min-h-screen flex flex-col justify-between">

    <!-- Top Navigation Bar -->
    <header class="bg-surface/80 backdrop-blur-xl sticky top-0 z-50 border-b border-outline-variant/20 transition-all duration-300">
        <div class="flex justify-between items-center w-full px-6 md:px-12 max-w-7xl mx-auto h-20">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-lg bg-primary text-on-primary flex items-center justify-center font-bold text-lg shadow-md group-hover:scale-105 transition-transform">
                    M
                </div>
                <div>
                    <span class="font-headline text-lg md:text-xl font-bold tracking-tight text-primary block leading-none">MAPALAS UNITOMO</span>
                    <span class="font-mono text-[10px] text-secondary font-semibold uppercase tracking-widest block mt-0.5">Expeditionary Professionalism</span>
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <nav class="hidden md:flex items-center gap-1 lg:gap-2 font-mono text-sm font-medium">
                <a href="{{ route('home') }}" 
                   class="px-4 py-2 rounded-lg transition-all {{ request()->routeIs('home') ? 'text-secondary font-bold bg-secondary-fixed/30 border-b-2 border-secondary' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high/60' }}">
                   Beranda
                </a>
                <a href="{{ route('division.nature') }}" 
                   class="px-4 py-2 rounded-lg transition-all {{ request()->routeIs('division.nature') ? 'text-secondary font-bold bg-secondary-fixed/30 border-b-2 border-secondary' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high/60' }}">
                   Bidang Alam
                </a>
                <a href="{{ route('division.art_org') }}" 
                   class="px-4 py-2 rounded-lg transition-all {{ request()->routeIs('division.art_org') ? 'text-secondary font-bold bg-secondary-fixed/30 border-b-2 border-secondary' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high/60' }}">
                   Seni & Organisasi
                </a>
                <a href="{{ route('gallery.index') }}" 
                   class="px-4 py-2 rounded-lg transition-all {{ request()->routeIs('gallery.index') ? 'text-secondary font-bold bg-secondary-fixed/30 border-b-2 border-secondary' : 'text-on-surface-variant hover:text-primary hover:bg-surface-container-high/60' }}">
                   Galeri
                </a>
            </nav>

            <!-- Trailing CTA and Mobile Toggle -->
            <div class="flex items-center gap-3">
                <a href="{{ route('registration.create') }}" 
                   class="bg-primary text-on-primary font-bold px-6 py-2.5 rounded-lg shadow-sm hover:bg-primary-container hover:scale-95 transition-all duration-200 hidden sm:inline-flex items-center gap-2 text-sm">
                    <span class="material-symbols-outlined text-lg">person_add</span>
                    <span>Gabung Anggota</span>
                </a>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" aria-label="Buka Menu" class="md:hidden p-2 rounded-lg text-primary hover:bg-surface-container transition-colors">
                    <span class="material-symbols-outlined text-2xl">menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Navigation Dropdown -->
        <div id="mobileMenu" class="hidden md:hidden border-t border-outline-variant/20 bg-surface/95 px-6 py-4 space-y-2">
            <a href="{{ route('home') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('home') ? 'bg-secondary-fixed/30 text-secondary font-bold' : 'text-on-surface-variant' }}">Beranda</a>
            <a href="{{ route('division.nature') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('division.nature') ? 'bg-secondary-fixed/30 text-secondary font-bold' : 'text-on-surface-variant' }}">Bidang Alam</a>
            <a href="{{ route('division.art_org') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('division.art_org') ? 'bg-secondary-fixed/30 text-secondary font-bold' : 'text-on-surface-variant' }}">Seni & Organisasi</a>
            <a href="{{ route('gallery.index') }}" class="block px-3 py-2 rounded-md {{ request()->routeIs('gallery.index') ? 'bg-secondary-fixed/30 text-secondary font-bold' : 'text-on-surface-variant' }}">Galeri Kegiatan</a>
            <a href="{{ route('registration.create') }}" class="block px-3 py-2.5 rounded-md bg-primary text-on-primary text-center font-bold mt-2">Daftar Anggota Baru</a>
        </div>
    </header>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-6 md:px-12 pt-6 w-full" data-aos="fade-down">
            <div class="bg-primary-fixed border border-primary-fixed-dim text-primary p-4 rounded-xl shadow-sm flex items-center gap-3">
                <span class="material-symbols-outlined text-2xl text-primary flex-shrink-0">check_circle</span>
                <div class="flex-1 font-medium text-sm md:text-base">
                    {{ session('success') }}
                </div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="max-w-7xl mx-auto px-6 md:px-12 pt-6 w-full" data-aos="fade-down">
            <div class="bg-red-50 border border-red-200 text-red-800 p-4 rounded-xl shadow-sm">
                <div class="flex items-center gap-2 font-bold mb-1">
                    <span class="material-symbols-outlined text-red-600">error</span>
                    <span>Terdapat beberapa kesalahan pengisian form:</span>
                </div>
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Main View Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Global Footer -->
    <footer class="bg-primary text-on-primary border-t border-primary-container mt-20">
        <div class="max-w-7xl mx-auto px-6 md:px-12 py-16">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-12">
                <!-- Brand & Slogan -->
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-secondary text-on-secondary flex items-center justify-center font-bold text-lg">
                            M
                        </div>
                        <span class="font-headline text-2xl font-bold tracking-tight text-on-primary">MAPALAS UNITOMO</span>
                    </div>
                    <p class="font-body text-sm text-primary-fixed-dim leading-relaxed max-w-md opacity-90">
                        <strong>Expeditionary Professionalism.</strong> Mengabdi pada kelestarian alam, peradaban seni, dan kemanusiaan melalui dedikasi keorganisasian mahasiswa Universitas Dr. Soetomo Surabaya.
                    </p>
                    <div class="pt-2 text-xs font-mono text-secondary-fixed">
                        📍 Gedung UKM Unitomo, Jl. Semolowaru No.84, Surabaya
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="md:col-span-3 space-y-3">
                    <h4 class="font-mono text-xs uppercase tracking-widest text-secondary-fixed font-bold">Menu Navigasi</h4>
                    <ul class="space-y-2 text-sm font-mono text-primary-fixed-dim">
                        <li><a href="{{ route('home') }}" class="hover:text-secondary-fixed transition-colors">Beranda</a></li>
                        <li><a href="{{ route('division.nature') }}" class="hover:text-secondary-fixed transition-colors">Divisi Alam Bebas</a></li>
                        <li><a href="{{ route('division.art_org') }}" class="hover:text-secondary-fixed transition-colors">Divisi Seni & Organisasi</a></li>
                        <li><a href="{{ route('gallery.index') }}" class="hover:text-secondary-fixed transition-colors">Dokumentasi Ekspedisi</a></li>
                        <li><a href="{{ route('registration.create') }}" class="hover:text-secondary-fixed transition-colors">Pendaftaran Anggota (Open Recruitment)</a></li>
                    </ul>
                </div>

                <!-- Contact & Social Media -->
                <div class="md:col-span-4 space-y-3">
                    <h4 class="font-mono text-xs uppercase tracking-widest text-secondary-fixed font-bold">Hubungi Kami & Medsos</h4>
                    <div class="space-y-2 text-sm text-primary-fixed-dim font-mono">
                        <p class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm text-secondary">phone</span>
                            WhatsApp: +62 812-3456-7890 (Humas)
                        </p>
                        <p class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm text-secondary">mail</span>
                            Email: sekretariat@mapalas-unitomo.org
                        </p>
                    </div>
                    <div class="flex items-center gap-3 pt-3">
                        <a href="https://instagram.com" target="_blank" class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center hover:bg-secondary transition-colors text-on-primary text-xs font-mono">IG</a>
                        <a href="https://tiktok.com" target="_blank" class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center hover:bg-secondary transition-colors text-on-primary text-xs font-mono">TT</a>
                        <a href="https://youtube.com" target="_blank" class="w-9 h-9 rounded-lg bg-primary-container flex items-center justify-center hover:bg-secondary transition-colors text-on-primary text-xs font-mono">YT</a>
                        <a href="/admin" class="px-3 py-1.5 rounded-lg bg-primary-container hover:bg-secondary transition-colors text-on-primary text-xs font-mono">Admin Portal</a>
                    </div>
                </div>
            </div>

            <!-- Bottom Copyright -->
            <div class="border-t border-primary-container/60 mt-12 pt-8 flex flex-col md:flex-row items-center justify-between gap-4 text-xs font-mono text-primary-fixed-dim/70">
                <p>© 2026 MAPALAS Universitas Dr. Soetomo. All rights reserved.</p>
                <p>Designed with Stitch & Built with Laravel + Tailwind CSS + Filament.</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobileMenuBtn')?.addEventListener('click', function() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>

@extends('layouts.app')

@section('title', 'Beranda - MAPALAS UNITOMO | Eksplorasi Alam, Ekspresi Seni, Dedikasi Organisasi')

@section('content')
<!-- Hero Section -->
<section class="relative w-full min-h-[620px] lg:min-h-[720px] flex items-center justify-center overflow-hidden bg-primary">
    <!-- Background Image with Gradient Overlay -->
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-40 mix-blend-luminosity scale-105 transition-transform duration-1000" 
         style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC7i3Whi_DTU9RlNtNR7v3Vdi4uJztGtIvdaDlhFJhB2M4A6iBsEeqZ0wE1VKNmCeki6l8ZgNC1R0icLeoJY9q6-5QbluzN4Rhb2HFuYIALJ_YKkEn7GhjFXU1TNYyRSsJLashzXv6YkS64eESInvqDhIHs60LhgljN8aRFwG_sTPt3ZBTzjITTjREkdwKmcSptg2ZvlH_l5BPbFij-BXU6ogXlEDw0wW42NTAHGeisxeCdjApnwzQ');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-primary via-primary/70 to-transparent"></div>
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_center,_var(--tw-gradient-stops))] from-transparent via-primary/50 to-primary"></div>

    <!-- Hero Content -->
    <div class="relative z-10 max-w-5xl mx-auto px-6 md:px-12 text-center py-20">
        <div class="inline-flex items-center gap-2 font-mono text-xs md:text-sm text-secondary-container bg-primary-container/90 border border-secondary/30 px-4 py-1.5 rounded-full uppercase tracking-wider mb-6 hero-animate-badge shadow-md">
            <span class="w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
            <span>Mahasiswa Pecinta Alam & Seni Unitomo</span>
        </div>

        <h1 class="font-headline text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-extrabold text-on-primary mb-6 leading-[1.1] tracking-tight hero-animate-title">
            Eksplorasi Alam, <span class="text-secondary-fixed-dim">Ekspresi Seni</span>, Dedikasi Organisasi
        </h1>

        <p class="font-body text-base sm:text-lg md:text-xl text-primary-fixed-dim max-w-3xl mx-auto mb-10 leading-relaxed hero-animate-desc opacity-90">
            Membentuk pribadi tangguh, berwawasan lingkungan, dan berjiwa kepemimpinan melalui ekspedisi alam bebas, karya seni kreatif, dan pengabdian masyarakat berkelanjutan.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4 hero-animate-cta">
            <a href="{{ route('registration.create') }}" class="w-full sm:w-auto bg-secondary hover:bg-secondary/90 text-on-secondary font-bold px-8 py-4 rounded-xl shadow-lg hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">how_to_reg</span>
                <span>Daftar Anggota Baru</span>
            </a>
            <a href="{{ route('division.nature') }}" class="w-full sm:w-auto bg-primary-container/80 hover:bg-primary-container text-on-primary border border-outline-variant/30 font-bold px-8 py-4 rounded-xl backdrop-blur-sm hover:scale-105 transition-all duration-200 flex items-center justify-center gap-2">
                <span class="material-symbols-outlined">explore</span>
                <span>Jelajahi Divisi</span>
            </a>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-16 pt-12 border-t border-primary-container/80 max-w-4xl mx-auto text-left" data-aos="fade-up">
            <div class="bg-primary-container/40 backdrop-blur-md p-4 rounded-xl border border-primary-fixed-dim/10">
                <div class="font-headline text-2xl md:text-3xl font-bold text-secondary-fixed">1980-an</div>
                <div class="font-mono text-xs text-primary-fixed-dim mt-1">Tahun Berdiri</div>
            </div>
            <div class="bg-primary-container/40 backdrop-blur-md p-4 rounded-xl border border-primary-fixed-dim/10">
                <div class="font-headline text-2xl md:text-3xl font-bold text-secondary-fixed">300+</div>
                <div class="font-mono text-xs text-primary-fixed-dim mt-1">Anggota & Alumni</div>
            </div>
            <div class="bg-primary-container/40 backdrop-blur-md p-4 rounded-xl border border-primary-fixed-dim/10">
                <div class="font-headline text-2xl md:text-3xl font-bold text-secondary-fixed">50+</div>
                <div class="font-mono text-xs text-primary-fixed-dim mt-1">Ekspedisi Nasional</div>
            </div>
            <div class="bg-primary-container/40 backdrop-blur-md p-4 rounded-xl border border-primary-fixed-dim/10">
                <div class="font-headline text-2xl md:text-3xl font-bold text-secondary-fixed">3 Pilar</div>
                <div class="font-mono text-xs text-primary-fixed-dim mt-1">Alam, Seni, Organisasi</div>
            </div>
        </div>
    </div>
</section>

<!-- 3 Main Pillars Section -->
<section class="py-24 px-6 md:px-12 max-w-7xl mx-auto">
    <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
        <span class="font-mono text-xs text-secondary font-bold uppercase tracking-widest bg-secondary-fixed/40 px-3 py-1 rounded-full">Tiga Pilar Pergerakan</span>
        <h2 class="font-headline text-3xl md:text-4xl font-bold text-primary mt-3 mb-4">Fondasi MAPALAS UNITOMO</h2>
        <p class="font-body text-on-surface-variant text-base md:text-lg">
            Kami memadukan keberanian menaklukkan alam liar dengan kepekaan rasa seni serta kedisiplinan manajemen keorganisasian.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <!-- Card 1: Bidang Alam -->
        <div class="bg-surface rounded-2xl border border-outline-variant/40 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col justify-between" data-aos="fade-up" data-aos-delay="100">
            <div class="p-8">
                <div class="w-14 h-14 rounded-xl bg-primary text-on-primary flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-secondary transition-all">
                    <span class="material-symbols-outlined text-3xl">terrain</span>
                </div>
                <span class="font-mono text-xs text-secondary font-bold uppercase">Pilar 01</span>
                <h3 class="font-headline text-2xl font-bold text-primary mt-1 mb-3">Bidang Alam Bebas</h3>
                <p class="font-body text-on-surface-variant text-sm leading-relaxed mb-6">
                    Mencakup mountaineering (gunung hutan), rock climbing (panjat tebing), caving (susur gua), serta white water rafting (arung jeram) berstandar keselamatan tinggi.
                </p>
                <div class="space-y-2 text-xs font-mono text-on-surface-variant">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-secondary">check</span>
                        <span>Ekspedisi Rimba & Puncak Indonesia</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-secondary">check</span>
                        <span>Teknik Single Rope (SRT) & Belaying</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-secondary">check</span>
                        <span>Konservasi Flora & Fauna Hutan</span>
                    </div>
                </div>
            </div>
            <div class="px-8 pb-8 pt-2">
                <a href="{{ route('division.nature') }}" class="inline-flex items-center gap-2 font-mono text-sm font-bold text-primary hover:text-secondary group-hover:translate-x-1 transition-all">
                    <span>Pelajari Divisi Alam</span>
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
        </div>

        <!-- Card 2: Bidang Seni -->
        <div class="bg-surface rounded-2xl border border-outline-variant/40 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col justify-between" data-aos="fade-up" data-aos-delay="200">
            <div class="p-8">
                <div class="w-14 h-14 rounded-xl bg-primary text-on-primary flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-secondary transition-all">
                    <span class="material-symbols-outlined text-3xl">palette</span>
                </div>
                <span class="font-mono text-xs text-secondary font-bold uppercase">Pilar 02</span>
                <h3 class="font-headline text-2xl font-bold text-primary mt-1 mb-3">Bidang Seni Budaya</h3>
                <p class="font-body text-on-surface-variant text-sm leading-relaxed mb-6">
                    Wadah apresiasi dan ekspresi kreatif anggota lewat fotografi alam liar, film dokumenter ekspedisi, musik akustik rimba, dan sastra lingkungan.
                </p>
                <div class="space-y-2 text-xs font-mono text-on-surface-variant">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-secondary">check</span>
                        <span>Fotografi Alam & Landscape</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-secondary">check</span>
                        <span>Dokumenter Ekspedisi & Jurnalistik</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-secondary">check</span>
                        <span>Pameran Karya Seni Mahasiswa</span>
                    </div>
                </div>
            </div>
            <div class="px-8 pb-8 pt-2">
                <a href="{{ route('division.art_org') }}" class="inline-flex items-center gap-2 font-mono text-sm font-bold text-primary hover:text-secondary group-hover:translate-x-1 transition-all">
                    <span>Pelajari Divisi Seni</span>
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
        </div>

        <!-- Card 3: Bidang Organisasi -->
        <div class="bg-surface rounded-2xl border border-outline-variant/40 overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 group flex flex-col justify-between" data-aos="fade-up" data-aos-delay="300">
            <div class="p-8">
                <div class="w-14 h-14 rounded-xl bg-primary text-on-primary flex items-center justify-center mb-6 group-hover:scale-110 group-hover:bg-secondary transition-all">
                    <span class="material-symbols-outlined text-3xl">groups</span>
                </div>
                <span class="font-mono text-xs text-secondary font-bold uppercase">Pilar 03</span>
                <h3 class="font-headline text-2xl font-bold text-primary mt-1 mb-3">Bidang Keorganisasian</h3>
                <p class="font-body text-on-surface-variant text-sm leading-relaxed mb-6">
                    Membangun tata kelola organisasi modern, manajemen logistik ekspedisi terstandar, serta pelatihan kepemimpinan tanggap darurat bencana (SAR).
                </p>
                <div class="space-y-2 text-xs font-mono text-on-surface-variant">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-secondary">check</span>
                        <span>Manajemen Ekspedisi & Logistik</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-secondary">check</span>
                        <span>Emergency First Aid & SAR Readiness</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-sm text-secondary">check</span>
                        <span>Kemitraan & Hubungan Alumni</span>
                    </div>
                </div>
            </div>
            <div class="px-8 pb-8 pt-2">
                <a href="{{ route('division.art_org') }}" class="inline-flex items-center gap-2 font-mono text-sm font-bold text-primary hover:text-secondary group-hover:translate-x-1 transition-all">
                    <span>Pelajari Divisi Organisasi</span>
                    <span class="material-symbols-outlined text-sm">arrow_forward</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Featured Galleries & Highlights -->
<section class="py-20 bg-surface-container-low border-y border-outline-variant/30">
    <div class="max-w-7xl mx-auto px-6 md:px-12">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12" data-aos="fade-up">
            <div>
                <span class="font-mono text-xs text-secondary font-bold uppercase tracking-widest bg-secondary-fixed/40 px-3 py-1 rounded-full">Dokumentasi Lapangan</span>
                <h2 class="font-headline text-3xl font-bold text-primary mt-3">Galeri & Ekspedisi Terkini</h2>
            </div>
            <a href="{{ route('gallery.index') }}" class="mt-4 md:mt-0 font-mono text-sm font-bold text-secondary hover:text-primary transition-colors flex items-center gap-1">
                <span>Lihat Seluruh Galeri</span>
                <span class="material-symbols-outlined text-sm">arrow_forward</span>
            </a>
        </div>

        <!-- Gallery Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($galleries as $gallery)
                <div class="bg-surface rounded-xl overflow-hidden border border-outline-variant/30 shadow-sm group hover:-translate-y-1 transition-all" data-aos="fade-up">
                    <div class="h-56 overflow-hidden relative">
                        <img src="{{ Str::startsWith($gallery->image_path, 'http') ? $gallery->image_path : asset('storage/' . $gallery->image_path) }}" 
                             alt="{{ $gallery->title }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-primary/90 text-on-primary font-mono text-[10px] uppercase font-bold px-2.5 py-1 rounded-md backdrop-blur-sm">
                            {{ $gallery->category }}
                        </span>
                    </div>
                    <div class="p-5">
                        <h4 class="font-headline text-lg font-bold text-primary mb-1">{{ $gallery->title }}</h4>
                        <p class="font-body text-xs text-on-surface-variant line-clamp-2">{{ $gallery->caption }}</p>
                    </div>
                </div>
            @empty
                <!-- Fallback sample gallery cards if no records in DB yet -->
                <div class="bg-surface rounded-xl overflow-hidden border border-outline-variant/30 shadow-sm group hover:-translate-y-1 transition-all" data-aos="fade-up">
                    <div class="h-56 overflow-hidden relative">
                        <img src="https://lh3.googleusercontent.com/aida-public/AB6AXuC7i3Whi_DTU9RlNtNR7v3Vdi4uJztGtIvdaDlhFJhB2M4A6iBsEeqZ0wE1VKNmCeki6l8ZgNC1R0icLeoJY9q6-5QbluzN4Rhb2HFuYIALJ_YKkEn7GhjFXU1TNYyRSsJLashzXv6YkS64eESInvqDhIHs60LhgljN8aRFwG_sTPt3ZBTzjITTjREkdwKmcSptg2ZvlH_l5BPbFij-BXU6ogXlEDw0wW42NTAHGeisxeCdjApnwzQ" alt="Ekspedisi Puncak Semeru" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-primary/90 text-on-primary font-mono text-[10px] uppercase font-bold px-2.5 py-1 rounded-md">Gunung Hutan</span>
                    </div>
                    <div class="p-5">
                        <h4 class="font-headline text-lg font-bold text-primary mb-1">Ekspedisi Mahameru</h4>
                        <p class="font-body text-xs text-on-surface-variant">Penelitian ekosistem dan jalur pendakian vegetasi Gunung Semeru Jawa Timur.</p>
                    </div>
                </div>
                <div class="bg-surface rounded-xl overflow-hidden border border-outline-variant/30 shadow-sm group hover:-translate-y-1 transition-all" data-aos="fade-up" data-aos-delay="100">
                    <div class="h-56 overflow-hidden relative">
                        <img src="https://lh3.googleusercontent.com/aida/AEtjO1WNlYCIEJRyP3l15V-VhDyb5aHZ42wKm9YVamp2hejf5-06_nwgfP4CsxVL4bp-ZPhRFnbSf0PpaMmcAUTM_M_mteXr7TCM72m76dvioA3aQH5OV9MQJrtZJ1F9xPyIcWCB-ASCuRChIQWMzYKwNG9yMzit5KI0eBoqcmweGW89OL8ZxUU_j8j9K50C1QIhTqENthwJv63PQAbJhp3IiQGuBagciZUDw33Wpcv7COEdv5LaEVUW0HSB4w" alt="Pemanjatan Tebing Citatah" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-primary/90 text-on-primary font-mono text-[10px] uppercase font-bold px-2.5 py-1 rounded-md">Rock Climbing</span>
                    </div>
                    <div class="p-5">
                        <h4 class="font-headline text-lg font-bold text-primary mb-1">Rock Climbing Tebing Karst</h4>
                        <p class="font-body text-xs text-on-surface-variant">Latihan pemanjatan artificial & lead climbing divisi tebing terjal.</p>
                    </div>
                </div>
                <div class="bg-surface rounded-xl overflow-hidden border border-outline-variant/30 shadow-sm group hover:-translate-y-1 transition-all" data-aos="fade-up" data-aos-delay="200">
                    <div class="h-56 overflow-hidden relative">
                        <img src="https://lh3.googleusercontent.com/aida/AEtjO1UbK1_2_yY0pHefsVYwZuk97EtGlvAUw63BSWWTMZ2CAOptYT8Nd96VogXycTsdQs-xvPM4w9GC3Afy-LQqeBlSZdSVpuFX3eF0m_Xx6bFJYmeD4XPfa_pEbpycjnATRtU_yczLWn3hxNBSejFh-nVBRfpQK8EgiJjAV23rVQga2zFwAQQLIs8AgLLYv_Ds3BbGEgbgrDb1qQ3xss0M2wpx-GEe91vTPDlCsmVZS-m44Q_L5VKwri9E_w" alt="Pameran Foto Rimba" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-primary/90 text-on-primary font-mono text-[10px] uppercase font-bold px-2.5 py-1 rounded-md">Pentas Seni</span>
                    </div>
                    <div class="p-5">
                        <h4 class="font-headline text-lg font-bold text-primary mb-1">Pameran Foto & Video Rimba</h4>
                        <p class="font-body text-xs text-on-surface-variant">Eksibisi karya visual anggota dan bedah film dokumenter konservasi alam.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<!-- Call to Action Banner -->
<section class="py-24 px-6 md:px-12 max-w-7xl mx-auto text-center" data-aos="zoom-in">
    <div class="bg-primary text-on-primary rounded-3xl p-10 md:p-16 relative overflow-hidden border border-primary-container shadow-2xl">
        <div class="absolute top-0 right-0 w-80 h-80 bg-secondary/20 rounded-full blur-3xl pointer-events-none"></div>
        <div class="relative z-10 max-w-3xl mx-auto">
            <span class="font-mono text-xs text-secondary-container bg-primary-container px-3 py-1 rounded-full uppercase tracking-wider mb-4 inline-block">Open Recruitment</span>
            <h2 class="font-headline text-3xl md:text-5xl font-extrabold mb-6">Siap Menemukan Batas Kemampuanmu?</h2>
            <p class="font-body text-base md:text-lg text-primary-fixed-dim mb-8 leading-relaxed opacity-90">
                Pendidikan Dasar (DIKSAR) MAPALAS UNITOMO membuka gerbang petualangan, pembelajaran karakter, dan keluarga kedua di kampus. Jangan lewatkan kesempatan ini!
            </p>
            <a href="{{ route('registration.create') }}" class="inline-flex items-center gap-3 bg-secondary hover:bg-secondary/90 text-on-secondary font-bold text-base md:text-lg px-10 py-4 rounded-xl shadow-lg hover:scale-105 transition-all">
                <span class="material-symbols-outlined">edit_note</span>
                <span>Daftar Calon Anggota Baru</span>
            </a>
        </div>
    </div>
</section>
@endsection

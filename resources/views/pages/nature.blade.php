@extends('layouts.app')

@section('title', 'Bidang Alam Bebas - MAPALAS UNITOMO | Gunung Hutan, Climbing, Caving & Rafting')

@section('content')
<!-- Nature Hero Section -->
<section class="relative w-full min-h-[500px] flex items-center justify-center overflow-hidden bg-primary">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-45 mix-blend-luminosity" 
         style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC7i3Whi_DTU9RlNtNR7v3Vdi4uJztGtIvdaDlhFJhB2M4A6iBsEeqZ0wE1VKNmCeki6l8ZgNC1R0icLeoJY9q6-5QbluzN4Rhb2HFuYIALJ_YKkEn7GhjFXU1TNYyRSsJLashzXv6YkS64eESInvqDhIHs60LhgljN8aRFwG_sTPt3ZBTzjITTjREkdwKmcSptg2ZvlH_l5BPbFij-BXU6ogXlEDw0wW42NTAHGeisxeCdjApnwzQ');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-background via-primary/80 to-primary"></div>

    <div class="relative z-10 max-w-5xl mx-auto px-6 md:px-12 text-center py-20">
        <span class="font-mono text-xs text-secondary-container bg-primary-container border border-secondary/30 px-4 py-1.5 rounded-full uppercase tracking-wider mb-6 inline-block" data-aos="fade-down">
            Divisi Alam Bebas
        </span>
        <h1 class="font-headline text-4xl sm:text-5xl md:text-6xl font-extrabold text-on-primary mb-6" data-aos="fade-up">
            Eksplorasi Rimba, Tebing, Gua & Arus Liar
        </h1>
        <p class="font-body text-base sm:text-lg md:text-xl text-primary-fixed-dim max-w-3xl mx-auto mb-8" data-aos="fade-up" data-aos-delay="100">
            Mengasah ketangguhan fisik, kecakapan navigasi, kepemimpinan lapangan, dan etika pelestarian alam berstandar ekspedisi internasional.
        </p>
    </div>
</section>

<!-- Sub-Divisions Breakdown Grid -->
<section class="py-20 px-6 md:px-12 max-w-7xl mx-auto">
    <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
        <h2 class="font-headline text-3xl md:text-4xl font-bold text-primary mb-4">4 Cabang Keahlian Alam Bebas</h2>
        <p class="font-body text-on-surface-variant text-base md:text-lg">
            Setiap anggota dibekali kurikulum pelatihan komprehensif mulai dari teori ruang hingga aplikasi nyata di medan ekstrem.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- 1. Gunung Hutan (Mountaineering) -->
        <div class="bg-surface rounded-2xl border border-outline-variant/40 p-8 shadow-sm hover:shadow-md transition-all flex flex-col justify-between" data-aos="fade-up">
            <div>
                <div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-2xl">landscape</span>
                </div>
                <h3 class="font-headline text-2xl font-bold text-primary mb-3">1. Gunung Hutan (Mountaineering)</h3>
                <p class="font-body text-on-surface-variant text-sm leading-relaxed mb-6">
                    Fokus pada navigasi darat (orientering peta kontur & kompas prisma), survival di kondisi darurat rimba tropis, manajemen perbekalan (packing & nutrisi), serta pendirian bivak darurat.
                </p>
                <div class="grid grid-cols-2 gap-2 text-xs font-mono text-on-surface-variant">
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Navigasi Darat (Resection)</div>
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Jungle Survival Skills</div>
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Packing Ultralight</div>
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Botani & Zoologi Praktis</div>
                </div>
            </div>
        </div>

        <!-- 2. Panjat Tebing (Rock Climbing) -->
        <div class="bg-surface rounded-2xl border border-outline-variant/40 p-8 shadow-sm hover:shadow-md transition-all flex flex-col justify-between" data-aos="fade-up" data-aos-delay="100">
            <div>
                <div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-2xl">filter_hdr</span>
                </div>
                <h3 class="font-headline text-2xl font-bold text-primary mb-3">2. Panjat Tebing (Rock Climbing)</h3>
                <p class="font-body text-on-surface-variant text-sm leading-relaxed mb-6">
                    Mempelajari pemanjatan tebing alam dan buatan menggunakan teknik modern: lead climbing, top rope, artificial climbing, sistem anchor pengaman mandiri, dan teknik rapelling vertikal.
                </p>
                <div class="grid grid-cols-2 gap-2 text-xs font-mono text-on-surface-variant">
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Lead & Sport Climbing</div>
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Belaying & Anchoring</div>
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Single Rope Technique</div>
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Vertical Rescue</div>
                </div>
            </div>
        </div>

        <!-- 3. Susur Gua (Caving / Speleologi) -->
        <div class="bg-surface rounded-2xl border border-outline-variant/40 p-8 shadow-sm hover:shadow-md transition-all flex flex-col justify-between" data-aos="fade-up" data-aos-delay="200">
            <div>
                <div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-2xl">travel_explore</span>
                </div>
                <h3 class="font-headline text-2xl font-bold text-primary mb-3">3. Susur Gua (Caving / Speleologi)</h3>
                <p class="font-body text-on-surface-variant text-sm leading-relaxed mb-6">
                    Penjelajahan lorong bawah tanah karst secara horizontal maupun vertikal (pitch caving), pemetaan topografi gua (cave mapping), serta studi ekosistem biospeleologi.
                </p>
                <div class="grid grid-cols-2 gap-2 text-xs font-mono text-on-surface-variant">
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Rigging & Pitch Descent</div>
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Cave Topo Mapping</div>
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Karst Conservation</div>
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Underground Hazard Safety</div>
                </div>
            </div>
        </div>

        <!-- 4. Arung Jeram (White Water Rafting) -->
        <div class="bg-surface rounded-2xl border border-outline-variant/40 p-8 shadow-sm hover:shadow-md transition-all flex flex-col justify-between" data-aos="fade-up" data-aos-delay="300">
            <div>
                <div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center mb-6">
                    <span class="material-symbols-outlined text-2xl">kayaking</span>
                </div>
                <h3 class="font-headline text-2xl font-bold text-primary mb-3">4. Arung Jeram (White Water Rafting)</h3>
                <p class="font-body text-on-surface-variant text-sm leading-relaxed mb-6">
                    Penguasaan hidrologi sungai berarus deras (eddies, holes, pillow waves), teknik mendayung kelompok sebagai skipper, serta self-rescue and boat flip recovery.
                </p>
                <div class="grid grid-cols-2 gap-2 text-xs font-mono text-on-surface-variant">
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ River Hydrology Reading</div>
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Skipper Command System</div>
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Swiftwater Rescue</div>
                    <div class="bg-surface-container p-2.5 rounded-lg">✓ Throw Bag Technique</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Safety & Ethics Section (Leave No Trace) -->
<section class="py-20 bg-surface-container-low border-y border-outline-variant/30">
    <div class="max-w-7xl mx-auto px-6 md:px-12">
        <div class="max-w-3xl mx-auto text-center mb-12" data-aos="fade-up">
            <span class="font-mono text-xs text-secondary font-bold uppercase tracking-widest bg-secondary-fixed/40 px-3 py-1 rounded-full">Prinsip & Kode Etik</span>
            <h2 class="font-headline text-3xl font-bold text-primary mt-3 mb-4">Filosofi Keselamatan & Kelestarian</h2>
            <p class="font-body text-on-surface-variant text-base">
                Kegiatan petualangan MAPALAS UNITOMO dilandasi komitmen mutlak terhadap keselamatan anggota dan perlindungan ekosistem alam.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-surface p-6 rounded-xl border border-outline-variant/30" data-aos="fade-up">
                <div class="font-headline text-lg font-bold text-primary mb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary">eco</span>
                    <span>Leave No Trace</span>
                </div>
                <p class="font-body text-sm text-on-surface-variant leading-relaxed">
                    Jangan mengambil apapun selain gambar, jangan meninggalkan apapun selain jejak, jangan membunuh apapun selain waktu.
                </p>
            </div>
            <div class="bg-surface p-6 rounded-xl border border-outline-variant/30" data-aos="fade-up" data-aos-delay="100">
                <div class="font-headline text-lg font-bold text-primary mb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary">health_and_safety</span>
                    <span>Zero Accident</span>
                </div>
                <p class="font-body text-sm text-on-surface-variant leading-relaxed">
                    Setiap ekspedisi wajib memiliki rencana kontinjensi, sertifikasi peralatan UIAA/CE, briefing keselamatan, dan jalur komunikasi darurat.
                </p>
            </div>
            <div class="bg-surface p-6 rounded-xl border border-outline-variant/30" data-aos="fade-up" data-aos-delay="200">
                <div class="font-headline text-lg font-bold text-primary mb-2 flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary">diversity_3</span>
                    <span>Solidaritas Tim</span>
                </div>
                <p class="font-body text-sm text-on-surface-variant leading-relaxed">
                    Keberhasilan ekspedisi diukur saat seluruh anggota tim kembali ke sekretariat dengan selamat, membawa data riset dan persaudaraan yang makin kokoh.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 px-6 md:px-12 max-w-7xl mx-auto text-center" data-aos="fade-up">
    <div class="bg-primary text-on-primary rounded-2xl p-10 md:p-14">
        <h3 class="font-headline text-2xl md:text-4xl font-bold mb-4">Tertarik Menguji Adrenalin di Alam Bebas?</h3>
        <p class="font-body text-primary-fixed-dim text-base max-w-2xl mx-auto mb-8">
            Daftarkan dirimu dalam Diksar MAPALAS UNITOMO dan dapatkan sertifikasi keterampilan kepetualangan resmi.
        </p>
        <a href="{{ route('registration.create') }}" class="bg-secondary hover:bg-secondary/90 text-on-secondary font-bold px-8 py-3.5 rounded-xl transition-transform hover:scale-105 inline-block">
            Gabung Divisi Alam Sekarang
        </a>
    </div>
</section>
@endsection

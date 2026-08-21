@extends('layouts.app')

@section('title', 'Bidang Seni & Organisasi - MAPALAS UNITOMO | Fotografi, Film, Jurnalistik & Manajemen')

@section('content')
<!-- Art & Org Hero Section -->
<section class="relative w-full min-h-[500px] flex items-center justify-center overflow-hidden bg-primary">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-45 mix-blend-luminosity" 
         style="background-image: url('https://lh3.googleusercontent.com/aida/AEtjO1UbK1_2_yY0pHefsVYwZuk97EtGlvAUw63BSWWTMZ2CAOptYT8Nd96VogXycTsdQs-xvPM4w9GC3Afy-LQqeBlSZdSVpuFX3eF0m_Xx6bFJYmeD4XPfa_pEbpycjnATRtU_yczLWn3hxNBSejFh-nVBRfpQK8EgiJjAV23rVQga2zFwAQQLIs8AgLLYv_Ds3BbGEgbgrDb1qQ3xss0M2wpx-GEe91vTPDlCsmVZS-m44Q_L5VKwri9E_w');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-background via-primary/80 to-primary"></div>

    <div class="relative z-10 max-w-5xl mx-auto px-6 md:px-12 text-center py-20">
        <span class="font-mono text-xs text-secondary-container bg-primary-container border border-secondary/30 px-4 py-1.5 rounded-full uppercase tracking-wider mb-6 inline-block" data-aos="fade-down">
            Divisi Seni & Keorganisasian
        </span>
        <h1 class="font-headline text-4xl sm:text-5xl md:text-6xl font-extrabold text-on-primary mb-6" data-aos="fade-up">
            Karya Visual, Narasi Rimba & Kepemimpinan Modern
        </h1>
        <p class="font-body text-base sm:text-lg md:text-xl text-primary-fixed-dim max-w-3xl mx-auto mb-8" data-aos="fade-up" data-aos-delay="100">
            Mengabadikan keagungan alam melalui seni bercerita, foto visual, karya musik, serta menegakkan manajemen organisasi yang profesional dan akuntabel.
        </p>
    </div>
</section>

<!-- Dual Section: Seni vs Organisasi -->
<section class="py-20 px-6 md:px-12 max-w-7xl mx-auto">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Column 1: Bidang Seni -->
        <div class="bg-surface rounded-2xl border border-outline-variant/40 p-8 md:p-10 shadow-sm" data-aos="fade-right">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-14 h-14 rounded-xl bg-secondary text-on-secondary flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl">brush</span>
                </div>
                <div>
                    <span class="font-mono text-xs text-secondary font-bold uppercase">Kreativitas & Estetika</span>
                    <h2 class="font-headline text-2xl md:text-3xl font-bold text-primary">Bidang Seni & Media</h2>
                </div>
            </div>

            <p class="font-body text-on-surface-variant text-sm leading-relaxed mb-8">
                MAPALAS tidak hanya menjelajah, tapi juga merekam denyut kehidupan alam dan menuangkannya ke dalam medium seni bernilai tinggi.
            </p>

            <div class="space-y-6">
                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined">camera</span>
                    </div>
                    <div>
                        <h4 class="font-headline font-bold text-primary text-base">Fotografi Alam Liar & Astrofotografi</h4>
                        <p class="font-body text-xs text-on-surface-variant mt-1">Teknik pencahayaan lanskap alam, satwa liar, long-exposure milky way, dan komposisi visual.</p>
                    </div>
                </div>

                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined">videocam</span>
                    </div>
                    <div>
                        <h4 class="font-headline font-bold text-primary text-base">Film Dokumenter & Sinematografi</h4>
                        <p class="font-body text-xs text-on-surface-variant mt-1">Produksi video dokumenter perjalanan, storyboard ekspedisi, editing video, dan storytelling audio-visual.</p>
                    </div>
                </div>

                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined">menu_book</span>
                    </div>
                    <div>
                        <h4 class="font-headline font-bold text-primary text-base">Jurnalistik Rimba & Catatan Perjalanan</h4>
                        <p class="font-body text-xs text-on-surface-variant mt-1">Penerbitan buletin berkala, esai lingkungan hidup, peliputan ekspedisi lapangan, dan publikasi media cetak/daring.</p>
                    </div>
                </div>

                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined">music_note</span>
                    </div>
                    <div>
                        <h4 class="font-headline font-bold text-primary text-base">Musik & Apresiasi Sastra Alam</h4>
                        <p class="font-body text-xs text-on-surface-variant mt-1">Lagu balada rimba, pembacaan puisi alam di tenda perkemahan, dan festival seni mahasiswa pecinta alam.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Column 2: Bidang Organisasi -->
        <div class="bg-surface rounded-2xl border border-outline-variant/40 p-8 md:p-10 shadow-sm" data-aos="fade-left">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-14 h-14 rounded-xl bg-primary text-on-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-3xl">hub</span>
                </div>
                <div>
                    <span class="font-mono text-xs text-secondary font-bold uppercase">Manajemen & Kepemimpinan</span>
                    <h2 class="font-headline text-2xl md:text-3xl font-bold text-primary">Bidang Keorganisasian</h2>
                </div>
            </div>

            <p class="font-body text-on-surface-variant text-sm leading-relaxed mb-8">
                Tulang punggung stabilitas, kepengurusan, dan kesinambungan program kerja MAPALAS UNITOMO dari generasi ke generasi.
            </p>

            <div class="space-y-6">
                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined">inventory_2</span>
                    </div>
                    <div>
                        <h4 class="font-headline font-bold text-primary text-base">Logistik & Manajemen Perlengkapan</h4>
                        <p class="font-body text-xs text-on-surface-variant mt-1">Pemeliharaan inventaris gear teknis berstandar UIAA, audit berkala kelayakan tali, karabiner, dan tenda.</p>
                    </div>
                </div>

                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined">e911_emergency</span>
                    </div>
                    <div>
                        <h4 class="font-headline font-bold text-primary text-base">Search and Rescue (SAR) & Tanggap Bencana</h4>
                        <p class="font-body text-xs text-on-surface-variant mt-1">Koordinasi regu penyelamat darurat, pelatihan Medical First Responder (MFR), dan relawan kemanusiaan bencana alam.</p>
                    </div>
                </div>

                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined">badge</span>
                    </div>
                    <div>
                        <h4 class="font-headline font-bold text-primary text-base">Pengembangan SDM & Kaderisasi</h4>
                        <p class="font-body text-xs text-on-surface-variant mt-1">Pelaksanaan Pendidikan Dasar (DIKSAR), evaluasi jenjang anggota muda ke anggota penuh, serta coaching kepemimpinan.</p>
                    </div>
                </div>

                <div class="flex gap-4 items-start">
                    <div class="w-10 h-10 rounded-lg bg-surface-container flex items-center justify-center flex-shrink-0 text-primary">
                        <span class="material-symbols-outlined">handshake</span>
                    </div>
                    <div>
                        <h4 class="font-headline font-bold text-primary text-base">Humas, Advokasi & Jaringan Alumni</h4>
                        <p class="font-body text-xs text-on-surface-variant mt-1">Menjalin sinergi dengan rektorat Unitomo, forum komunikasi pecinta alam se-Indonesia, dan ikatan alumni MAPALAS.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Organization Structure Highlight -->
<section class="py-20 bg-surface-container-low border-y border-outline-variant/30">
    <div class="max-w-7xl mx-auto px-6 md:px-12 text-center" data-aos="fade-up">
        <span class="font-mono text-xs text-secondary font-bold uppercase tracking-widest bg-secondary-fixed/40 px-3 py-1 rounded-full">Struktur Kepengurusan</span>
        <h2 class="font-headline text-3xl font-bold text-primary mt-3 mb-10">Bagan Tata Kelola MAPALAS UNITOMO</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6 text-left">
            <div class="bg-surface p-6 rounded-xl border border-outline-variant/30 shadow-sm">
                <div class="font-mono text-xs text-secondary font-bold uppercase mb-1">Pimpinan Utama</div>
                <h4 class="font-headline text-lg font-bold text-primary mb-2">Ketua Umum & Wakil</h4>
                <p class="font-body text-xs text-on-surface-variant">Penanggung jawab tertinggi seluruh kebijakan internal, eksternal, dan arah strategis organisasi.</p>
            </div>
            <div class="bg-surface p-6 rounded-xl border border-outline-variant/30 shadow-sm">
                <div class="font-mono text-xs text-secondary font-bold uppercase mb-1">Administrasi & Finansial</div>
                <h4 class="font-headline text-lg font-bold text-primary mb-2">Sekretaris & Bendahara</h4>
                <p class="font-body text-xs text-on-surface-variant">Pengelolaan surat-menyurat resmi, arsip dokumen ekspedisi, dan akuntabilitas keuangan organisasi.</p>
            </div>
            <div class="bg-surface p-6 rounded-xl border border-outline-variant/30 shadow-sm">
                <div class="font-mono text-xs text-secondary font-bold uppercase mb-1">Operasional Lapangan</div>
                <h4 class="font-headline text-lg font-bold text-primary mb-2">Kepala Divisi Operasional</h4>
                <p class="font-body text-xs text-on-surface-variant">Mengkoordinir sub-divisi Gunung Hutan, Tebing, Gua, Rafting, Seni, dan unit SAR.</p>
            </div>
            <div class="bg-surface p-6 rounded-xl border border-outline-variant/30 shadow-sm">
                <div class="font-mono text-xs text-secondary font-bold uppercase mb-1">Litbang & Kaderisasi</div>
                <h4 class="font-headline text-lg font-bold text-primary mb-2">Divisi Litbang & Diklat</h4>
                <p class="font-body text-xs text-on-surface-variant">Penyusun kurikulum materi kepecintaalaman, riset lingkungan hidup, dan pembinaan anggota baru.</p>
            </div>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="py-20 px-6 md:px-12 max-w-7xl mx-auto text-center" data-aos="fade-up">
    <div class="bg-primary text-on-primary rounded-2xl p-10 md:p-14">
        <h3 class="font-headline text-2xl md:text-4xl font-bold mb-4">Ingin Mengasah Bakat Kreatif dan Kepemimpinanmu?</h3>
        <p class="font-body text-primary-fixed-dim text-base max-w-2xl mx-auto mb-8">
            Pilihlah divisi minat Seni atau Keorganisasian pada formulir pendaftaran anggota baru dan wujudkan karyamu.
        </p>
        <a href="{{ route('registration.create') }}" class="bg-secondary hover:bg-secondary/90 text-on-secondary font-bold px-8 py-3.5 rounded-xl transition-transform hover:scale-105 inline-block">
            Daftar Sekarang
        </a>
    </div>
</section>
@endsection

@extends('layouts.app')

@section('title', 'Pendaftaran Anggota Baru - MAPALAS UNITOMO | Open Recruitment Diksar')

@section('content')
<!-- Hero Section -->
<section class="relative w-full min-h-[460px] flex items-center justify-center overflow-hidden bg-primary">
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat opacity-40 mix-blend-luminosity" 
         style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuC7i3Whi_DTU9RlNtNR7v3Vdi4uJztGtIvdaDlhFJhB2M4A6iBsEeqZ0wE1VKNmCeki6l8ZgNC1R0icLeoJY9q6-5QbluzN4Rhb2HFuYIALJ_YKkEn7GhjFXU1TNYyRSsJLashzXv6YkS64eESInvqDhIHs60LhgljN8aRFwG_sTPt3ZBTzjITTjREkdwKmcSptg2ZvlH_l5BPbFij-BXU6ogXlEDw0wW42NTAHGeisxeCdjApnwzQ');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-t from-background via-primary/80 to-primary"></div>

    <div class="relative z-10 max-w-5xl mx-auto px-6 md:px-12 text-center py-16">
        <span class="font-mono text-xs text-secondary-container bg-primary-container border border-secondary/30 px-4 py-1.5 rounded-full uppercase tracking-wider mb-6 inline-block" data-aos="fade-down">
            Penerimaan Anggota Baru (PAB)
        </span>
        <h1 class="font-headline text-3xl sm:text-5xl md:text-6xl font-extrabold text-on-primary mb-4" data-aos="fade-up">
            Jadilah Bagian dari Keluarga Besar Mapalas Unitomo
        </h1>
        <p class="font-body text-base sm:text-lg text-primary-fixed-dim max-w-2xl mx-auto" data-aos="fade-up" data-aos-delay="100">
            Expeditionary Professionalism. Temukan batasanmu, kembangkan potensimu, dan jalin persaudaraan tanpa batas di alam terbuka maupun dunia seni.
        </p>
    </div>
</section>

<!-- Form & Info Split Section -->
<section class="py-20 px-6 md:px-12 max-w-7xl mx-auto texture-overlay">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        <!-- Info Sidebar (Left) -->
        <div class="lg:col-span-4 space-y-10" data-aos="fade-right">
            <!-- Persyaratan -->
            <div class="bg-surface p-8 rounded-2xl border border-outline-variant/40 shadow-sm">
                <h2 class="font-headline text-2xl font-bold text-primary mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary">assignment</span>
                    <span>Persyaratan</span>
                </h2>
                <ul class="space-y-4 font-body text-sm text-on-surface-variant">
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary-container text-xl mt-0.5">check_circle</span>
                        <span>Mahasiswa aktif Universitas Dr. Soetomo (Unitomo) maksimal semester 3.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary-container text-xl mt-0.5">check_circle</span>
                        <span>Sehat jasmani dan rohani (melampirkan surat sehat saat wawancara).</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary-container text-xl mt-0.5">check_circle</span>
                        <span>Memiliki minat tinggi pada kegiatan alam bebas, seni, atau keorganisasian.</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-primary-container text-xl mt-0.5">check_circle</span>
                        <span>Berkomitmen mengikuti seluruh rangkaian pendidikan dasar.</span>
                    </li>
                </ul>
            </div>

            <!-- Alur Seleksi -->
            <div class="bg-surface p-8 rounded-2xl border border-outline-variant/40 shadow-sm">
                <h2 class="font-headline text-2xl font-bold text-primary mb-6 flex items-center gap-2">
                    <span class="material-symbols-outlined text-secondary">timeline</span>
                    <span>Alur Seleksi</span>
                </h2>
                <div class="relative border-l-2 border-primary-fixed ml-3 space-y-6 pb-2">
                    <div class="relative pl-6">
                        <div class="absolute w-3.5 h-3.5 bg-secondary rounded-full -left-[8px] top-1.5 border-2 border-background"></div>
                        <h4 class="font-headline font-bold text-primary text-sm">1. Pendaftaran Online</h4>
                        <p class="font-body text-xs text-on-surface-variant mt-1">Mengisi formulir registrasi di halaman ini.</p>
                    </div>
                    <div class="relative pl-6">
                        <div class="absolute w-3.5 h-3.5 bg-primary-container rounded-full -left-[8px] top-1.5 border-2 border-background"></div>
                        <h4 class="font-headline font-bold text-primary text-sm">2. Sesi Wawancara</h4>
                        <p class="font-body text-xs text-on-surface-variant mt-1">Pengenalan & pendalaman motivasi di Sekretariat.</p>
                    </div>
                    <div class="relative pl-6">
                        <div class="absolute w-3.5 h-3.5 bg-primary-container rounded-full -left-[8px] top-1.5 border-2 border-background"></div>
                        <h4 class="font-headline font-bold text-primary text-sm">3. Pra-Pendidikan</h4>
                        <p class="font-body text-xs text-on-surface-variant mt-1">Latihan fisik berkala dan materi pembekalan ruang.</p>
                    </div>
                    <div class="relative pl-6">
                        <div class="absolute w-3.5 h-3.5 bg-primary-container rounded-full -left-[8px] top-1.5 border-2 border-background"></div>
                        <h4 class="font-headline font-bold text-primary text-sm">4. Pendidikan Dasar (DIKSAR)</h4>
                        <p class="font-body text-xs text-on-surface-variant mt-1">Aplikasi materi lapangan di kawasan alam terbuka.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registration Form (Right) -->
        <div class="lg:col-span-8" data-aos="fade-left">
            <div class="bg-surface border border-outline-variant/50 rounded-2xl p-8 md:p-12 shadow-sm relative overflow-hidden">
                <div class="absolute top-0 right-0 w-64 h-64 bg-primary-fixed/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2 pointer-events-none"></div>

                <h2 class="font-headline text-2xl md:text-3xl font-bold text-primary mb-2">Formulir Pendaftaran Calon Anggota</h2>
                <p class="font-body text-on-surface-variant text-sm mb-8">Lengkapi data diri Anda di bawah ini dengan sebenar-benarnya untuk proses verifikasi panitia.</p>

                <form action="{{ route('registration.store') }}" method="POST" class="space-y-6 relative z-10">
                    @csrf

                    <!-- Nama Lengkap & NIM -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block font-mono text-xs font-bold text-on-surface mb-2 uppercase" for="fullName">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="fullName" 
                                   name="fullName" 
                                   value="{{ old('fullName') }}" 
                                   placeholder="Sesuai KTP / KTM" 
                                   required 
                                   class="w-full bg-surface-lowest border border-outline-variant rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                            @error('fullName')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-mono text-xs font-bold text-on-surface mb-2 uppercase" for="nim">
                                NIM (Nomor Induk Mahasiswa) <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="nim" 
                                   name="nim" 
                                   value="{{ old('nim') }}" 
                                   placeholder="Contoh: 2024110012" 
                                   required 
                                   class="w-full bg-surface-lowest border border-outline-variant rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                            @error('nim')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Fakultas/Prodi & Nomor WhatsApp -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block font-mono text-xs font-bold text-on-surface mb-2 uppercase" for="major">
                                Fakultas / Program Studi <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="major" 
                                   name="major" 
                                   value="{{ old('major') }}" 
                                   placeholder="Cth: Fakultas Ilmu Komunikasi" 
                                   required 
                                   class="w-full bg-surface-lowest border border-outline-variant rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                            @error('major')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-mono text-xs font-bold text-on-surface mb-2 uppercase" for="phone">
                                Nomor WhatsApp Aktif <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone') }}" 
                                   placeholder="081234567890" 
                                   required 
                                   class="w-full bg-surface-lowest border border-outline-variant rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all">
                            @error('phone')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Divisi Minat Utama -->
                    <div class="pt-2">
                        <label class="block font-mono text-xs font-bold text-on-surface mb-3 uppercase">
                            Divisi Minat Utama (Pilih 1) <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <label class="cursor-pointer relative">
                                <input type="radio" name="interest" value="nature" class="peer sr-only" {{ old('interest', 'nature') == 'nature' ? 'checked' : '' }}>
                                <div class="rounded-xl border border-outline-variant p-5 hover:bg-surface-container transition-all peer-checked:border-secondary peer-checked:bg-secondary-fixed/20 peer-checked:ring-2 peer-checked:ring-secondary">
                                    <span class="material-symbols-outlined text-primary mb-2 text-2xl">landscape</span>
                                    <h4 class="font-headline font-bold text-primary text-base">Divisi Alam</h4>
                                    <p class="font-body text-xs text-on-surface-variant mt-1">Gunung Hutan, Rock Climbing, Caving, Arung Jeram</p>
                                </div>
                            </label>

                            <label class="cursor-pointer relative">
                                <input type="radio" name="interest" value="art" class="peer sr-only" {{ old('interest') == 'art' ? 'checked' : '' }}>
                                <div class="rounded-xl border border-outline-variant p-5 hover:bg-surface-container transition-all peer-checked:border-secondary peer-checked:bg-secondary-fixed/20 peer-checked:ring-2 peer-checked:ring-secondary">
                                    <span class="material-symbols-outlined text-primary mb-2 text-2xl">palette</span>
                                    <h4 class="font-headline font-bold text-primary text-base">Divisi Seni</h4>
                                    <p class="font-body text-xs text-on-surface-variant mt-1">Fotografi, Film Dokumenter, Jurnalistik, Musik Rimba</p>
                                </div>
                            </label>

                            <label class="cursor-pointer relative">
                                <input type="radio" name="interest" value="organization" class="peer sr-only" {{ old('interest') == 'organization' ? 'checked' : '' }}>
                                <div class="rounded-xl border border-outline-variant p-5 hover:bg-surface-container transition-all peer-checked:border-secondary peer-checked:bg-secondary-fixed/20 peer-checked:ring-2 peer-checked:ring-secondary">
                                    <span class="material-symbols-outlined text-primary mb-2 text-2xl">groups</span>
                                    <h4 class="font-headline font-bold text-primary text-base">Divisi Organisasi</h4>
                                    <p class="font-body text-xs text-on-surface-variant mt-1">Manajemen Ekspedisi, SAR, Humas & Kepemimpinan</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    <!-- Motivasi -->
                    <div class="pt-2">
                        <label class="block font-mono text-xs font-bold text-on-surface mb-2 uppercase" for="motivation">
                            Motivasi Bergabung & Pengalaman Organisasi <span class="text-red-500">*</span>
                        </label>
                        <textarea id="motivation" 
                                  name="motivation" 
                                  rows="4" 
                                  required 
                                  placeholder="Ceritakan secara singkat alasan Anda ingin bergabung dengan MAPALAS UNITOMO dan apa yang ingin Anda pelajari..." 
                                  class="w-full bg-surface-lowest border border-outline-variant rounded-xl p-4 text-sm focus:outline-none focus:ring-2 focus:ring-secondary focus:border-secondary transition-all resize-none">{{ old('motivation') }}</textarea>
                        @error('motivation')
                            <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-4">
                        <button type="submit" class="w-full sm:w-auto bg-secondary hover:bg-secondary/90 text-on-secondary font-bold px-10 py-4 rounded-xl shadow-md hover:scale-[1.02] transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined">send</span>
                            <span>Kirim Formulir Pendaftaran</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Secretariat Contact Info -->
<section class="py-16 bg-surface-container-low border-t border-outline-variant/30">
    <div class="max-w-7xl mx-auto px-6 md:px-12 text-center" data-aos="fade-up">
        <span class="material-symbols-outlined text-4xl text-primary mb-3">location_on</span>
        <h3 class="font-headline text-2xl md:text-3xl font-bold text-primary mb-3">Pusat Informasi & Sekretariat</h3>
        <p class="font-body text-sm text-on-surface-variant max-w-xl mx-auto mb-8">
            Ingin bertanya lebih lanjut atau mendaftar langsung secara offline? Silakan kunjungi markas kami di kampus.
        </p>

        <div class="inline-flex flex-col md:flex-row gap-8 text-left bg-surface p-8 rounded-2xl border border-outline-variant/40 shadow-sm">
            <div>
                <h4 class="font-mono font-bold text-primary mb-2 text-xs uppercase tracking-wider">Alamat Sekretariat</h4>
                <p class="font-body text-sm text-on-surface-variant">Gedung UKM Universitas Dr. Soetomo<br/>Jl. Semolowaru No.84, Sukolilo, Surabaya</p>
            </div>
            <div class="hidden md:block w-px bg-outline-variant/50"></div>
            <div>
                <h4 class="font-mono font-bold text-primary mb-2 text-xs uppercase tracking-wider">Narahubung (WhatsApp)</h4>
                <p class="font-body text-sm text-on-surface-variant">Rimba: 0812-3456-7890<br/>Senja: 0898-7654-3210</p>
            </div>
        </div>
    </div>
</section>
@endsection

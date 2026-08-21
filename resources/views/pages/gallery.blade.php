@extends('layouts.app')

@section('title', 'Galeri & Dokumentasi Ekspedisi - MAPALAS UNITOMO')

@section('content')
<!-- Gallery Header -->
<section class="py-16 bg-primary text-on-primary">
    <div class="max-w-7xl mx-auto px-6 md:px-12 text-center">
        <span class="font-mono text-xs text-secondary-container bg-primary-container border border-secondary/30 px-4 py-1.5 rounded-full uppercase tracking-wider mb-4 inline-block">
            Arsip Visual
        </span>
        <h1 class="font-headline text-3xl sm:text-5xl font-extrabold mb-4">Galeri & Dokumentasi Ekspedisi</h1>
        <p class="font-body text-base text-primary-fixed-dim max-w-2xl mx-auto">
            Kumpulan rekam jejak petualangan alam terbuka, karya fotografi seni, aksi konservasi, dan kegiatan diklat MAPALAS UNITOMO.
        </p>
    </div>
</section>

<!-- Gallery Filter & Grid -->
<section class="py-16 px-6 md:px-12 max-w-7xl mx-auto">
    <!-- Filter Tabs -->
    <div class="flex flex-wrap items-center justify-center gap-3 mb-12 font-mono text-xs md:text-sm">
        <a href="{{ route('gallery.index') }}" 
           class="px-5 py-2.5 rounded-xl border transition-all {{ empty($category) ? 'bg-primary text-on-primary border-primary font-bold shadow-md' : 'bg-surface text-on-surface-variant border-outline-variant hover:border-primary' }}">
            Semua Foto
        </a>
        <a href="{{ route('gallery.index', ['category' => 'alam']) }}" 
           class="px-5 py-2.5 rounded-xl border transition-all {{ $category === 'alam' ? 'bg-primary text-on-primary border-primary font-bold shadow-md' : 'bg-surface text-on-surface-variant border-outline-variant hover:border-primary' }}">
            Divisi Alam
        </a>
        <a href="{{ route('gallery.index', ['category' => 'seni']) }}" 
           class="px-5 py-2.5 rounded-xl border transition-all {{ $category === 'seni' ? 'bg-primary text-on-primary border-primary font-bold shadow-md' : 'bg-surface text-on-surface-variant border-outline-variant hover:border-primary' }}">
            Divisi Seni
        </a>
        <a href="{{ route('gallery.index', ['category' => 'organisasi']) }}" 
           class="px-5 py-2.5 rounded-xl border transition-all {{ $category === 'organisasi' ? 'bg-primary text-on-primary border-primary font-bold shadow-md' : 'bg-surface text-on-surface-variant border-outline-variant hover:border-primary' }}">
            Keorganisasian
        </a>
        <a href="{{ route('gallery.index', ['category' => 'diksar']) }}" 
           class="px-5 py-2.5 rounded-xl border transition-all {{ $category === 'diksar' ? 'bg-primary text-on-primary border-primary font-bold shadow-md' : 'bg-surface text-on-surface-variant border-outline-variant hover:border-primary' }}">
            DIKSAR
        </a>
    </div>

    <!-- Gallery Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
        @forelse($galleries as $item)
            <div class="bg-surface rounded-2xl overflow-hidden border border-outline-variant/40 shadow-sm group hover:-translate-y-1 hover:shadow-xl transition-all duration-300 flex flex-col justify-between" data-aos="fade-up">
                <div>
                    <div class="h-64 overflow-hidden relative bg-surface-container">
                        <img src="{{ Str::startsWith($item->image_path, 'http') ? $item->image_path : asset('storage/' . $item->image_path) }}" 
                             alt="{{ $item->title }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <span class="absolute top-3 left-3 bg-primary/90 text-on-primary font-mono text-[10px] uppercase font-bold px-3 py-1 rounded-md backdrop-blur-sm shadow">
                            {{ $item->category }}
                        </span>
                        @if($item->event_date)
                            <span class="absolute bottom-3 right-3 bg-black/60 text-white font-mono text-[10px] px-2.5 py-1 rounded-md backdrop-blur-sm">
                                {{ $item->event_date->format('d M Y') }}
                            </span>
                        @endif
                    </div>
                    <div class="p-6">
                        <h3 class="font-headline text-lg font-bold text-primary mb-2">{{ $item->title }}</h3>
                        <p class="font-body text-xs text-on-surface-variant leading-relaxed">{{ $item->caption }}</p>
                    </div>
                </div>
            </div>
        @empty
            <!-- Fallback sample gallery if no records in DB yet -->
            <div class="col-span-full text-center py-16 bg-surface rounded-2xl border border-outline-variant/30">
                <span class="material-symbols-outlined text-5xl text-outline mb-3">photo_library</span>
                <h3 class="font-headline text-xl font-bold text-primary mb-2">Belum ada foto dalam kategori ini</h3>
                <p class="font-body text-sm text-on-surface-variant max-w-md mx-auto mb-6">Dokumentasi baru akan segera diunggah oleh pengurus melalui portal admin.</p>
                <a href="{{ route('gallery.index') }}" class="font-mono text-xs text-secondary font-bold hover:underline">Tampilkan Semua Foto</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-12">
        {{ $galleries->links() }}
    </div>
</section>
@endsection

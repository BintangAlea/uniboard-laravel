@extends('layouts.public')

@section('title', ($showHero ? 'Beranda' : 'Pengumuman') . ' – UniBoard')

@section('hero')
    @if ($showHero)
        <section class="ub-hero py-5">
            <div class="container py-lg-4">
                <div class="row align-items-center g-4">
                    <div class="col-lg-7">
                        <div class="ub-hero-pill d-inline-flex align-items-center gap-2 rounded-pill px-3 py-1 mb-3">
                            <i class="bi bi-dot fs-4 lh-1"></i>
                            <span class="fw-semibold">KANAL RESMI INFORMASI AKADEMIK</span>
                        </div>
                        <h1 class="display-5 fw-bold mb-3" style="letter-spacing: -0.03em;">
                            Semua kabar kampus,<br>
                            <span class="ub-hero-accent">dalam satu ruang.</span>
                        </h1>
                        <p class="text-white text-opacity-75 mb-4" style="max-width: 38rem;">
                            Temukan pengumuman akademik, peluang beasiswa, agenda kegiatan, dan dokumen resmi kampus dengan cepat dan aman.
                        </p>

                        <form action="{{ route('home') }}" method="GET" class="mb-3" role="search">
                            @if ($categorySlug !== '')
                                <input type="hidden" name="category" value="{{ $categorySlug }}">
                            @endif
                            <div class="input-group" style="max-width: 36rem;">
                                <span class="input-group-text bg-white border-0 ps-3" style="border-radius: 12px 0 0 12px;">
                                    <i class="bi bi-search text-secondary"></i>
                                </span>
                                <input type="text" name="q" value="{{ $keyword }}" class="form-control ub-search border-0"
                                    placeholder="Cari judul atau informasi..." aria-label="Cari judul atau informasi">
                            </div>
                        </form>

                        <div class="d-flex flex-wrap gap-3 small text-white text-opacity-75">
                            <span><i class="bi bi-shield-check me-1"></i> Dokumen terproteksi</span>
                            <span><i class="bi bi-bell me-1"></i> Info terkini</span>
                            <span><i class="bi bi-grid me-1"></i> Terkategori rapi</span>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="ub-headline-glass p-4 p-lg-5 text-center" style="border-style: dashed;">
                            @if ($headline)
                                <div class="text-start">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="badge rounded-pill text-bg-light text-primary">
                                            {{ $headline->Category?->name ?? 'Tanpa Kategori' }}
                                        </span>
                                        <span class="small text-white text-opacity-75">
                                            {{ $headline->published_at?->locale('id')->translatedFormat('d M Y') }}
                                        </span>
                                    </div>
                                    <h2 class="h4 fw-bold text-white mb-2">{{ $headline->title }}</h2>
                                    <p class="small text-white text-opacity-75 mb-3">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($headline->content), 140) }}
                                    </p>
                                    @if ($headline->attachment_path)
                                        <div class="small text-info mb-3">
                                            <i class="bi bi-paperclip me-1"></i> Ada Lampiran Resmi
                                        </div>
                                    @endif
                                    <a href="{{ route('posts.public.show', $headline->slug) }}" class="btn btn-light rounded-pill px-4 fw-semibold">
                                        Baca pengumuman
                                    </a>
                                </div>
                            @else
                                <div class="py-4">
                                    <i class="bi bi-bell text-white text-opacity-75 fs-2"></i>
                                    <h2 class="h5 fw-bold text-white mt-3 mb-2">Belum ada pengumuman</h2>
                                    <p class="small text-white text-opacity-75 mb-0">
                                        Konten yang diterbitkan dari CMS akan tampil di sini.
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
@endsection

@section('konten')
    @php
        $listRoute = request()->routeIs('posts.public.index') ? 'posts.public.index' : 'home';
    @endphp

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route($listRoute, array_filter(['category' => 'semua', 'q' => $keyword ?: null])) }}"
            class="ub-cat-pill {{ $categorySlug === '' ? 'active' : '' }}">
            Semua
            <span class="ub-count">{{ $totalPublished }}</span>
        </a>
        @foreach ($categories as $category)
            <a href="{{ route($listRoute, array_filter(['category' => $category->slug, 'q' => $keyword ?: null])) }}"
                class="ub-cat-pill {{ $categorySlug === $category->slug ? 'active' : '' }}">
                {{ $category->name }}
                <span class="ub-count">{{ $category->posts_count }}</span>
            </a>
        @endforeach
    </div>

    <form action="{{ route('preferences.save') }}" method="POST" class="d-flex flex-wrap align-items-end gap-2 mb-4">
        @csrf
        <div>
            <label for="per_page" class="form-label small mb-1">Jumlah berita per halaman</label>
            <select id="per_page" name="per_page" class="form-select form-select-sm">
                @foreach ([6, 9, 12] as $pageSize)
                    <option value="{{ $pageSize }}" @selected($pref['per_page'] === $pageSize)>{{ $pageSize }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-sm btn-outline-primary">Simpan preferensi</button>
    </form>

    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div>
            <div class="text-uppercase fw-bold text-primary" style="font-size: 0.72rem; letter-spacing: 0.08em;">
                Pembaruan Kampus
            </div>
            <h2 class="fw-bold mb-0">{{ $showHero ? 'Pengumuman terbaru' : 'Semua pengumuman' }}</h2>
        </div>
        <div class="text-muted small">{{ $posts->total() }} informasi ditemukan</div>
    </div>

    @if (! $showHero)
        <form action="{{ route('posts.public.index') }}" method="GET" class="mb-4" role="search">
            @if ($categorySlug !== '')
                <input type="hidden" name="category" value="{{ $categorySlug }}">
            @endif
            <div class="input-group" style="max-width: 28rem;">
                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                <input type="text" name="q" value="{{ $keyword }}" class="form-control" placeholder="Cari judul atau informasi...">
                <button class="btn ub-btn-navy" type="submit">Cari</button>
            </div>
        </form>
    @endif

    @if ($posts->count() === 0)
        <div class="ub-empty d-flex flex-column align-items-center justify-content-center text-center px-3 py-5">
            <i class="bi bi-search text-secondary" style="font-size: 2rem;"></i>
            <h3 class="h5 fw-bold mt-3 mb-2">Informasi tidak ditemukan</h3>
            <p class="text-muted mb-0">Coba kata kunci lain atau pilih kategori berbeda.</p>
        </div>
    @else
        <div class="row g-4">
            @foreach ($posts as $post)
                <div class="col-md-6 col-xl-4">
                    <article class="ub-card h-100 overflow-hidden d-flex flex-column">
                        @if ($post->thumbnail_path)
                            <img src="{{ asset('storage/' . $post->thumbnail_path) }}" alt="Thumbnail {{ $post->title }}"
                                class="w-100" style="height: 180px; object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light" style="height: 140px;">
                                <i class="bi bi-newspaper text-secondary" style="font-size: 2rem;"></i>
                            </div>
                        @endif
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                <span class="badge rounded-pill text-bg-primary-subtle text-primary">
                                    {{ $post->Category?->name ?? 'Tanpa Kategori' }}
                                </span>
                                <span class="small text-muted">
                                    {{ $post->published_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                </span>
                            </div>
                            <h3 class="h5 fw-bold mb-2">
                                <a href="{{ route('posts.public.show', $post->slug) }}" class="text-decoration-none text-dark">
                                    {{ $post->title }}
                                </a>
                            </h3>
                            <p class="text-muted small mb-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 140) }}
                            </p>
                            <div class="mt-auto d-flex justify-content-between align-items-center">
                                @if ($post->attachment_path)
                                    <span class="badge rounded-pill text-bg-success-subtle text-success border border-success-subtle">
                                        <i class="bi bi-paperclip me-1"></i> Ada Lampiran Resmi
                                    </span>
                                @else
                                    <span></span>
                                @endif
                                <a href="{{ route('posts.public.show', $post->slug) }}" class="small fw-semibold text-decoration-none">
                                    Baca <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $posts->links() }}
        </div>
    @endif
@endsection

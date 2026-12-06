@extends('layouts.public')

@section('title', $post->title . ' – UniBoard')

@section('konten')
    <div class="mb-3">
        <a href="{{ route('home') }}" class="small text-decoration-none text-muted">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke beranda
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <article class="ub-card p-4 p-lg-5">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <span class="badge rounded-pill text-bg-primary-subtle text-primary">
                        {{ $post->Category?->name ?? 'Tanpa Kategori' }}
                    </span>
                    <span class="small text-muted">
                        <i class="bi bi-calendar3 me-1"></i>
                        {{ $post->published_at?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                    </span>
                    <span class="small text-muted">
                        <i class="bi bi-person me-1"></i>
                        {{ $post->Author?->name ?? 'Biro Akademik' }}
                    </span>
                </div>

                <h1 class="fw-bold mb-4" style="letter-spacing: -0.02em;">{{ $post->title }}</h1>

                @if ($post->thumbnail_path)
                    <img src="{{ asset('storage/' . $post->thumbnail_path) }}" alt="Thumbnail {{ $post->title }}"
                        class="img-fluid rounded-4 mb-4 w-100" style="max-height: 420px; object-fit: cover;">
                @endif

                <div class="article-body text-body" style="white-space: pre-wrap;">{{ $post->content }}</div>
            </article>
        </div>

        <div class="col-lg-4">
            @if ($post->attachment_path)
                <div class="ub-card p-4 mb-3 border-primary border-opacity-25">
                    <div class="text-uppercase fw-bold text-primary mb-2" style="font-size: 0.72rem; letter-spacing: 0.08em;">
                        Lampiran Berkas Resmi
                    </div>
                    <div class="d-flex align-items-start gap-2 mb-3">
                        <i class="bi bi-file-earmark-lock fs-4 text-primary"></i>
                        <div>
                            <div class="fw-semibold">{{ $post->attachment_original_name ?? 'Berkas resmi' }}</div>
                            <div class="small text-muted">Berkas disimpan di penyimpanan privat dan hanya dapat diunduh lewat tombol ini.</div>
                        </div>
                    </div>
                    <a href="{{ route('posts.public.download', $post->slug) }}" class="btn ub-btn-navy w-100 rounded-3">
                        <i class="bi bi-download me-1"></i> Unduh Berkas
                    </a>
                </div>
            @endif

            <div class="ub-card p-4 mb-3">
                <div class="fw-bold mb-1">Ukuran huruf bacaan</div>
                <p class="small text-muted">Preferensi disimpan di cookie dan tetap aktif saat Anda berpindah halaman.</p>
                <form action="{{ route('preferences.save') }}" method="POST" class="d-flex gap-2">
                    @csrf
                    <input type="hidden" name="font_size" value="{{ request()->cookie('uniboard_font_size', 'normal') === 'besar' ? 'normal' : 'besar' }}">
                    <button type="submit" class="btn btn-outline-secondary rounded-pill">
                        <i class="bi bi-fonts me-1"></i>
                        {{ request()->cookie('uniboard_font_size', 'normal') === 'besar' ? 'Kembali ke normal' : 'Perbesar huruf' }}
                    </button>
                </form>
            </div>

            @if ($relatedPosts->isNotEmpty())
                <div class="ub-card p-4">
                    <div class="fw-bold mb-3">Pengumuman terkait</div>
                    <ul class="list-unstyled mb-0 d-flex flex-column gap-3">
                        @foreach ($relatedPosts as $related)
                            <li>
                                <a href="{{ route('posts.public.show', $related->slug) }}" class="text-decoration-none fw-semibold">
                                    {{ $related->title }}
                                </a>
                                <div class="small text-muted">{{ $related->Category?->name ?? 'Tanpa Kategori' }}</div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
@endsection

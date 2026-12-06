@extends('layouts.admin')

@section('title', 'Dashboard Admin – UniBoard')
@section('page-title', 'Dashboard')

@section('konten')
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-muted small">Pengumuman terbit</div>
                <div class="fs-3 fw-bold">{{ $totalPublishedPosts }}</div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-muted small">Draft aktif</div>
                <div class="fs-3 fw-bold">{{ $totalDraftPosts }}</div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-muted small">Berita di Trash</div>
                <div class="fs-3 fw-bold">{{ $totalTrashedPosts }}</div>
            </div></div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100"><div class="card-body">
                <div class="text-muted small">Antrean menunggu</div>
                <div class="fs-3 fw-bold">{{ $pendingJobsCount }}</div>
            </div></div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body">
            <div class="text-muted small">Total berita aktif</div><div class="h4 mb-0">{{ $totalActivePosts }}</div>
        </div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body">
            <div class="text-muted small">Kategori aktif</div><div class="h4 mb-0">{{ $totalCategories }}</div>
        </div></div></div>
        <div class="col-md-4"><div class="card border-0 shadow-sm"><div class="card-body">
            <div class="text-muted small">Mahasiswa terdaftar</div><div class="h4 mb-0">{{ $totalStudents }}</div>
        </div></div></div>
    </div>

    <section class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">Pengumuman terbaru</h2>
            <a href="{{ route('admin.posts.index') }}" class="btn btn-sm btn-primary">Kelola berita</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Dibuat</th></tr></thead>
                <tbody>
                    @forelse ($latestPosts as $post)
                        <tr>
                            <td><a href="{{ route('admin.posts.edit', $post->id) }}">{{ $post->title }}</a></td>
                            <td>{{ $post->Category?->name ?? 'Tanpa kategori' }}</td>
                            <td><span class="badge {{ $post->is_published ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $post->is_published ? 'Terbit' : 'Draft' }}</span></td>
                            <td>{{ $post->created_at?->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada berita.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

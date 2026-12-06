@extends('layouts.admin')

@section('title', 'Kelola Berita – UniBoard')
@section('page-title', 'Kelola Berita')

@section('konten')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <p class="text-muted mb-0">Kelola draft dan pengumuman yang telah diterbitkan.</p>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.posts.datatable') }}" class="btn btn-outline-primary">Buka DataTable</a>
            <a href="{{ route('admin.posts.export.excel') }}" class="btn btn-outline-success">Export Excel</a>
            <a href="{{ route('admin.posts.export.pdf') }}" class="btn btn-outline-danger">Export PDF</a>
            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary">Tambah berita</a>
        </div>
    </div>

    <section class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h2 class="h6 fw-bold">Import Excel</h2>
            <p class="small text-muted">Unduh template XLSX, isi kolom <code>title</code>, <code>category_slug</code>, dan <code>content</code>. Data yang diimpor selalu berstatus draft.</p>
            <div class="d-flex flex-wrap align-items-end gap-2">
                <a href="{{ route('admin.posts.import.template') }}" class="btn btn-sm btn-outline-secondary">Unduh template</a>
                <form action="{{ route('admin.posts.import') }}" method="POST" enctype="multipart/form-data" class="d-flex flex-wrap align-items-end gap-2">
                    @csrf
                    <div>
                        <label for="excel" class="form-label small mb-1">File XLSX (maksimal 2 MB)</label>
                        <input id="excel" name="excel" type="file" accept=".xlsx" class="form-control form-control-sm @error('excel') is-invalid @enderror" required>
                        @error('excel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button class="btn btn-sm btn-success" type="submit">Import sebagai draft</button>
                </form>
            </div>
        </div>
    </section>

    <form action="{{ route('admin.posts.index') }}" method="GET" class="card border-0 shadow-sm mb-3">
        <div class="card-body row g-2 align-items-end">
            <div class="col-md-5">
                <label for="q" class="form-label small">Cari berita</label>
                <input id="q" name="q" value="{{ request('q') }}" class="form-control" placeholder="Judul atau isi">
            </div>
            <div class="col-md-3">
                <label for="category" class="form-label small">Kategori</label>
                <select id="category" name="category" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="status" class="form-label small">Status</label>
                <select id="status" name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="published" @selected(request('status') === 'published')>Terbit</option>
                    <option value="draft" @selected(request('status') === 'draft')>Draft</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Filter</button>
                <a href="{{ route('admin.posts.trash') }}" class="btn btn-outline-secondary">Trash</a>
            </div>
        </div>
    </form>

    <section class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Judul</th><th>Kategori</th><th>Penulis</th><th>Status</th><th>Diterbitkan</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr>
                            <td class="fw-semibold">{{ $post->title }}</td>
                            <td>{{ $post->Category?->name ?? 'Tanpa kategori' }}</td>
                            <td>{{ $post->Author?->name ?? 'Tidak diketahui' }}</td>
                            <td><span class="badge {{ $post->is_published ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $post->is_published ? 'Terbit' : 'Draft' }}</span></td>
                            <td>{{ $post->published_at?->format('d/m/Y H:i') ?? '-' }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.posts.edit', $post->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form action="{{ route('admin.posts.destroy', $post->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Trash</button>
                                </form>
                                @if ($post->is_published)
                                    <form action="{{ route('admin.posts.notify', $post->id) }}" method="POST" class="d-inline">
                                        @csrf <button class="btn btn-sm btn-outline-success" type="submit">Kirim notifikasi</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada berita yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $posts->links() }}</div>
    </section>
@endsection

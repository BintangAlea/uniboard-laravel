@extends('layouts.admin')

@section('title', 'Kelola Kategori – UniBoard')
@section('page-title', 'Kelola Kategori')

@section('konten')
    <div class="row g-4">
        <div class="col-lg-4">
            <section class="card border-0 shadow-sm">
                <div class="card-header bg-white"><h2 class="h6 fw-bold mb-0">Tambah kategori</h2></div>
                <div class="card-body">
                    <form action="{{ route('admin.categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nama kategori</label>
                            <input id="name" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button class="btn btn-primary" type="submit">Simpan kategori</button>
                    </form>
                </div>
            </section>
        </div>

        <div class="col-lg-8">
            <section class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white"><h2 class="h6 fw-bold mb-0">Kategori aktif</h2></div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Nama</th><th>Slug</th><th>Berita</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($categories as $category)
                                <tr>
                                    <td>{{ $category->name }}</td><td><code>{{ $category->slug }}</code></td><td>{{ $category->posts_count }}</td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                        <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger" type="submit">Trash</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori aktif.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="card border-0 shadow-sm">
                <div class="card-header bg-white"><h2 class="h6 fw-bold mb-0">Kategori di Trash</h2></div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>Nama</th><th>Berita terkait</th><th>Dihapus</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($trashedCategories as $category)
                                <tr>
                                    <td>{{ $category->name }}</td><td>{{ $category->posts_count }}</td><td>{{ $category->deleted_at?->format('d/m/Y H:i') }}</td>
                                    <td class="text-nowrap">
                                        <form action="{{ route('admin.categories.restore', $category->id) }}" method="POST" class="d-inline">
                                            @csrf <button class="btn btn-sm btn-outline-success" type="submit">Pulihkan</button>
                                        </form>
                                        <form action="{{ route('admin.categories.forceDelete', $category->id) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Hapus kategori ini secara permanen?')">Hapus permanen</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted py-4">Trash kategori kosong.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection

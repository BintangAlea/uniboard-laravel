@extends('layouts.admin')

@section('title', 'Trash Berita – UniBoard')
@section('page-title', 'Trash Berita')

@section('konten')
    <div class="mb-3"><a href="{{ route('admin.posts.index') }}" class="btn btn-sm btn-outline-secondary">Kembali ke berita aktif</a></div>
    <section class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Judul</th><th>Kategori</th><th>Dihapus</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($trashedPosts as $post)
                        <tr>
                            <td class="fw-semibold">{{ $post->title }}</td>
                            <td>{{ $post->Category?->name ?? 'Tanpa kategori' }}</td>
                            <td>{{ $post->deleted_at?->format('d/m/Y H:i') }}</td>
                            <td class="text-nowrap">
                                <form action="{{ route('admin.posts.restore', $post->id) }}" method="POST" class="d-inline">
                                    @csrf <button class="btn btn-sm btn-outline-success" type="submit">Pulihkan</button>
                                </form>
                                <form action="{{ route('admin.posts.forceDelete', $post->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('Hapus berita dan berkasnya secara permanen?')">Hapus permanen</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">Trash berita kosong.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-body">{{ $trashedPosts->links() }}</div>
    </section>
@endsection

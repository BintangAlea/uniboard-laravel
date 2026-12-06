@extends('layouts.admin')

@section('title', 'Edit Berita – UniBoard')
@section('page-title', 'Edit Berita')

@section('konten')
    <section class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="title" class="form-label">Judul</label>
                        <input id="title" name="title" value="{{ old('title', $post->title) }}" maxlength="200" class="form-control @error('title') is-invalid @enderror" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id', $post->category_id) === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="content" class="form-label">Isi pengumuman</label>
                        <textarea id="content" name="content" rows="10" class="form-control @error('content') is-invalid @enderror" required>{{ old('content', $post->content) }}</textarea>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        @if ($post->thumbnail_path)
                            <div class="mb-2"><img src="{{ asset('storage/' . $post->thumbnail_path) }}" alt="Thumbnail {{ $post->title }}" class="img-thumbnail" style="max-height: 120px;"></div>
                            <div class="form-check mb-2"><input id="remove_thumbnail" name="remove_thumbnail" type="checkbox" value="1" class="form-check-input"><label for="remove_thumbnail" class="form-check-label">Hapus thumbnail saat ini</label></div>
                        @endif
                        <label for="thumbnail" class="form-label">Ganti thumbnail publik (maks. 2 MB)</label>
                        <input id="thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('thumbnail') is-invalid @enderror">
                        @error('thumbnail')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        @if ($post->attachment_path)
                            <p class="small mb-2">Berkas saat ini: <strong>{{ $post->attachment_name ?? 'Berkas resmi' }}</strong></p>
                            <div class="form-check mb-2"><input id="remove_attachment" name="remove_attachment" type="checkbox" value="1" class="form-check-input"><label for="remove_attachment" class="form-check-label">Hapus berkas saat ini</label></div>
                        @endif
                        <label for="attachment" class="form-label">Ganti berkas resmi privat (maks. 5 MB)</label>
                        <input id="attachment" name="attachment" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx" class="form-control @error('attachment') is-invalid @enderror">
                        @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input id="is_published" name="is_published" type="checkbox" value="1" class="form-check-input" @checked(old('is_published', $post->is_published))>
                            <label for="is_published" class="form-check-label">Status terbit (perubahan Draft ke Terbit akan mengantrekan notifikasi)</label>
                        </div>
                        @if ($post->is_published)
                            <div class="form-check mt-2">
                                <input id="send_notification" name="send_notification" type="checkbox" value="1" class="form-check-input">
                                <label for="send_notification" class="form-check-label">Kirim ulang notifikasi untuk pengumuman ini</label>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection

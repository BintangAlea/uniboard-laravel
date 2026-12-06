@extends('layouts.admin')

@section('title', 'Tambah Berita – UniBoard')
@section('page-title', 'Tambah Berita')

@section('konten')
    <section class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-8">
                        <label for="title" class="form-label">Judul</label>
                        <input id="title" name="title" value="{{ old('title') }}" maxlength="200" class="form-control @error('title') is-invalid @enderror" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label for="category_id" class="form-label">Kategori</label>
                        <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="content" class="form-label">Isi pengumuman</label>
                        <textarea id="content" name="content" rows="10" class="form-control @error('content') is-invalid @enderror" required>{{ old('content') }}</textarea>
                        @error('content')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="thumbnail" class="form-label">Thumbnail publik (JPG, PNG, WebP; maks. 2 MB)</label>
                        <input id="thumbnail" name="thumbnail" type="file" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('thumbnail') is-invalid @enderror">
                        @error('thumbnail')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label for="attachment" class="form-label">Berkas resmi privat (PDF, DOC, DOCX, XLS, XLSX; maks. 5 MB)</label>
                        <input id="attachment" name="attachment" type="file" accept=".pdf,.doc,.docx,.xls,.xlsx" class="form-control @error('attachment') is-invalid @enderror">
                        @error('attachment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <div class="form-check">
                            <input id="is_published" name="is_published" type="checkbox" value="1" class="form-check-input" @checked(old('is_published'))>
                            <label for="is_published" class="form-check-label">Terbitkan sekarang dan antrekan notifikasi untuk mahasiswa</label>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button class="btn btn-primary" type="submit">Simpan berita</button>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </section>
@endsection

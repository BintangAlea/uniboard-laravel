@extends('layouts.admin')

@section('title', 'Edit Kategori – UniBoard')
@section('page-title', 'Edit Kategori')

@section('konten')
    <section class="card border-0 shadow-sm" style="max-width: 720px;">
        <div class="card-body p-4">
            <form action="{{ route('admin.categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="name" class="form-label">Nama kategori</label>
                    <input id="name" name="name" value="{{ old('name', $category->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea id="description" name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                    @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Simpan perubahan</button>
                <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Kembali</a>
            </form>
        </div>
    </section>
@endsection

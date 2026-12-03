@extends('layouts.public')

@section('title', 'Masuk – UniBoard')

@section('konten')
    <div class="row justify-content-center py-4">
        <div class="col-md-6 col-lg-5">
            <div class="ub-card p-4 p-md-5 shadow-sm">
                <div class="text-center mb-4">
                    <span class="ub-brand-badge mb-2">UB</span>
                    <h2 class="fw-bold h4 mb-1">Masuk ke UniBoard</h2>
                    <p class="text-muted small mb-0">Gunakan akun Admin atau Mahasiswa Anda untuk melanjutkan.</p>
                </div>

                <form action="{{ route('login.process') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold small">Email Kampus</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="nama@uniboard.ac.id" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold small">Password</label>
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Masukkan password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                        <label class="form-check-label small text-muted" for="remember">
                            Ingat sesi login saya
                        </label>
                    </div>

                    <button type="submit" class="btn ub-btn-navy w-100 py-2 fw-semibold rounded-3">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </button>
                </form>

                <div class="text-center mt-4 small text-muted">
                    Belum punya akun Mahasiswa?
                    <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar di sini</a>
                </div>

                <hr class="my-4">
                <div class="bg-light rounded-3 p-3 small">
                    <div class="fw-semibold mb-1 text-dark"><i class="bi bi-key me-1"></i> Akun Demo Pengujian:</div>
                    <div class="text-muted">Admin: <code>admin@uniboard.ac.id</code> / <code>password</code></div>
                    <div class="text-muted">Mahasiswa: <code>mahasiswa@uniboard.ac.id</code> / <code>password</code></div>
                </div>
            </div>
        </div>
    </div>
@endsection

<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'UniBoard – Sistem Informasi & Pengumuman Akademik Terpadu')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --ub-navy: #0B2347;
            --ub-navy-dark: #071933;
            --ub-blue: #1D4ED8;
            --ub-blue-light: #60A5FA;
            --ub-bg: #F8FAFC;
            --ub-text: #0F172A;
            --ub-muted: #64748B;
            --ub-border: #E2E8F0;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--ub-bg);
            color: var(--ub-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-size: 16px;
            line-height: 1.65;
        }

        body.font-size-besar {
            font-size: 19px;
            line-height: 1.8;
        }

        body.font-size-besar .article-body {
            font-size: 1.15rem;
            line-height: 1.9;
        }

        h1, h2, h3, h4, h5, .brand-title {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }

        .ub-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--ub-border);
        }

        .ub-brand-badge {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background-color: var(--ub-navy);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 0.95rem;
            letter-spacing: -0.02em;
        }

        .ub-brand-sub {
            font-size: 0.68rem;
            letter-spacing: 0.08em;
            color: var(--ub-muted);
            font-weight: 600;
        }

        .ub-hero {
            background: linear-gradient(135deg, #071A36 0%, #0E3164 60%, #154284 100%);
            color: #ffffff;
        }

        .ub-hero-pill {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: #E2E8F0;
            font-size: 0.72rem;
            letter-spacing: 0.08em;
        }

        .ub-headline-glass {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.16);
            backdrop-filter: blur(8px);
            border-radius: 16px;
        }

        .ub-btn-navy {
            background-color: var(--ub-navy);
            border-color: var(--ub-navy);
            color: #ffffff;
        }

        .ub-btn-navy:hover {
            background-color: var(--ub-navy-dark);
            border-color: var(--ub-navy-dark);
            color: #ffffff;
        }

        .ub-card {
            background: #ffffff;
            border: 1px solid var(--ub-border);
            border-radius: 14px;
            transition: transform 0.16s ease, box-shadow 0.16s ease;
        }

        .ub-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
        }

        .ub-cat-pill {
            background: #ffffff;
            border: 1px solid var(--ub-border);
            color: var(--ub-text);
            border-radius: 10px;
            padding: 0.45rem 0.9rem;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            transition: all 0.15s ease;
        }

        .ub-cat-pill:hover {
            border-color: var(--ub-navy);
            color: var(--ub-navy);
        }

        .ub-cat-pill.active {
            background-color: var(--ub-navy);
            border-color: var(--ub-navy);
            color: #ffffff;
        }

        .ub-footer {
            background-color: #061833;
            color: #CBD5E1;
            margin-top: auto;
        }

        .ub-footer a {
            color: #CBD5E1;
            text-decoration: none;
        }

        .ub-footer a:hover {
            color: #ffffff;
        }

        .ub-hero-accent {
            color: #93C5FD;
        }

        .ub-search {
            border-radius: 12px;
            border: 0;
            padding: 0.85rem 1.1rem;
            box-shadow: 0 8px 24px rgba(2, 8, 23, 0.18);
        }

        .ub-empty {
            border: 1px dashed #CBD5E1;
            border-radius: 18px;
            background: #ffffff;
            min-height: 280px;
        }

        .ub-count {
            background: #F1F5F9;
            color: #64748B;
            border-radius: 999px;
            min-width: 1.5rem;
            padding: 0.05rem 0.45rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-align: center;
        }

        .ub-cat-pill.active .ub-count {
            background: rgba(255, 255, 255, 0.18);
            color: #ffffff;
        }

        .ub-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
        }
    </style>
    @stack('styles')
</head>

@php
    $fontPreference = request()->cookie('uniboard_font_size', 'normal');
    $currentUser = getAuthUser();
@endphp

<body class="{{ $fontPreference === 'besar' ? 'font-size-besar' : '' }}">
    <nav class="navbar navbar-expand-lg ub-navbar sticky-top py-2">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('home') }}">
                <span class="ub-brand-badge">UB</span>
                <span class="d-flex flex-column lh-sm">
                    <span class="brand-title fw-bold fs-5 text-dark">UniBoard</span>
                    <span class="ub-brand-sub text-uppercase">Pusat Informasi Kampus</span>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar"
                aria-controls="publicNavbar" aria-expanded="false" aria-label="Toggle navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="publicNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('home') ? 'text-primary fw-semibold' : 'text-dark' }}"
                            href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link fw-medium {{ request()->routeIs('posts.public.index') ? 'text-primary fw-semibold' : 'text-dark' }}"
                            href="{{ route('posts.public.index') }}">Pengumuman</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-medium {{ request()->routeIs('posts.public.category') ? 'text-primary fw-semibold' : 'text-dark' }}"
                            href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Kategori
                        </a>
                        <ul class="dropdown-menu shadow-sm border-0">
                            <li>
                                <a class="dropdown-item" href="{{ route('posts.public.index') }}">Semua Kategori</a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            @foreach ($navCategories as $navCat)
                                <li>
                                    <a class="dropdown-item" href="{{ route('posts.public.category', $navCat->slug) }}">
                                        {{ $navCat->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                </ul>

                <div class="d-flex align-items-center gap-2 flex-wrap ms-lg-auto">
                    <form action="{{ route('preferences.save') }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="font_size" value="{{ $fontPreference === 'besar' ? 'normal' : 'besar' }}">
                        <button type="submit"
                            class="btn btn-sm ub-icon-btn {{ $fontPreference === 'besar' ? 'btn-primary' : 'btn-outline-secondary' }}"
                            title="{{ $fontPreference === 'besar' ? 'Huruf besar aktif. Klik untuk kembali ke ukuran normal.' : 'Perbesar ukuran huruf bacaan' }}">
                            <i class="bi bi-fonts"></i>
                        </button>
                    </form>

                    @if ($currentUser !== false)
                        @php
                            $unreadCount = $currentUser->unreadNotifications()->count();
                        @endphp
                        <a href="{{ route('notifications.index') }}"
                            class="btn btn-sm btn-outline-secondary position-relative" title="Notifikasi Pengumuman">
                            <i class="bi bi-bell"></i>
                            @if ($unreadCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </a>

                        @if ($currentUser->role_text === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm ub-btn-navy rounded-pill px-3">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard
                            </a>
                        @endif

                        <div class="dropdown">
                            <button class="btn btn-sm btn-light border dropdown-toggle rounded-pill px-3" type="button"
                                data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-1"></i> {{ $currentUser->name }}
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                <li class="px-3 py-2 small text-muted">
                                    <div class="fw-semibold text-dark">{{ $currentUser->name }}</div>
                                    <div>{{ $currentUser->email }}</div>
                                    <span class="badge bg-primary-subtle text-primary mt-1">{{ strtoupper($currentUser->role_text) }}</span>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('notifications.index') }}">
                                        <i class="bi bi-bell me-2"></i>Notifikasi
                                        @if ($unreadCount > 0)
                                            <span class="badge bg-danger ms-1">{{ $unreadCount }}</span>
                                        @endif
                                    </a>
                                </li>
                                @if ($currentUser->role_text === 'admin')
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                            <i class="bi bi-speedometer2 me-2"></i>Panel Admin CMS
                                        </a>
                                    </li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-sm ub-btn-navy rounded-pill px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    @yield('hero')

    <main class="container py-4 flex-grow-1">
        @include('partials.alerts')
        @yield('konten')
    </main>

    <footer class="ub-footer pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom border-secondary border-opacity-25">
                <div class="col-lg-5">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="ub-brand-badge bg-white text-dark">UB</span>
                        <div class="lh-sm">
                            <div class="brand-title fw-bold fs-5 text-white">UniBoard</div>
                            <div class="ub-brand-sub text-uppercase text-info">Pusat Informasi Kampus</div>
                        </div>
                    </div>
                    <p class="small text-light text-opacity-75 mb-0">
                        Sumber informasi resmi untuk seluruh civitas akademika.<br>
                        Terverifikasi, tertata, dan dapat diakses kapan saja.
                    </p>
                </div>

                <div class="col-6 col-lg-3">
                    <div class="text-uppercase small fw-bold text-white mb-3" style="letter-spacing: 0.08em;">Akses Cepat</div>
                    <ul class="list-unstyled d-flex flex-column gap-2 small">
                        <li><a href="{{ route('home') }}">Beranda</a></li>
                        <li><a href="{{ route('posts.public.index') }}">Pengumuman</a></li>
                        <li><a href="{{ route('login') }}">Portal mahasiswa</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-4">
                    <div class="text-uppercase small fw-bold text-white mb-3" style="letter-spacing: 0.08em;">Pengelola Konten</div>
                    <p class="small text-light text-opacity-75 mb-2">
                        Biro Akademik dapat mengelola publikasi melalui panel CMS.
                    </p>
                    <a href="{{ route('admin.dashboard') }}" class="small fw-semibold text-info">
                        Buka dashboard <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
            <div class="pt-3 text-center small text-light text-opacity-50">
                &copy; {{ date('Y') }} UniBoard · Biro Akademik Universitas
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    @stack('scripts')
</body>

</html>

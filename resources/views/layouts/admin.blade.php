<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin CMS – UniBoard')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: #F1F5F9;
            color: #0F172A;
        }

        h1, h2, h3, h4, h5, .brand-title {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
        }

        .admin-wrapper {
            min-height: 100vh;
            display: flex;
        }

        .admin-sidebar {
            width: 260px;
            background: #0B2347;
            color: #E2E8F0;
            flex-shrink: 0;
        }

        .admin-sidebar .nav-link {
            color: #CBD5E1;
            border-radius: 10px;
            padding: 0.65rem 0.9rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all 0.15s ease;
        }

        .admin-sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
        }

        .admin-sidebar .nav-link.active {
            background: #2563EB;
            color: #ffffff;
            font-weight: 600;
        }

        .admin-main {
            flex-grow: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            background: #ffffff;
            border-bottom: 1px solid #E2E8F0;
        }

        @media (max-width: 991.98px) {
            .admin-sidebar {
                display: none;
            }
        }
    </style>
    @stack('styles')
</head>

@php
    $adminUser = getAuthUser();
@endphp

<body>
    <div class="admin-wrapper">
        <aside class="admin-sidebar p-3 d-none d-lg-flex flex-column">
            <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white mb-4 px-2 pt-1">
                <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white text-dark fw-bold"
                    style="width: 38px; height: 38px;">UB</span>
                <span class="lh-sm">
                    <span class="brand-title fw-bold fs-5 d-block">UniBoard CMS</span>
                    <span class="small text-info" style="font-size: 0.7rem;">ADMIN PANEL</span>
                </span>
            </a>

            <div class="text-uppercase text-secondary fw-semibold px-2 mb-2" style="font-size: 0.7rem; letter-spacing: 0.08em;">
                Menu Utama
            </div>

            <ul class="nav flex-column gap-1 mb-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                        href="{{ route('admin.dashboard') }}">
                        <span><i class="bi bi-speedometer2 me-2"></i>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.posts.index', 'admin.posts.create', 'admin.posts.edit', 'admin.posts.datatable') ? 'active' : '' }}"
                        href="{{ route('admin.posts.index') }}">
                        <span><i class="bi bi-newspaper me-2"></i>Kelola Berita</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.posts.trash') ? 'active' : '' }}"
                        href="{{ route('admin.posts.trash') }}">
                        <span><i class="bi bi-trash3 me-2"></i>Tong Sampah Berita</span>
                        @if ($adminTrashCount > 0)
                            <span class="badge bg-danger rounded-pill">{{ $adminTrashCount }}</span>
                        @endif
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}"
                        href="{{ route('admin.categories.index') }}">
                        <span><i class="bi bi-tags me-2"></i>Kelola Kategori</span>
                    </a>
                </li>
                <li class="nav-item mt-3 pt-3 border-top border-secondary border-opacity-25">
                    <a class="nav-link" href="{{ route('home') }}" target="_blank">
                        <span><i class="bi bi-globe me-2"></i>Lihat Web Publik</span>
                        <i class="bi bi-box-arrow-up-right small"></i>
                    </a>
                </li>
            </ul>

            <div class="pt-3 border-top border-secondary border-opacity-25 small text-light text-opacity-75 px-2">
                UniBoard Academic CMS
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar px-3 px-lg-4 py-3 d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#mobileAdminMenu" aria-controls="mobileAdminMenu">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h1 class="h5 fw-bold mb-0">@yield('page-title', 'Dashboard')</h1>
                </div>

                <div class="d-flex align-items-center gap-3">
                    @if ($adminUser !== false)
                        <div class="text-end d-none sm-block d-sm-block lh-sm">
                            <div class="fw-semibold small">{{ $adminUser->name }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ $adminUser->email }}</div>
                        </div>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-3 p-lg-4 flex-grow-1">
                @include('partials.alerts')
                @yield('konten')
            </main>
        </div>
    </div>

    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="mobileAdminMenu" aria-labelledby="mobileAdminMenuLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title fw-bold" id="mobileAdminMenuLabel">UniBoard CMS</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
        </div>
        <div class="offcanvas-body">
            <ul class="nav flex-column gap-2">
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('admin.dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('admin.posts.index') }}">
                        <i class="bi bi-newspaper me-2"></i>Kelola Berita
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('admin.posts.trash') }}">
                        <i class="bi bi-trash3 me-2"></i>Tong Sampah Berita ({{ $adminTrashCount }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('admin.categories.index') }}">
                        <i class="bi bi-tags me-2"></i>Kelola Kategori
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-info" href="{{ route('home') }}">
                        <i class="bi bi-globe me-2"></i>Lihat Web Publik
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    @stack('scripts')
</body>

</html>

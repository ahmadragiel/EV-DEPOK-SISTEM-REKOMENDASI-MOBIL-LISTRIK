<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#0B1F3A">
    <title>@yield('title', 'Administrator') | EV Depok</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/ev-depok-symbol.svg') }}">
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <a class="skip-link" href="#konten-admin">Lewati ke konten utama</a>

    <aside class="admin-sidebar d-none d-lg-flex" aria-label="Navigasi administrator">
        @include('partials.admin-sidebar')
    </aside>

    <div class="offcanvas offcanvas-start admin-offcanvas" tabindex="-1" id="sidebarAdmin" aria-labelledby="sidebarAdminLabel">
        <div class="offcanvas-header border-0 pb-0">
            <h2 class="offcanvas-title h6 mb-0" id="sidebarAdminLabel">Navigasi administrator</h2>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup navigasi"></button>
        </div>
        <div class="offcanvas-body pt-2">
            @include('partials.admin-sidebar', ['mobile' => true])
        </div>
    </div>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-2">
                <button class="btn admin-menu-toggle d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarAdmin" aria-controls="sidebarAdmin" aria-label="Buka navigasi administrator">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>
                <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
            </div>

            <div class="dropdown">
                <button class="topbar-user dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="user-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}</span>
                    <span class="d-none d-sm-inline">{{ auth()->user()->nama }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                    <li><span class="dropdown-item-text small text-muted">{{ auth()->user()->username }}</span></li>
                    <li><hr class="dropdown-divider"></li>
                    <li><a class="dropdown-item" href="{{ route('admin.pengaturan.index') }}"><i class="bi bi-gear me-2" aria-hidden="true"></i>Pengaturan akun</a></li>
                    <li><a class="dropdown-item" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-2" aria-hidden="true"></i>Lihat situs publik</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <div class="admin-content" id="konten-admin">
            @if (session('status'))
                <div class="alert alert-success d-flex align-items-start gap-2" role="status">
                    <i class="bi bi-check-circle-fill mt-1" aria-hidden="true"></i>
                    <div>{{ session('status') }}</div>
                </div>
            @endif

            @if (session('warning'))
                <div class="alert alert-warning d-flex align-items-start gap-2" role="status">
                    <i class="bi bi-exclamation-triangle-fill mt-1" aria-hidden="true"></i>
                    <div>{{ session('warning') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger d-flex align-items-start gap-2" role="alert">
                    <i class="bi bi-x-octagon-fill mt-1" aria-hidden="true"></i>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @if ($errors->any() && ! isset($hideErrorSummary))
                <div class="alert alert-danger" role="alert">
                    <div class="d-flex align-items-start gap-2">
                        <i class="bi bi-exclamation-octagon-fill mt-1" aria-hidden="true"></i>
                        <div>
                            <strong>Tindakan belum dapat disimpan.</strong>
                            <ul class="mb-0 mt-1 ps-3">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            @yield('content')

            <footer class="admin-footer">
                <span>&copy; {{ date('Y') }} EV Depok &middot; Panel pengelola data</span>
                <span>Setiap perubahan harga dan verifikasi tercatat pada riwayat.</span>
            </footer>
        </div>
    </div>
</body>
</html>

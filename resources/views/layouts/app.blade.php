<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Booking Lapangan') — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.css') }}">
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <a class="visually-hidden-focusable bg-white px-3 py-2" href="#main-content">Lewati ke konten utama</a>

    @php
        $mbPageTitle = trim($__env->yieldContent('page-title')) ?: trim($__env->yieldContent('title')) ?: 'Booking Lapangan';
    @endphp

    <div class="container-fluid p-0">
        <div class="row g-0 min-vh-100">
            <aside class="col-lg-2 d-none d-lg-block mb-sidebar p-0">
                @include('partials.customer-sidebar')
            </aside>

            <div class="offcanvas offcanvas-start mb-sidebar" tabindex="-1" id="customerSidebar" aria-labelledby="customerSidebarLabel">
                <div class="offcanvas-header border-bottom">
                    <h2 class="offcanvas-title h6 mb-0" id="customerSidebarLabel">Menu MiniBook</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup menu"></button>
                </div>
                <div class="offcanvas-body p-0">
                    @include('partials.customer-sidebar')
                </div>
            </div>

            <div class="col-12 col-lg-10 d-flex flex-column min-vh-100">
                <header class="mb-topbar px-3 px-lg-4 py-2">
                    <div class="d-flex align-items-center gap-2">
                        <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button"
                                data-bs-toggle="offcanvas" data-bs-target="#customerSidebar"
                                aria-controls="customerSidebar" aria-label="Buka menu navigasi">
                            <i class="bi bi-list" aria-hidden="true"></i>
                        </button>

                        <a class="mb-brand d-lg-none" href="{{ route('home') }}" aria-label="{{ config('app.name') }} — beranda">
                            <span class="mb-brand-mark" aria-hidden="true"><i class="bi bi-calendar2-check"></i></span>
                        </a>

                        <div class="me-auto d-none d-md-block mb-min-w-0">
                            <div class="small text-muted">{{ now()->translatedFormat('l, d F Y') }}</div>
                            <div class="fw-semibold mb-truncate">{{ $mbPageTitle }}</div>
                        </div>

                        @auth
                            <div class="dropdown ms-auto">
                                <button class="btn btn-light border dropdown-toggle d-flex align-items-center gap-2" type="button"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="mb-avatar" aria-hidden="true">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                    <span class="d-none d-sm-inline small fw-semibold">{{ auth()->user()->name }}</span>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <span class="dropdown-item-text small text-muted">
                                            {{ ucfirst(auth()->user()->role ?? 'pengelola') }}
                                        </span>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('admin.dashboard.daily') }}">
                                            <i class="bi bi-speedometer2 me-2" aria-hidden="true"></i>Dashboard Admin
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item" href="{{ route('schedule.index') }}">
                                            <i class="bi bi-calendar3 me-2" aria-hidden="true"></i>Lihat jadwal publik
                                        </a>
                                    </li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item text-danger">
                                                <i class="bi bi-box-arrow-right me-2" aria-hidden="true"></i>Keluar
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            <a class="btn btn-sm btn-outline-primary ms-auto" href="{{ route('login') }}">
                                <i class="bi bi-shield-lock me-1" aria-hidden="true"></i>
                                <span class="d-none d-sm-inline">Masuk Pengelola</span>
                                <span class="d-sm-none">Masuk</span>
                            </a>
                        @endauth
                    </div>
                </header>

                <main id="main-content" class="flex-grow-1 p-3 p-lg-4">
                    <div class="mb-content">
                        @include('partials.flash')
                        @yield('content')
                    </div>
                </main>

                <footer class="border-top bg-white px-3 px-lg-4 py-3">
                    <div class="d-flex flex-column flex-md-row justify-content-between gap-2 small text-muted">
                        <span>&copy; {{ date('Y') }} {{ config('app.name') }} — Minisoccer Ngabang</span>
                        <span>
                            <i class="bi bi-geo-alt me-1" aria-hidden="true"></i>Ngabang, Kalimantan Barat
                            <span class="mx-1" aria-hidden="true">·</span>08.00–23.00 WIB
                        </span>
                    </div>
                </footer>
            </div>
        </div>
    </div>

    @include('partials.toast-container')

    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>

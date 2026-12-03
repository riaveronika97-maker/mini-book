@php
    $mbUser = auth()->user();
    $mbIsAdmin = $mbUser && $mbUser->isAdmin();
    $mbIsOwner = $mbUser && $mbUser->isOwner();
    $mbRoleLabel = $mbIsOwner ? 'Owner' : ($mbIsAdmin ? 'Admin' : 'Pengelola');
@endphp

<div class="d-flex flex-column h-100 p-3 p-lg-4">
    <a class="mb-brand" href="{{ route('admin.dashboard.daily') }}">
        <span class="mb-brand-mark" aria-hidden="true"><i class="bi bi-calendar2-check"></i></span>
        <span>{{ config('app.name') }}</span>
    </a>

    <div class="d-flex align-items-center gap-2 mt-3 flex-wrap">
        <span class="mb-badge mb-badge-available">
            <i class="bi bi-shield-check" aria-hidden="true"></i> {{ $mbRoleLabel }}
        </span>
        <span class="small text-muted mb-truncate">{{ $mbUser->name ?? 'Pengelola' }}</span>
    </div>

    <div class="mt-4">
        <p class="mb-nav-section">Laporan</p>
        <nav class="nav flex-column gap-1" aria-label="Navigasi laporan">
            <a class="mb-nav-link {{ request()->routeIs('admin.dashboard.daily') ? 'active' : '' }}"
               href="{{ route('admin.dashboard.daily') }}"
               @if (request()->routeIs('admin.dashboard.daily')) aria-current="page" @endif>
                <i class="bi bi-speedometer2" aria-hidden="true"></i>
                <span>Dashboard Harian</span>
            </a>
            <a class="mb-nav-link {{ request()->routeIs('admin.dashboard.monthly') ? 'active' : '' }}"
               href="{{ route('admin.dashboard.monthly') }}"
               @if (request()->routeIs('admin.dashboard.monthly')) aria-current="page" @endif>
                <i class="bi bi-graph-up-arrow" aria-hidden="true"></i>
                <span>Laporan Bulanan</span>
            </a>
        </nav>
    </div>

    @if ($mbIsAdmin)
        <div class="mt-3">
            <p class="mb-nav-section">Operasional</p>
            <nav class="nav flex-column gap-1" aria-label="Navigasi operasional">
                <a class="mb-nav-link {{ request()->routeIs('admin.verification.*') ? 'active' : '' }}"
                   href="{{ route('admin.verification.index') }}"
                   @if (request()->routeIs('admin.verification.*')) aria-current="page" @endif>
                    <i class="bi bi-patch-check" aria-hidden="true"></i>
                    <span>Verifikasi Pembayaran</span>
                </a>
                <a class="mb-nav-link {{ request()->routeIs('admin.slots.*') ? 'active' : '' }}"
                   href="{{ route('admin.slots.index') }}"
                   @if (request()->routeIs('admin.slots.*')) aria-current="page" @endif>
                    <i class="bi bi-grid-3x3-gap" aria-hidden="true"></i>
                    <span>Kelola Slot</span>
                </a>
            </nav>
        </div>
    @endif

    @if ($mbIsOwner)
        <div class="mt-3">
            <p class="mb-nav-section">Owner</p>
            <nav class="nav flex-column gap-1" aria-label="Navigasi owner">
                <a class="mb-nav-link {{ request()->routeIs('owner.settings.*') ? 'active' : '' }}"
                   href="{{ route('owner.settings.index') }}"
                   @if (request()->routeIs('owner.settings.*')) aria-current="page" @endif>
                    <i class="bi bi-gear" aria-hidden="true"></i>
                    <span>Pengaturan</span>
                </a>
            </nav>
        </div>
    @endif

    <div class="mt-3">
        <p class="mb-nav-section">Publik</p>
        <nav class="nav flex-column gap-1" aria-label="Navigasi publik">
            <a class="mb-nav-link {{ request()->routeIs('schedule.*') ? 'active' : '' }}"
               href="{{ route('schedule.index') }}"
               @if (request()->routeIs('schedule.*')) aria-current="page" @endif>
                <i class="bi bi-calendar3" aria-hidden="true"></i>
                <span>Jadwal publik</span>
            </a>
            <a class="mb-nav-link" href="{{ route('home') }}">
                <i class="bi bi-box-arrow-up-right" aria-hidden="true"></i>
                <span>Situs pelanggan</span>
            </a>
        </nav>
    </div>

    <div class="mt-auto pt-4">
        <div class="mb-venue-card">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="mb-kpi-icon mb-kpi-icon-sm" aria-hidden="true">
                    <i class="bi bi-geo-alt"></i>
                </span>
                <div class="small fw-semibold">Minisoccer Ngabang</div>
            </div>
            <p class="small text-muted mb-2">Ngabang, Kalimantan Barat</p>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="mb-badge mb-badge-available">
                    <i class="bi bi-broadcast" aria-hidden="true"></i> Operasional
                </span>
                <span class="small text-muted">08.00–23.00 WIB</span>
            </div>
        </div>
    </div>
</div>

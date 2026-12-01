@php
    $mbUser = auth()->user();
    $mbIsStaff = $mbUser && ($mbUser->isAdmin() || $mbUser->isOwner());
    $mbOnSchedule = request()->routeIs('schedule.*', 'booking.create', 'booking.store');
    $mbOnLookup = request()->routeIs('booking.lookup', 'booking.success');
@endphp

<div class="d-flex flex-column h-100 p-3 p-lg-4">
    <a class="mb-brand" href="{{ route('home') }}">
        <span class="mb-brand-mark" aria-hidden="true"><i class="bi bi-calendar2-check"></i></span>
        <span>{{ config('app.name') }}</span>
    </a>
    <p class="small text-muted mt-2 mb-0">Minisoccer Ngabang, Kalimantan Barat</p>

    <div class="mt-4">
        <p class="mb-nav-section">Pelanggan</p>
        <nav class="nav flex-column gap-1" aria-label="Navigasi pelanggan">
            <a class="mb-nav-link {{ request()->routeIs('home') ? 'active' : '' }}"
               href="{{ route('home') }}"
               @if (request()->routeIs('home')) aria-current="page" @endif>
                <i class="bi bi-house-door" aria-hidden="true"></i>
                <span>Beranda</span>
            </a>
            <a class="mb-nav-link {{ $mbOnSchedule ? 'active' : '' }}"
               href="{{ route('schedule.index') }}"
               @if ($mbOnSchedule) aria-current="page" @endif>
                <i class="bi bi-calendar3" aria-hidden="true"></i>
                <span>Jadwal</span>
            </a>
            <a class="mb-nav-link {{ $mbOnLookup ? 'active' : '' }}"
               href="{{ route('booking.lookup') }}"
               @if ($mbOnLookup) aria-current="page" @endif>
                <i class="bi bi-search" aria-hidden="true"></i>
                <span>Cek Booking</span>
            </a>
        </nav>
    </div>

    {{-- Pintasan pemesanan: alur booking selalu dimulai dari pemilihan slot. --}}
    <div class="card mb-card mt-3">
        <div class="card-body p-3">
            <p class="small fw-semibold mb-1">
                <i class="bi bi-calendar-plus text-primary me-1" aria-hidden="true"></i>Pesan lapangan
            </p>
            <p class="small text-muted mb-2">Pilih slot kosong, lalu lengkapi data pemesan.</p>
            <a class="btn btn-primary btn-sm w-100" href="{{ route('schedule.index') }}">
                Lihat slot tersedia
            </a>
        </div>
    </div>

    <div class="mt-4">
        <p class="mb-nav-section">Pengelola</p>
        <nav class="nav flex-column gap-1" aria-label="Navigasi pengelola">
            @if ($mbIsStaff)
                <a class="mb-nav-link {{ request()->routeIs('admin.*', 'owner.*') ? 'active' : '' }}"
                   href="{{ route('admin.dashboard.daily') }}"
                   @if (request()->routeIs('admin.*', 'owner.*')) aria-current="page" @endif>
                    <i class="bi bi-speedometer2" aria-hidden="true"></i>
                    <span>Dashboard Admin</span>
                </a>
            @else
                <a class="mb-nav-link" href="{{ route('login') }}">
                    <i class="bi bi-shield-lock" aria-hidden="true"></i>
                    <span>Masuk Pengelola</span>
                </a>
            @endif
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

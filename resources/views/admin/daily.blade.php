@extends('layouts.dashboard')

@section('title', 'Dashboard Admin - Laporan Harian')

@section('content')
    <div class="mb-page-header mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="mb-badge bg-success mb-2 d-inline-block">
                <i class="bi bi-speedometer2" aria-hidden="true"></i> Panel Operasional Admin
            </span>
            <h1 class="mb-page-title">Dashboard Harian</h1>
            <p class="mb-page-subtitle">Ringkasan pendapatan, okupansi, dan slot lapangan tanggal {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}.</p>
        </div>
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <a href="{{ route('admin.reports.pdf', ['type' => 'daily', 'date' => $date]) }}" class="btn btn-outline-danger fw-bold">
                <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Unduh PDF
            </a>
            <form action="{{ route('admin.dashboard.daily') }}" method="GET" class="d-flex gap-2">
                <input type="date" class="form-control" name="date" value="{{ $date }}">
                <button type="submit" class="btn btn-success fw-bold">
                    <i class="bi bi-filter me-1" aria-hidden="true"></i> Filter
                </button>
            </form>
        </div>
    </div>

    <!-- KPI Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card mb-card border-start border-success border-4 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold mb-1">Pendapatan Hari Ini</div>
                    <div class="fs-4 fw-bold text-success mb-0">Rp {{ number_format($dailyRevenue, 0, ',', '.') }}</div>
                    <div class="small text-muted mt-1">Status: Disetujui/Lunas</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card mb-card border-start border-primary border-4 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold mb-1">Tingkat Okupansi</div>
                    <div class="fs-4 fw-bold text-dark mb-0">{{ $occupancyRate }}%</div>
                    <div class="small text-muted mt-1">{{ $occupiedSlots }} dari {{ $totalSlots }} slot terisi</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card mb-card border-start border-warning border-4 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold mb-1">Pending Verifikasi</div>
                    <div class="fs-4 fw-bold text-warning text-dark mb-0">{{ $pendingVerifications }} Pesanan</div>
                    <div class="small text-muted mt-1">Menunggu pemeriksaan bukti</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card mb-card border-start border-secondary border-4 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold mb-1">Slot Maintenance</div>
                    <div class="fs-4 fw-bold text-secondary mb-0">{{ $maintenanceSlots }} Slot</div>
                    <div class="small text-muted mt-1">Ditutup sementara</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue by Category & Slot Overview -->
    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="card mb-card h-100 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-pie-chart me-2 text-success" aria-hidden="true"></i> Pendapatan per Kategori</h5>
                </div>
                <div class="card-body">
                    @foreach($categoryRevenue as $catName => $rev)
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="fw-bold">{{ $catName }}</span>
                                <span class="fw-bold text-success">Rp {{ number_format($rev, 0, ',', '.') }}</span>
                            </div>
                            <div class="progress" style="height: 10px;">
                                @php
                                    $pct = $dailyRevenue > 0 ? ($rev / $dailyRevenue) * 100 : 0;
                                @endphp
                                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $pct }}%;" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card mb-card h-100 shadow-sm">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-success" aria-hidden="true"></i> Daftar Slot & Status ({{ $date }})</h5>
                    <span class="badge bg-secondary">{{ $totalSlots }} Total Slot</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive" style="max-height: 300px; overflow-y: auto;">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Jam</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Pemesan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($slots as $slot)
                                    <tr>
                                        <td class="fw-bold">{{ substr($slot->start_time, 0, 5) }} - {{ substr($slot->end_time, 0, 5) }}</td>
                                        <td>{{ $slot->tariffCategory->name ?? '-' }}</td>
                                        <td>
                                            @if($slot->status === 'available')
                                                <span class="badge bg-success">Tersedia</span>
                                            @elseif($slot->status === 'booked')
                                                <span class="badge bg-danger">Terisi</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Maintenance</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $activeBooking = $slot->bookings->where('status', '!=', 'Batal')->where('status', '!=', 'Ditolak')->first();
                                            @endphp
                                            {{ $activeBooking ? $activeBooking->customer_name . ' (' . $activeBooking->team_name . ')' : '-' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">Belum ada slot untuk tanggal ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking List for Today -->
    <div class="card mb-card shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bi bi-list-check me-2 text-success" aria-hidden="true"></i> Pesanan Terkait Tanggal {{ $date }}</h5>
            <span class="badge bg-primary">{{ $dayBookings->count() }} Pesanan</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Booking</th>
                            <th>Pemesan</th>
                            <th>WhatsApp</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dayBookings as $booking)
                            <tr>
                                <td class="fw-bold text-success">{{ $booking->booking_code }}</td>
                                <td>
                                    <div class="fw-bold">{{ $booking->customer_name }}</div>
                                    <div class="small text-muted">{{ $booking->team_name }}</div>
                                </td>
                                <td>{{ $booking->whatsapp }}</td>
                                <td class="fw-bold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge 
                                        @if($booking->status === 'Menunggu Verifikasi') bg-warning text-dark 
                                        @elseif($booking->status === 'Disetujui/Lunas') bg-success 
                                        @elseif($booking->status === 'Batal') bg-danger 
                                        @else bg-secondary @endif">
                                        {{ $booking->status }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('booking.success', ['code' => $booking->booking_code]) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1" aria-hidden="true"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">Tidak ada pesanan pada tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

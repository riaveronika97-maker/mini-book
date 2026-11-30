@extends('layouts.dashboard')

@section('title', 'Dashboard Admin - Laporan Bulanan')

@section('content')
    <div class="mb-page-header mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="mb-badge bg-success mb-2 d-inline-block">
                <i class="bi bi-bar-chart-line" aria-hidden="true"></i> Panel Laporan Owner & Admin
            </span>
            <h1 class="mb-page-title">Dashboard Bulanan</h1>
            <p class="mb-page-subtitle">Analisis performa pendapatan dan utilisasi lapangan bulan {{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }}.</p>
        </div>
        <div class="d-flex gap-2 align-items-center flex-wrap">
            <a href="{{ route('admin.reports.pdf', ['type' => 'monthly', 'month' => $month]) }}" class="btn btn-outline-danger fw-bold">
                <i class="bi bi-file-earmark-pdf me-1" aria-hidden="true"></i> Unduh PDF
            </a>
            <form action="{{ route('admin.dashboard.monthly') }}" method="GET" class="d-flex gap-2">
                <input type="month" class="form-control" name="month" value="{{ $month }}">
                <button type="submit" class="btn btn-success fw-bold">
                    <i class="bi bi-filter me-1" aria-hidden="true"></i> Filter Bulan
                </button>
            </form>
        </div>
    </div>

    <!-- KPI Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card mb-card border-start border-success border-4 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold mb-1">Pendapatan Bulan Ini</div>
                    <div class="fs-4 fw-bold text-success mb-0">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</div>
                    <div class="small text-muted mt-1">Total Lunas Periode Ini</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card mb-card border-start border-primary border-4 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold mb-1">Total Jam Tersewa</div>
                    <div class="fs-4 fw-bold text-dark mb-0">{{ $rentedHours }} Jam</div>
                    <div class="small text-muted mt-1">Dari {{ $totalSlotsCount }} slot tersedia</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card mb-card border-start border-info border-4 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold mb-1">Utilisasi Lapangan</div>
                    <div class="fs-4 fw-bold text-dark mb-0">{{ $utilizationRate }}%</div>
                    <div class="small text-muted mt-1">{{ $rentedSlotsCount }} slot terbooking</div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="card mb-card border-start border-warning border-4 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small text-uppercase fw-bold mb-1">Pending Verifikasi</div>
                    <div class="fs-4 fw-bold text-warning text-dark mb-0">{{ $pendingVerifications }} Pesanan</div>
                    <div class="small text-muted mt-1">Menunggu tindakan admin</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Weekly Breakdown Table -->
    <div class="card mb-card shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bi bi-calendar-range me-2 text-success" aria-hidden="true"></i> Rincian Pendapatan Mingguan ({{ \Carbon\Carbon::parse($month)->translatedFormat('F Y') }})</h5>
            <span class="badge bg-secondary">{{ count($weeklyBreakdown) }} Minggu</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Periode Minggu</th>
                            <th>Rentang Tanggal</th>
                            <th>Jam Tersewa</th>
                            <th>Pendapatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($weeklyBreakdown as $week)
                            <tr>
                                <td class="fw-bold text-success">{{ $week['week'] }}</td>
                                <td>{{ $week['period'] }}</td>
                                <td>{{ $week['hours'] }} Jam</td>
                                <td class="fw-bold">Rp {{ number_format($week['revenue'], 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Belum ada data mingguan untuk bulan ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

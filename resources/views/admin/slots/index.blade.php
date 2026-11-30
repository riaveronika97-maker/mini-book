@extends('layouts.dashboard')

@section('title', 'Kelola Slot & Maintenance Admin')

@section('content')
    <div class="mb-page-header mb-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <span class="mb-badge bg-secondary mb-2 d-inline-block">
                <i class="bi bi-tools" aria-hidden="true"></i> Manajemen Jadwal & Slot
            </span>
            <h1 class="mb-page-title">Kelola Slot Lapangan</h1>
            <p class="mb-page-subtitle">Atur status ketersediaan slot atau tandai maintenance untuk tanggal tertentu.</p>
        </div>
        <div>
            <form action="{{ route('admin.slots.index') }}" method="GET" class="d-flex gap-2">
                <input type="date" class="form-control" name="date" value="{{ $date }}">
                <button type="submit" class="btn btn-success fw-bold">
                    <i class="bi bi-calendar-event me-1" aria-hidden="true"></i> Pilih Tanggal
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2" aria-hidden="true"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card mb-card shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold"><i class="bi bi-clock-history me-2 text-success" aria-hidden="true"></i> Daftar Slot Tanggal {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}</h5>
            <span class="badge bg-secondary">{{ $slots->count() }} Slot</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Jam Slot</th>
                            <th>Kategori Tarif</th>
                            <th>Status Saat Ini</th>
                            <th>Keterangan Pemesan</th>
                            <th class="text-end">Aksi Ubah Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($slots as $slot)
                            <tr>
                                <td class="fw-bold fs-5">{{ substr($slot->start_time, 0, 5) }} - {{ substr($slot->end_time, 0, 5) }}</td>
                                <td>{{ $slot->tariffCategory->name ?? 'Reguler' }}</td>
                                <td>
                                    @if($slot->status === 'available')
                                        <span class="badge bg-success">Tersedia</span>
                                    @elseif($slot->status === 'booked')
                                        <span class="badge bg-danger">Terisi (Booked)</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Maintenance</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $activeBooking = $slot->bookings->where('status', '!=', 'Batal')->where('status', '!=', 'Ditolak')->first();
                                    @endphp
                                    {{ $activeBooking ? $activeBooking->customer_name . ' (' . $activeBooking->team_name . ' - ' . $activeBooking->status . ')' : '-' }}
                                </td>
                                <td class="text-end">
                                    @if($slot->status === 'booked')
                                        <span class="text-muted small">Slot terpesan tidak dapat diubah</span>
                                    @else
                                        <form action="{{ route('admin.slots.update', $slot->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @if($slot->status === 'available')
                                                <input type="hidden" name="status" value="maintenance">
                                                <button type="submit" class="btn btn-sm btn-outline-warning text-dark fw-bold" onclick="return confirm('Tandai slot jam {{ substr($slot->start_time, 0, 5) }} sebagai maintenance?')">
                                                    <i class="bi bi-tools me-1" aria-hidden="true"></i> Set Maintenance
                                                </button>
                                            @else
                                                <input type="hidden" name="status" value="available">
                                                <button type="submit" class="btn btn-sm btn-outline-success fw-bold" onclick="return confirm('Buka kembali slot jam {{ substr($slot->start_time, 0, 5) }} menjadi tersedia?')">
                                                    <i class="bi bi-check-circle me-1" aria-hidden="true"></i> Set Tersedia
                                                </button>
                                            @endif
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">Belum ada slot operasional untuk tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

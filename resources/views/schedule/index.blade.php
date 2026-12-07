@extends('layouts.app')

@section('title', 'Jadwal Lapangan')

@section('content')
    <div class="mb-page-header mb-4">
        <span class="mb-badge mb-badge-success mb-2">
            <i class="bi bi-calendar-check" aria-hidden="true"></i> Jadwal Aktif
        </span>
        <h1 class="mb-page-title">Waktunya turun ke lapangan.</h1>
        <p class="mb-page-subtitle">Pilih tanggal dan slot bermain yang tersedia di Minisoccer Ngabang.</p>
    </div>

    <!-- Date Strip -->
    <div class="d-flex overflow-auto gap-2 mb-4 pb-2" role="region" aria-label="Pilihan Tanggal">
        @foreach($dateStrip as $item)
            <a href="{{ route('schedule.index', ['date' => $item['date']]) }}" 
               class="card text-decoration-none flex-shrink-0 text-center p-2 {{ $date === $item['date'] ? 'border-success bg-success text-white' : 'border' }}"
               style="width: 85px; min-height: 75px;">
                <div class="small text-uppercase fw-bold {{ $date === $item['date'] ? 'text-white-50' : 'text-muted' }}">
                    {{ $item['day_short'] }}
                </div>
                <div class="fs-4 fw-bold my-1">
                    {{ $item['day_number'] }}
                </div>
                <div class="small {{ $date === $item['date'] ? 'text-white' : 'text-muted' }}">
                    {{ $item['month_short'] }}
                </div>
            </a>
        @endforeach
    </div>

    <div class="row g-4">
        <!-- Schedule Slots Grid -->
        <div class="col-lg-8">
            <div class="card mb-card">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-clock me-2 text-success" aria-hidden="true"></i> Slot Tanggal {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }}
                    </h5>
                    <span class="badge bg-secondary">{{ $slots->count() }} Slot</span>
                </div>
                <div class="card-body">
                    @if($slots->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="bi bi-calendar-x fs-1 mb-2 d-block" aria-hidden="true"></i>
                            <p class="mb-0">Belum ada slot operasional untuk tanggal ini.</p>
                        </div>
                    @else
                        <div class="row g-3">
                            @foreach($slots as $slot)
                                <div class="col-md-6">
                                    <div class="card h-100 border {{ $slot->status === 'available' ? 'border-light shadow-sm' : 'bg-light text-muted' }}">
                                        <div class="card-body d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="fw-bold fs-5">
                                                    {{ substr($slot->start_time, 0, 5) }} - {{ substr($slot->end_time, 0, 5) }}
                                                </div>
                                                <div class="small text-muted mb-1">
                                                    {{ $slot->tariffCategory->name ?? 'Reguler' }}
                                                </div>
                                                <div class="text-success fw-bold">
                                                    Rp {{ number_format($slot->tariffCategory->regular_price ?? 0, 0, ',', '.') }}
                                                </div>
                                            </div>
                                            <div>
                                                @if($slot->status === 'available')
                                                    <span class="badge bg-success mb-2 d-block">Tersedia</span>
                                                    <a href="{{ route('booking.create', ['slots' => [$slot->id]]) }}" class="btn btn-sm btn-outline-success">
                                                        Pilih
                                                    </a>
                                                @elseif($slot->status === 'booked')
                                                    <span class="badge bg-danger mb-2 d-block">Terisi</span>
                                                    <button type="button" class="btn btn-sm btn-secondary" disabled>Terisi</button>
                                                @else
                                                    <span class="badge bg-warning text-dark mb-2 d-block">Maintenance</span>
                                                    <button type="button" class="btn btn-sm btn-secondary" disabled>Maintenance</button>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Price Reference Panel -->
        <div class="col-lg-4">
            <div class="card mb-card mb-3">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-tag me-2 text-success" aria-hidden="true"></i> Kategori Tarif & Jam
                    </h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        @foreach($tariffCategories as $cat)
                            <li class="list-group-item py-3">
                                <div class="d-flex justify-content-between fw-bold mb-1">
                                    <span>{{ $cat->name }}</span>
                                    <span class="text-success">Rp {{ number_format($cat->regular_price, 0, ',', '.') }}</span>
                                </div>
                                <div class="d-flex justify-content-between small text-muted">
                                    <span>{{ substr($cat->start_time, 0, 5) }} - {{ substr($cat->end_time, 0, 5) }}</span>
                                    <span>Pelajar: Rp {{ number_format($cat->student_price, 0, ',', '.') }} (-20%)</span>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="fw-bold mb-2"><i class="bi bi-info-circle me-1" aria-hidden="true"></i> Informasi Sewa</h5>
                    <p class="small mb-0">Setiap slot berdurasi 1 jam. Pelajar dan mahasiswa berhak mendapatkan diskon khusus dengan mencentang opsi pelajar pada form pemesanan.</p>
                </div>
            </div>
        </div>
    </div>
@endsection
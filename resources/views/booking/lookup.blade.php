@extends('layouts.app')

@section('title', 'Cek Status Booking')

@section('content')
    <div class="mb-page-header mb-4">
        <span class="mb-badge mb-badge-pending mb-2">
            <i class="bi bi-search" aria-hidden="true"></i> Cek Pesanan
        </span>
        <h1 class="mb-page-title">Cek status pemesanan</h1>
        <p class="mb-page-subtitle">Masukkan kode booking atau nomor WhatsApp untuk melihat status pesanan Anda.</p>
    </div>

    <div class="row justify-content-center mb-4">
        <div class="col-md-8">
            <div class="card mb-card shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('booking.lookup') }}" method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control form-control-lg" id="keyword" name="keyword" value="{{ $keyword ?? '' }}" placeholder="Masukkan Kode Booking (mis: MB-...) atau Nomor WhatsApp" required>
                            <button type="submit" class="btn btn-success px-4 fw-bold">
                                <i class="bi bi-search me-1" aria-hidden="true"></i> Cari Pesanan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(isset($keyword) && $keyword !== '')
        <div class="row justify-content-center">
            <div class="col-md-8">
                @if($bookings->isEmpty())
                    <div class="card mb-card text-center py-5">
                        <div class="card-body">
                            <i class="bi bi-search fs-1 text-muted mb-3 d-block" aria-hidden="true"></i>
                            <h5 class="fw-bold">Pesanan Tidak Ditemukan</h5>
                            <p class="text-muted mb-0">Tidak ada data pemesanan yang cocok dengan kata kunci "{{ $keyword }}". Pastikan kode booking atau nomor WhatsApp sudah benar.</p>
                        </div>
                    </div>
                @else
                    <h5 class="fw-bold mb-3">Hasil Pencarian ({{ $bookings->count() }})</h5>
                    @foreach($bookings as $booking)
                        <div class="card mb-card mb-4 shadow-sm">
                            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <span class="fw-bold text-success fs-5 me-2">{{ $booking->booking_code }}</span>
                                    <span class="badge 
                                        @if($booking->status === 'Menunggu Verifikasi') bg-warning text-dark 
                                        @elseif($booking->status === 'Disetujui/Lunas') bg-success 
                                        @elseif($booking->status === 'Batal') bg-danger 
                                        @else bg-secondary @endif">
                                        {{ $booking->status }}
                                    </span>
                                </div>
                                <div class="small text-muted">
                                    Dibuat: {{ $booking->created_at->format('d M Y H:i') }}
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col-sm-6">
                                        <p class="mb-1 text-muted small">Nama Pemesan / Tim:</p>
                                        <p class="fw-bold mb-2">{{ $booking->customer_name }} ({{ $booking->team_name }})</p>
                                        <p class="mb-1 text-muted small">Nomor WhatsApp:</p>
                                        <p class="fw-bold mb-0">{{ $booking->whatsapp }}</p>
                                    </div>
                                    <div class="col-sm-6 text-sm-end">
                                        <p class="mb-1 text-muted small">Total Pembayaran:</p>
                                        <p class="fw-bold text-success fs-5 mb-2">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                                        @if($booking->payment_proof)
                                            <a href="{{ route('booking.proof', ['code' => $booking->booking_code]) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-file-earmark-image me-1" aria-hidden="true"></i> Lihat Bukti Transfer
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <hr>

                                <h6 class="fw-bold mb-2 small text-uppercase text-muted">Slot Lapangan Dipesan:</h6>
                                <ul class="list-group list-group-flush mb-3">
                                    @foreach($booking->bookingSlots as $bs)
                                        <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center small">
                                            <div>
                                                <span class="fw-bold">{{ \Carbon\Carbon::parse($bs->slot->date)->translatedFormat('d M Y') }}</span>
                                                <span class="text-muted ms-2">({{ substr($bs->slot->start_time, 0, 5) }} - {{ substr($bs->slot->end_time, 0, 5) }})</span>
                                            </div>
                                            <div class="fw-bold">
                                                Rp {{ number_format($bs->price_snapshot, 0, ',', '.') }}
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>

                                <div class="d-flex justify-content-end">
                                    <a href="{{ route('booking.success', ['code' => $booking->booking_code]) }}" class="btn btn-sm btn-success">
                                        <i class="bi bi-eye me-1" aria-hidden="true"></i> Detail Lengkap
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    @endif
@endsection
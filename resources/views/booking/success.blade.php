@extends('layouts.app')

@section('title', 'Detail & Status Booking')

@push('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }

        #print-area,
        #print-area * {
            visibility: visible;
        }

        #print-area {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }

        .no-print {
            display: none !important;
        }

        .card,
        .mb-card {
            box-shadow: none !important;
            border: 1px solid #dee2e6 !important;
            background: #ffffff !important;
        }
    }
</style>
@endpush

@section('content')
    <div class="mb-page-header mb-4 no-print">
        <span class="mb-badge mb-badge-pending mb-2">
            <i class="bi bi-check-circle" aria-hidden="true"></i> Status Pemesanan
        </span>
        <h1 class="mb-page-title">Detail pemesanan</h1>
        <p class="mb-page-subtitle">Simpan kode booking Anda untuk memantau status verifikasi pembayaran.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-8">
            @if(session('success'))
                <div class="alert alert-success mb-4 no-print">
                    {{ session('success') }}
                </div>
            @endif

            @if(!$booking)
                <div class="card mb-card text-center py-5">
                    <div class="card-body">
                        <h5 class="fw-bold">Data Pemesanan Tidak Ditemukan</h5>
                        <p class="text-muted mb-3">Kode booking tidak valid atau belum dimasukkan.</p>
                        <a href="{{ route('booking.lookup') }}" class="btn btn-success">
                            Cek Status Booking
                        </a>
                    </div>
                </div>
            @else
                <div id="print-area">
                    <div class="card mb-card shadow-sm mb-4">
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
                                        <a href="{{ route('booking.proof', ['code' => $booking->booking_code]) }}" target="_blank" class="btn btn-sm btn-outline-primary no-print">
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

                            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center no-print">
                                <a href="{{ route('schedule.index') }}" class="btn btn-sm btn-outline-secondary">
                                    Kembali ke Jadwal
                                </a>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-dark">
                                        <i class="bi bi-printer me-1" aria-hidden="true"></i> Cetak Kode Booking
                                    </button>
                                    <a href="{{ route('booking.lookup', ['keyword' => $booking->booking_code]) }}" class="btn btn-sm btn-success">
                                        Cek di Pencarian
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
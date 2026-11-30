@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card mb-card text-center py-4">
                <div class="card-body">
                    <div class="mb-3 text-success">
                        <i class="bi bi-check-circle-fill display-1" aria-hidden="true"></i>
                    </div>
                    <h1 class="h3 fw-bold mb-2">Pemesanan Berhasil Dikirim!</h1>
                    <p class="text-muted mb-4">Terima kasih telah melakukan pemesanan lapangan di Minisoccer Ngabang.</p>

                    <div class="card bg-light border-0 p-3 mb-4 mx-auto text-start" style="max-width: 450px;">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Kode Booking:</span>
                            <span class="fw-bold text-success fs-5">{{ $booking->booking_code }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Nama Pemesan:</span>
                            <span class="fw-bold">{{ $booking->customer_name }} ({{ $booking->team_name }})</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Status:</span>
                            <span class="badge bg-warning text-dark">{{ $booking->status }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Total Pembayaran:</span>
                            <span class="fw-bold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="d-flex justify-content-center gap-3">
                        <a href="{{ route('schedule.index') }}" class="btn btn-outline-primary">
                            <i class="bi bi-calendar3 me-1" aria-hidden="true"></i> Lihat Jadwal Lain
                        </a>
                        <a href="{{ route('booking.lookup') }}" class="btn btn-success">
                            <i class="bi bi-search me-1" aria-hidden="true"></i> Cek Status Booking
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

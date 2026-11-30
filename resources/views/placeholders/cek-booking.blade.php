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

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card mb-card">
                <div class="card-body p-4">
                    <form action="{{ route('booking.success') }}" method="GET">
                        <div class="mb-3">
                            <label for="code" class="form-label fw-bold">Kode Booking</label>
                            <input type="text" class="form-control" id="code" name="code" placeholder="Contoh: MB-20261130-ABCD" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100 py-2 fw-bold">
                            <i class="bi bi-search me-1" aria-hidden="true"></i> Cari Pesanan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

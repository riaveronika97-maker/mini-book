@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            @if(!$booking)
                <div class="card mb-card text-center py-5">
                    <div class="card-body">
                        <i class="bi bi-exclamation-circle fs-1 text-warning mb-3 d-block" aria-hidden="true"></i>
                        <h2 class="h4 fw-bold mb-2">Data Pemesanan Tidak Ditemukan</h2>
                        <p class="text-muted mb-4">Kode booking "{{ $code ?? '' }}" tidak ditemukan dalam sistem.</p>
                        <a href="{{ route('booking.lookup') }}" class="btn btn-success">
                            <i class="bi bi-search me-1" aria-hidden="true"></i> Cek Status Booking
                        </a>
                    </div>
                </div>
            @else
                <div class="card mb-card shadow-sm">
                    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                        <div>
                            <span class="badge bg-success mb-1">Pesanan Dibuat</span>
                            <h1 class="h4 fw-bold mb-0">Detail Pesanan {{ $booking->booking_code }}</h1>
                        </div>
                        <span class="badge 
                            @if($booking->status === 'Menunggu Verifikasi') bg-warning text-dark 
                            @elseif($booking->status === 'Disetujui/Lunas') bg-success 
                            @elseif($booking->status === 'Batal') bg-danger 
                            @else bg-secondary @endif fs-6">
                            {{ $booking->status }}
                        </span>
                    </div>
                    <div class="card-body p-4">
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

                        <div class="row mb-4">
                            <div class="col-sm-6">
                                <p class="text-muted small mb-1">Nama Pemesan / Tim:</p>
                                <p class="fw-bold fs-5 mb-3">{{ $booking->customer_name }} ({{ $booking->team_name }})</p>
                                <p class="text-muted small mb-1">Nomor WhatsApp:</p>
                                <p class="fw-bold mb-0">{{ $booking->whatsapp }}</p>
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                <p class="text-muted small mb-1">Total Pembayaran:</p>
                                <p class="fw-bold text-success fs-4 mb-2">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</p>
                                <p class="text-muted small mb-1">Batas Waktu Verifikasi:</p>
                                <p class="fw-bold mb-0 text-danger">{{ $booking->expires_at ? $booking->expires_at->format('d M Y H:i') : '-' }}</p>
                            </div>
                        </div>

                        <hr>

                        <h5 class="fw-bold mb-3"><i class="bi bi-calendar-check me-2 text-success" aria-hidden="true"></i> Slot Lapangan Dipesan</h5>
                        <ul class="list-group list-group-flush mb-4">
                            @foreach($booking->bookingSlots as $bs)
                                <li class="list-group-item px-0 py-3 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold">{{ \Carbon\Carbon::parse($bs->slot->date)->translatedFormat('d F Y') }}</div>
                                        <div class="small text-muted">{{ substr($bs->slot->start_time, 0, 5) }} - {{ substr($bs->slot->end_time, 0, 5) }} ({{ $bs->slot->tariffCategory->name ?? 'Reguler' }})</div>
                                    </div>
                                    <div class="fw-bold text-success">
                                        Rp {{ number_format($bs->price_snapshot, 0, ',', '.') }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        @if($booking->payment_proof)
                            <div class="mb-4">
                                <h6 class="fw-bold mb-2">Bukti Transfer:</h6>
                                <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-file-earmark-image me-1" aria-hidden="true"></i> Lihat Bukti Transfer (Gambar)
                                </a>
                            </div>
                        @endif

                        @if(!in_array($booking->status, ['Batal', 'Ditolak']))
                            <div class="card border-danger mb-4">
                                <div class="card-body">
                                    <h6 class="fw-bold text-danger mb-2"><i class="bi bi-exclamation-triangle me-1" aria-hidden="true"></i> Batalkan Pesanan</h6>
                                    <p class="small text-muted mb-3">
                                        @if($booking->status === 'Disetujui/Lunas')
                                            Perhatian: Pesanan yang sudah disetujui/lunas akan dikenai <strong>denda pembatalan 50%</strong> dari total pembayaran, dan sisa 50% refund dicatat untuk pengembalian manual.
                                        @else
                                            Pembatalan pesanan yang masih menunggu verifikasi tidak dikenai denda.
                                        @endif
                                    </p>
                                    <form action="{{ route('booking.cancel', ['code' => $booking->booking_code]) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="cancellation_reason" class="form-label small fw-bold">Alasan Pembatalan <span class="text-danger">*</span></label>
                                            <textarea class="form-control @error('cancellation_reason') is-invalid @enderror" id="cancellation_reason" name="cancellation_reason" rows="2" required placeholder="Tuliskan alasan pembatalan pesanan...">{{ old('cancellation_reason') }}</textarea>
                                            @error('cancellation_reason')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="form-check mb-3">
                                            <input class="form-check-input @error('agree_penalty') is-invalid @enderror" type="checkbox" value="1" id="agree_penalty" name="agree_penalty" required>
                                            <label class="form-check-label small" for="agree_penalty">
                                                Saya memahami dan menyetujui ketentuan pembatalan serta pemotongan denda (jika berlaku). <span class="text-danger">*</span>
                                            </label>
                                            @error('agree_penalty')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <button type="submit" class="btn btn-danger btn-sm fw-bold">
                                            <i class="bi bi-x-circle me-1" aria-hidden="true"></i> Konfirmasi Batalkan Pesanan
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endif

                        <div class="d-flex justify-content-between gap-3 pt-3 border-top">
                            <a href="{{ route('schedule.index') }}" class="btn btn-outline-primary">
                                <i class="bi bi-calendar3 me-1" aria-hidden="true"></i> Jadwal Lapangan
                            </a>
                            <a href="{{ route('booking.lookup') }}" class="btn btn-success">
                                <i class="bi bi-search me-1" aria-hidden="true"></i> Cek Status Booking Lain
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

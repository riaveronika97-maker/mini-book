@extends('layouts.app')

@section('title', 'Form Pemesanan Lapangan')

@section('content')
    <div class="mb-page-header mb-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="{{ route('schedule.index') }}">Jadwal</a></li>
                <li class="breadcrumb-item active" aria-current="page">Form Pemesanan</li>
            </ol>
        </nav>
        <h1 class="mb-page-title">Form pemesanan lapangan</h1>
        <p class="mb-page-subtitle">Lengkapi data diri dan unggah bukti transfer untuk menyelesaikan pesanan.</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2" aria-hidden="true"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('booking.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @foreach($slotIds as $sId)
            <input type="hidden" name="slot_ids[]" value="{{ $sId }}">
        @endforeach

        <div class="row g-4">
            <!-- Form Input Section -->
            <div class="col-lg-7">
                <div class="card mb-card mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-person-badge me-2 text-success" aria-hidden="true"></i> Data Pemesan</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="customer_name" class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Contoh: Budi Santoso">
                            @error('customer_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="team_name" class="form-label fw-bold">Nama Tim / Komunitas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('team_name') is-invalid @enderror" id="team_name" name="team_name" value="{{ old('team_name') }}" required placeholder="Contoh: Garuda FC">
                            @error('team_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="whatsapp" class="form-label fw-bold">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('whatsapp') is-invalid @enderror" id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="Contoh: 081234567890">
                            @error('whatsapp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" value="1" id="is_student" name="is_student" {{ old('is_student') ? 'checked' : '' }}>
                            <label class="form-check-label fw-bold" for="is_student">
                                Pelajar / Mahasiswa (Diskon Khusus 20%)
                            </label>
                            <div class="form-text">Pilih opsi ini jika Anda pelajar/mahasiswa aktif (berlaku tarif khusus pelajar).</div>
                        </div>
                    </div>
                </div>

                <div class="card mb-card">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-credit-card me-2 text-success" aria-hidden="true"></i> Pembayaran & Bukti Transfer</h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-light border mb-4">
                            <h6 class="fw-bold mb-2">Informasi Rekening Pembayaran:</h6>
                            <p class="mb-1">Bank <strong>{{ $bankName }}</strong>: <code class="fs-6 fw-bold text-dark">{{ $bankAccount }}</code></p>
                            <p class="mb-0 text-muted small">Atas Nama: {{ $bankHolder }}</p>
                        </div>

                        <div class="mb-3">
                            <label for="payment_proof" class="form-label fw-bold">Unggah Bukti Transfer <span class="text-danger">*</span></label>
                            <input type="file" class="form-control @error('payment_proof') is-invalid @enderror" id="payment_proof" name="payment_proof" accept="image/jpeg,image/png" required>
                            <div class="form-text">Format: JPG, PNG. Maksimal ukuran file: 5 MB.</div>
                            @error('payment_proof')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-check mt-4">
                            <input class="form-check-input @error('agree_terms') is-invalid @enderror" type="checkbox" value="1" id="agree_terms" name="agree_terms" required>
                            <label class="form-check-label small" for="agree_terms">
                                Saya menyetujui ketentuan pemesanan dan kebijakan pembatalan (booking yang dibatalkan dikenai denda 50% dari total pembayaran). <span class="text-danger">*</span>
                            </label>
                            @error('agree_terms')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Sidebar -->
            <div class="col-lg-5">
                <div class="card mb-card sticky-top" style="top: 20px;">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-receipt me-2 text-success" aria-hidden="true"></i> Ringkasan Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush mb-3">
                            @foreach($slots as $slot)
                                <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-bold">{{ \Carbon\Carbon::parse($slot->date)->translatedFormat('d M Y') }}</div>
                                        <div class="small text-muted">{{ substr($slot->start_time, 0, 5) }} - {{ substr($slot->end_time, 0, 5) }} ({{ $slot->tariffCategory->name ?? 'Reguler' }})</div>
                                    </div>
                                    <div class="text-end fw-bold">
                                        Rp {{ number_format($slot->tariffCategory->regular_price ?? 0, 0, ',', '.') }}
                                    </div>
                                </li>
                            @endforeach
                        </ul>

                        <hr>

                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Slot:</span>
                            <span class="fw-bold">{{ $slots->count() }} Jam</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 fs-5">
                            <span class="fw-bold">Total Pembayaran:</span>
                            <span class="fw-bold text-success">
                                Rp {{ number_format($regularTotal, 0, ',', '.') }}
                            </span>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-3 fw-bold shadow-sm">
                            <i class="bi bi-send-check me-2" aria-hidden="true"></i> Kirim Pesanan Sekarang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

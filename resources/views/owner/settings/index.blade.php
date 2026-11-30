@extends('layouts.dashboard')

@section('title', 'Pengaturan Owner - MiniBook')

@section('content')
    <div class="mb-page-header mb-4">
        <span class="mb-badge bg-danger mb-2 d-inline-block">
            <i class="bi bi-gear-fill" aria-hidden="true"></i> Panel Khusus Owner
        </span>
        <h1 class="mb-page-title">Pengaturan Sistem & Tarif</h1>
        <p class="mb-page-subtitle">Kelola kategori tarif harga, informasi rekening bank, denda pembatalan, dan batas waktu hold pesanan.</p>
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

    <form action="{{ route('owner.settings.update') }}" method="POST">
        @csrf
        <div class="row g-4">
            <!-- Tariff Categories Settings -->
            <div class="col-lg-7">
                <div class="card mb-card shadow-sm h-100">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-tags me-2 text-success" aria-hidden="true"></i> Pengaturan Kategori Tarif & Harga</h5>
                    </div>
                    <div class="card-body">
                        <p class="text-muted small mb-4">Ubah tarif reguler dan tarif pelajar (-20%) per jam untuk masing-masing kategori waktu.</p>

                        @foreach($tariffs as $index => $tariff)
                            <input type="hidden" name="tariffs[{{ $index }}][id]" value="{{ $tariff->id }}">
                            <div class="card bg-light border-0 p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold mb-0 text-success">{{ $tariff->name }}</h6>
                                    <span class="badge bg-secondary">{{ substr($tariff->start_time, 0, 5) }} - {{ substr($tariff->end_time, 0, 5) }}</span>
                                </div>
                                <div class="row g-3">
                                    <div class="col-sm-6">
                                        <label class="form-label small fw-bold">Tarif Reguler (Rp)</label>
                                        <input type="number" step="1000" class="form-control" name="tariffs[{{ $index }}][regular_price]" value="{{ old('tariffs.'.$index.'.regular_price', $tariff->regular_price) }}" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="form-label small fw-bold">Tarif Pelajar (Rp)</label>
                                        <input type="number" step="1000" class="form-control" name="tariffs[{{ $index }}][student_price]" value="{{ old('tariffs.'.$index.'.student_price', $tariff->student_price) }}" required>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- General Settings (Bank, Penalty, Hold) -->
            <div class="col-lg-5">
                <div class="card mb-card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-credit-card me-2 text-success" aria-hidden="true"></i> Rekening Pembayaran</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="bank_name" class="form-label fw-bold small">Nama Bank</label>
                            <input type="text" class="form-control" id="bank_name" name="bank_name" value="{{ old('bank_name', $bankName) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="bank_account" class="form-label fw-bold small">Nomor Rekening</label>
                            <input type="text" class="form-control" id="bank_account" name="bank_account" value="{{ old('bank_account', $bankAccount) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="bank_holder" class="form-label fw-bold small">Atas Nama Rekening</label>
                            <input type="text" class="form-control" id="bank_holder" name="bank_holder" value="{{ old('bank_holder', $bankHolder) }}" required>
                        </div>
                    </div>
                </div>

                <div class="card mb-card shadow-sm mb-4">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold"><i class="bi bi-sliders me-2 text-success" aria-hidden="true"></i> Kebijakan & Hold Pesanan</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="cancellation_penalty_percentage" class="form-label fw-bold small">Persentase Denda Pembatalan (%)</label>
                            <input type="number" min="0" max="100" class="form-control" id="cancellation_penalty_percentage" name="cancellation_penalty_percentage" value="{{ old('cancellation_penalty_percentage', $cancellationPenalty) }}" required>
                            <div class="form-text">Persentase pemotongan denda dari total pembayaran untuk booking lunas yang dibatalkan.</div>
                        </div>
                        <div class="mb-3">
                            <label for="hold_hours" class="form-label fw-bold small">Batas Hold Pending (Jam)</label>
                            <input type="number" min="1" max="168" class="form-control" id="hold_hours" name="hold_hours" value="{{ old('hold_hours', $holdHours) }}" required>
                            <div class="form-text">Batas waktu penahanan slot untuk pesanan menunggu verifikasi sebelum kadaluarsa otomatis.</div>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-3 fw-bold shadow-sm mt-3">
                            <i class="bi bi-save me-1" aria-hidden="true"></i> Simpan Pengaturan Owner
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

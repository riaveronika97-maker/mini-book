@extends('layouts.dashboard')

@section('title', 'Verifikasi Pembayaran Admin')

@section('content')
    <div class="mb-page-header mb-4">
        <span class="mb-badge bg-warning text-dark mb-2 d-inline-block">
            <i class="bi bi-shield-check" aria-hidden="true"></i> Verifikasi Transaksi
        </span>
        <h1 class="mb-page-title">Verifikasi Pembayaran</h1>
        <p class="mb-page-subtitle">Periksa bukti transfer dan setujui atau tolak pesanan yang masuk.</p>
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
            <h5 class="mb-0 fw-bold"><i class="bi bi-hourglass-split me-2 text-warning" aria-hidden="true"></i> Daftar Menunggu Verifikasi</h5>
            <span class="badge bg-warning text-dark">{{ $bookings->total() }} Pesanan</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Kode & Tanggal</th>
                            <th>Pemesan / Tim</th>
                            <th>WhatsApp</th>
                            <th>Total Bayar</th>
                            <th>Bukti Transfer</th>
                            <th class="text-end">Aksi Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $booking)
                            <tr>
                                <td>
                                    <div class="fw-bold text-success">{{ $booking->booking_code }}</div>
                                    <div class="small text-muted">{{ $booking->created_at->format('d M Y H:i') }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $booking->customer_name }}</div>
                                    <div class="small text-muted">{{ $booking->team_name }}</div>
                                </td>
                                <td>{{ $booking->whatsapp }}</td>
                                <td class="fw-bold">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                                <td>
                                    @if($booking->payment_proof)
                                        <a href="{{ asset('storage/' . $booking->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-image me-1" aria-hidden="true"></i> Lihat Bukti
                                        </a>
                                    @else
                                        <span class="text-muted small">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="d-flex justify-content-end gap-2">
                                        <!-- Approve Form -->
                                        <form action="{{ route('admin.verification.approve', $booking->id) }}" method="POST" onsubmit="return confirm('Setujui pembayaran pesanan {{ $booking->booking_code }}?')">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success fw-bold">
                                                <i class="bi bi-check-lg me-1" aria-hidden="true"></i> Setujui
                                            </button>
                                        </form>

                                        <!-- Reject Button triggering Modal -->
                                        <button type="button" class="btn btn-sm btn-danger fw-bold" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $booking->id }}">
                                            <i class="bi bi-x-lg me-1" aria-hidden="true"></i> Tolak
                                        </button>
                                    </div>

                                    <!-- Reject Modal -->
                                    <div class="modal fade text-start" id="rejectModal{{ $booking->id }}" tabindex="-1" aria-labelledby="rejectModalLabel{{ $booking->id }}" aria-hidden="true">
                                        <div class="modal-dialog">
                                            <form action="{{ route('admin.verification.reject', $booking->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title fw-bold" id="rejectModalLabel{{ $booking->id }}">Tolak Pembayaran {{ $booking->booking_code }}</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <div class="mb-3">
                                                            <label for="admin_notes{{ $booking->id }}" class="form-label fw-bold small">Alasan Penolakan <span class="text-danger">*</span></label>
                                                            <textarea class="form-control" id="admin_notes{{ $booking->id }}" name="admin_notes" rows="3" required placeholder="Contoh: Bukti transfer tidak valid / nominal kurang..."></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                                                        <button type="submit" class="btn btn-danger btn-sm fw-bold">Konfirmasi Tolak</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-check2-all fs-1 text-success mb-2 d-block" aria-hidden="true"></i>
                                    Tidak ada pesanan yang menunggu verifikasi saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($bookings->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $bookings->links() }}
            </div>
        @endif
    </div>
@endsection

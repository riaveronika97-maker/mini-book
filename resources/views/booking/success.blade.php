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

                            <hr>

                            <!-- Task 8.4: Timeline Status / System Message -->
                            <h6 class="fw-bold mb-3 small text-uppercase text-muted"><i class="bi bi-clock-history me-1" aria-hidden="true"></i> Riwayat Status & Pesan Sistem:</h6>
                            @php
                                $histories = $booking->statusHistories()->latest()->get();
                            @endphp
                            @if($histories->isNotEmpty())
                                <ul class="list-group list-group-flush mb-3 small">
                                    @foreach($histories as $history)
                                        <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-start">
                                            <div>
                                                <div class="fw-bold text-success">
                                                    {{ $history->from_status ?? 'Dibuat' }} &rarr; {{ $history->to_status }}
                                                </div>
                                                @if($history->notes)
                                                    <div class="text-muted mt-1" style="white-space: pre-line;">{{ $history->notes }}</div>
                                                @endif
                                            </div>
                                            <div class="text-muted text-end" style="min-width: 120px;">
                                                {{ $history->created_at->format('d M Y H:i') }}
                                            </div>
                                        </li>
                                    @endforeach
                                </ul>
                            @else
                                <ul class="list-group list-group-flush mb-3 small">
                                    <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="fw-bold text-success">Pesanan Dibuat</span>
                                            <div class="text-muted mt-1">Status awal: {{ $booking->status }}</div>
                                        </div>
                                        <div class="text-muted text-end">
                                            {{ $booking->created_at->format('d M Y H:i') }}
                                        </div>
                                    </li>
                                </ul>
                            @endif

                            <!-- Task 8.2: Share Booking Buttons (No Print) -->
                            <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center no-print mt-4 pt-3 border-top">
                                <a href="{{ route('schedule.index') }}" class="btn btn-sm btn-outline-secondary">
                                    Kembali ke Jadwal
                                </a>
                                <div class="d-flex flex-wrap gap-2">
                                    <button type="button" class="btn btn-sm btn-outline-primary" id="btn-copy-link" data-url="{{ route('booking.success', ['code' => $booking->booking_code]) }}">
                                        <i class="bi bi-clipboard me-1" aria-hidden="true"></i> Salin Link
                                    </button>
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

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const copyBtn = document.getElementById('btn-copy-link');
        if (copyBtn) {
            copyBtn.addEventListener('click', () => {
                const url = copyBtn.dataset.url || window.location.href;
                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(url).then(() => {
                        if (window.MiniBook && typeof window.MiniBook.toast === 'function') {
                            window.MiniBook.toast('Tautan pemesanan berhasil disalin ke clipboard!', 'success');
                        } else {
                            alert('Tautan pemesanan berhasil disalin!');
                        }
                    }).catch(() => {
                        fallbackCopy(url);
                    });
                } else {
                    fallbackCopy(url);
                }
            });
        }

        function fallbackCopy(text) {
            const textArea = document.createElement('textarea');
            textArea.value = text;
            textArea.style.position = 'fixed';
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                document.execCommand('copy');
                if (window.MiniBook && typeof window.MiniBook.toast === 'function') {
                    window.MiniBook.toast('Tautan pemesanan berhasil disalin!', 'success');
                } else {
                    alert('Tautan pemesanan berhasil disalin!');
                }
            } catch (err) {
                alert('Gagal menyalin tautan.');
            }
            document.body.removeChild(textArea);
        }
    });
</script>
@endpush

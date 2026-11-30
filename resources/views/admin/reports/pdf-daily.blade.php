<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Harian Minisoccer Ngabang - {{ $date }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #23332f; font-size: 14px; line-height: 1.4; }
        .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #087f65; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #087f65; font-size: 22px; }
        .header p { margin: 5px 0 0; color: #7b8986; font-size: 13px; }
        .kpi-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .kpi-table td { background: #f5f7f8; padding: 10px; border: 1px solid #e4e9e8; width: 25%; text-align: center; }
        .kpi-title { font-size: 11px; text-transform: uppercase; color: #7b8986; font-weight: bold; }
        .kpi-val { font-size: 16px; font-weight: bold; color: #087f65; margin-top: 4px; }
        table.data { width: 100%; border-collapse: collapse; margin-top: 15px; }
        table.data th, table.data td { border: 1px solid #dcdcdc; padding: 8px 10px; text-align: left; font-size: 12px; }
        table.data th { background-color: #087f65; color: #ffffff; }
        .badge { padding: 3px 6px; border-radius: 4px; font-size: 10px; font-weight: bold; }
        .badge-success { background: #e8f6f0; color: #087f65; }
        .badge-danger { background: #fff0f2; color: #d9534f; }
    </style>
</head>
<body>
    <div class="header">
        <h1>MINISOCCER NGABANG - LAPORAN HARIAN</h1>
        <p>Tanggal: {{ \Carbon\Carbon::parse($date)->translatedFormat('d F Y') }} | Dicetak pada: {{ now()->format('d-m-Y H:i') }}</p>
    </div>

    <table class="kpi-table">
        <tr>
            <td>
                <div class="kpi-title">Pendapatan Lunas</div>
                <div class="kpi-val">Rp {{ number_format($dailyRevenue, 0, ',', '.') }}</div>
            </td>
            <td>
                <div class="kpi-title">Okupansi Slot</div>
                <div class="kpi-val">{{ $occupancyRate }}%</div>
            </td>
            <td>
                <div class="kpi-title">Slot Terisi</div>
                <div class="kpi-val">{{ $occupiedSlots }} / {{ $totalSlots }}</div>
            </td>
            <td>
                <div class="kpi-title">Total Pesanan</div>
                <div class="kpi-val">{{ $dayBookings->count() }}</div>
            </td>
        </tr>
    </table>

    <h3 style="font-size: 14px; margin-top: 20px; border-left: 4px solid #087f65; padding-left: 8px;">Daftar Pesanan & Transaksi</h3>
    <table class="data">
        <thead>
            <tr>
                <th>Kode Booking</th>
                <th>Pemesan / Tim</th>
                <th>WhatsApp</th>
                <th>Total Bayar</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dayBookings as $booking)
                <tr>
                    <td><strong>{{ $booking->booking_code }}</strong></td>
                    <td>{{ $booking->customer_name }} ({{ $booking->team_name }})</td>
                    <td>{{ $booking->whatsapp }}</td>
                    <td>Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</td>
                    <td>{{ $booking->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; color: #7b8986;">Tidak ada pesanan pada tanggal ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

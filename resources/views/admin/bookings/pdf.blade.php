<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pemesanan Hotel</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #0056b3;
            padding-bottom: 10px;
        }
        .header img {
            max-height: 60px;
            margin-bottom: 10px;
        }
        .header h1 {
            color: #0056b3;
            margin: 0 0 5px 0;
            font-size: 24px;
        }
        .header p {
            margin: 0;
            color: #666;
            font-size: 14px;
        }
        .report-meta {
            margin-bottom: 20px;
        }
        .report-meta table {
            width: 100%;
            border: none;
        }
        .report-meta td {
            padding: 3px 0;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .data-table th, .data-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .data-table th {
            background-color: #0056b3;
            color: white;
            font-weight: bold;
        }
        .data-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .status-badge {
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .status-confirmed { background-color: #d1e7dd; color: #0f5132; }
        .status-pending { background-color: #fff3cd; color: #856404; }
        .status-cancelled { background-color: #f8d7da; color: #842029; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .footer {
            margin-top: 50px;
            text-align: right;
            font-size: 12px;
            color: #666;
        }
        .footer p { margin: 5px 0; }
        .signature-line {
            display: inline-block;
            width: 200px;
            border-bottom: 1px solid #333;
            margin-top: 40px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Grand Emerald Hotel</h1>
        <p>Jl. Jendral Sudirman No. 123, Jakarta Pusat, Indonesia</p>
        <p>Telepon: +62 21 555-0198 | Email: info@grandemerald.com</p>
    </div>

    <div class="report-meta">
        <table>
            <tr>
                <td style="width: 15%;"><strong>Judul Laporan</strong></td>
                <td style="width: 35%;">: Rekapitulasi Pemesanan Kamar</td>
                <td style="width: 15%;"><strong>Tanggal Cetak</strong></td>
                <td style="width: 35%;">: {{ \Carbon\Carbon::now()->translatedFormat('d F Y H:i') }}</td>
            </tr>
            <tr>
                <td><strong>Periode</strong></td>
                <td>: {{ $period }}</td>
                <td><strong>Dicetak Oleh</strong></td>
                <td>: {{ auth()->user()->name ?? 'Administrator' }}</td>
            </tr>
        </table>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 15%;">Kode Booking</th>
                <th style="width: 15%;">Nama Tamu</th>
                <th style="width: 15%;">Kamar</th>
                <th style="width: 20%;">Tanggal Menginap</th>
                <th style="width: 10%;">Status</th>
                <th style="width: 20%;" class="text-right">Total Biaya (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @php $totalRevenue = 0; @endphp
            @forelse($bookings as $index => $booking)
                @if($booking->status == 'confirmed')
                    @php $totalRevenue += $booking->total_price; @endphp
                @endif
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td><strong>{{ $booking->booking_code }}</strong></td>
                    <td>{{ $booking->user->name ?? 'Tamu' }}</td>
                    <td>
                        @foreach($booking->bookingDetails as $detail)
                            {{ $detail->room->name }}<br>
                        @endforeach
                    </td>
                    <td>
                        <small>In: {{ \Carbon\Carbon::parse($booking->checkin_date)->format('d/m/Y') }}</small><br>
                        <small>Out: {{ \Carbon\Carbon::parse($booking->checkout_date)->format('d/m/Y') }}</small>
                    </td>
                    <td class="text-center">
                        <span class="status-badge status-{{ $booking->status }}">
                            {{ $booking->status == 'confirmed' ? 'Dikonfirmasi' : ($booking->status == 'cancelled' ? 'Dibatalkan' : 'Tertunda') }}
                        </span>
                    </td>
                    <td class="text-right">{{ number_format($booking->total_price, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data pemesanan pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="6" class="text-right">Total Pendapatan Bersih (Hanya Konfirmasi)</th>
                <th class="text-right">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <div class="footer">
        <p>Jakarta, {{ \Carbon\Carbon::now()->translatedFormat('d F Y') }}</p>
        <p>Manajer Operasional</p>
        <div class="signature-line"></div>
        <p>( _______________________ )</p>
    </div>

</body>
</html>

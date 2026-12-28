<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Riwayat Stok Masuk ATK</title>

    <style>
        @page { margin: 1.6cm 1.8cm 1.8cm; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10px;
            margin: 0;
            padding: 0;
            color: #000;
        }

        .report-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 12px 0 4px;
        }

        .filter-info {
            text-align: center;
            font-size: 10px;
            margin-bottom: 12px;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }

        .summary td {
            border: 1px solid #cbd5e1;
            padding: 5px 8px;
            font-size: 9.5px;
            width: 25%;
        }

        .summary strong {
            display: block;
            font-size: 8px;
            text-transform: uppercase;
            color: #475569;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        .data-table th,
        .data-table td {
            border: 1px solid #000;
            padding: 5px 6px;
            font-size: 9px;
            vertical-align: top;
        }

        .data-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }

        .text-center { text-align: center; }
        .text-right { text-align: right; }

        .footer {
            margin-top: 14px;
            text-align: right;
            font-size: 9px;
        }
    </style>
</head>

<body>
    @include('pdf.partials.letterhead')

    <div class="report-title">Laporan Riwayat Stok Masuk ATK</div>

    <div class="filter-info">
        @if ($startDate && $endDate)
            <strong>Periode:</strong>
            {{ \Illuminate\Support\Carbon::parse($startDate)->format('d/m/Y') }}
            –
            {{ \Illuminate\Support\Carbon::parse($endDate)->format('d/m/Y') }}
        @elseif ($startDate)
            <strong>Sejak:</strong> {{ \Illuminate\Support\Carbon::parse($startDate)->format('d/m/Y') }}
        @elseif ($endDate)
            <strong>Sampai:</strong> {{ \Illuminate\Support\Carbon::parse($endDate)->format('d/m/Y') }}
        @else
            <em>Menampilkan seluruh data</em>
        @endif
        @if ($q !== '')
            | <strong>Pencarian:</strong> {{ $q }}
        @endif
    </div>

    <table class="summary">
        <tr>
            <td><strong>Jumlah Transaksi</strong>{{ number_format($summary['transactions'], 0, ',', '.') }} transaksi</td>
            <td><strong>Total Unit Masuk</strong>{{ number_format($summary['units'], 0, ',', '.') }} unit</td>
            <td><strong>Jenis Barang</strong>{{ number_format($summary['items'], 0, ',', '.') }} barang</td>
            <td><strong>Batch FIFO</strong>{{ number_format($summary['active_lots'], 0, ',', '.') }} batch masih bersisa (total {{ number_format($summary['remaining'], 0, ',', '.') }} unit)</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:24px">No</th>
                <th style="width:64px">Tanggal</th>
                <th style="width:78px">Kode</th>
                <th>Nama Barang</th>
                <th style="width:92px">Kategori</th>
                <th style="width:48px">Masuk</th>
                <th style="width:44px">Satuan</th>
                <th style="width:66px">Sisa Batch</th>
                <th>Catatan</th>
                <th style="width:84px">Dicatat Oleh</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($movements as $movement)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ $movement->movement_date?->format('d/m/Y') }}</td>
                    <td>{{ $movement->item?->barcode ?: '-' }}</td>
                    <td>{{ $movement->item?->name ?? 'Barang dihapus' }}</td>
                    <td>{{ $movement->item?->category ?: '-' }}</td>
                    <td class="text-right">{{ number_format($movement->quantity, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $movement->item?->unit ?: '-' }}</td>
                    <td class="text-right">{{ $movement->lot ? number_format((int) $movement->lot->remaining, 0, ',', '.') : '-' }}</td>
                    <td>{{ $movement->notes ?: '-' }}</td>
                    <td>{{ $movement->user?->name ?? ($movement->source === \App\Models\AtkStockMovement::SOURCE_INTERNAL_FORM ? 'Internal' : 'Sistem') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada data stok masuk pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @include('pdf.partials.verification', [
        'verificationTitle' => 'Laporan Riwayat Stok Masuk ATK',
        'verificationOrganization' => null,
    ])

    <div class="footer">
        Dicetak pada: {{ \App\Support\Wib::now()->format('d/m/Y H:i:s') }} WIB
    </div>
</body>

</html>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Stok ATK</title>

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

    <div class="report-title">Laporan Stok ATK</div>

    <div class="filter-info">
        <strong>Kategori:</strong> {{ $category !== '' ? $category : 'Semua kategori' }}
        |
        <strong>Status:</strong>
        @switch($status)
            @case('safe') Aman @break
            @case('low') Menipis @break
            @case('out') Habis @break
            @default Semua status
        @endswitch
        @if ($q !== '')
            | <strong>Pencarian:</strong> {{ $q }}
        @endif
        | <strong>Ambang minimum:</strong> {{ number_format($threshold, 0, ',', '.') }} unit
    </div>

    <table class="summary">
        <tr>
            <td><strong>Jenis Barang</strong>{{ number_format($summary['items_total'], 0, ',', '.') }} barang</td>
            <td><strong>Total Unit</strong>{{ number_format($summary['stock_total'], 0, ',', '.') }} unit</td>
            <td><strong>Nilai Persediaan</strong>Rp {{ number_format($summary['stock_value'], 0, ',', '.') }}</td>
            <td><strong>Perlu Perhatian</strong>{{ number_format($summary['low_count'] + $summary['out_count'], 0, ',', '.') }} barang ({{ $summary['low_count'] }} menipis, {{ $summary['out_count'] }} habis)</td>
        </tr>
    </table>

    <table class="data-table">
        <thead>
            <tr>
                <th style="width:24px">No</th>
                <th style="width:74px">Kode</th>
                <th>Nama Barang</th>
                <th style="width:96px">Kategori</th>
                <th style="width:48px">Satuan</th>
                <th style="width:52px">Stok</th>
                <th style="width:50px">Stok Min</th>
                <th style="width:56px">Status</th>
                <th style="width:82px">Harga Satuan</th>
                <th style="width:96px">Nilai Stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $item)
                @php
                    $isOut = (int) $item->stock <= 0;
                    $isLow = ! $isOut && $item->isLowStock($threshold);
                @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $item->barcode ?: '-' }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category ?: '-' }}</td>
                    <td class="text-center">{{ $item->unit }}</td>
                    <td class="text-right">{{ number_format((int) $item->stock, 0, ',', '.') }}</td>
                    <td class="text-right">{{ number_format((int) $item->min_stock, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $isOut ? 'Habis' : ($isLow ? 'Menipis' : 'Aman') }}</td>
                    <td class="text-right">Rp {{ number_format((float) $item->price, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format((float) $item->price * (int) $item->stock, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada barang ATK pada filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @include('pdf.partials.verification', [
        'verificationTitle' => 'Laporan Stok ATK',
        'verificationOrganization' => null,
    ])

    <div class="footer">
        Dicetak pada: {{ \App\Support\Wib::now()->format('d/m/Y H:i:s') }} WIB
    </div>
</body>

</html>

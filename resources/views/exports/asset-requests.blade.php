<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Permintaan Barang</title>
    <style>
        @page { margin: 2.5cm 3cm 3cm 4cm; }
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px double #000;
            padding-bottom: 15px;
        }
        .header-content {
            display: inline-block;
        }
        .logo {
            width: 70px;
            height: auto;
            float: left;
            margin-right: 15px;
        }
        .company-name {
            font-size: 16px;
            font-weight: bold;
            margin: 0;
            text-transform: uppercase;
        }
        .company-subtitle {
            font-size: 18px;
            font-weight: bold;
            margin: 5px 0;
            text-transform: uppercase;
        }
        .report-title {
            font-size: 14px;
            font-weight: bold;
            text-align: center;
            margin: 20px 0 10px;
            text-transform: uppercase;
        }
        .filter-info {
            text-align: center;
            margin-bottom: 15px;
            font-size: 11px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
        }
        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }
    </style>
</head>
<body>
    @include('pdf.partials.letterhead')

    <div class="report-title">
        Laporan Permintaan Barang
    </div>

    <div class="filter-info">
        @if($startDate || $endDate)
            Periode: {{ $startDate ? \Carbon\Carbon::parse($startDate)->format('d/m/Y') : 'Awal' }} - {{ $endDate ? \Carbon\Carbon::parse($endDate)->format('d/m/Y') : 'Akhir' }}
        @else
            Semua Data
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 28px;">No</th>
                <th style="width: 68px;">Tanggal</th>
                <th>Nomor Dokumen</th>
                <th>Bagian / Unit</th>
                <th>Pemohon</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th style="width: 48px;">Jumlah</th>
                <th>Keperluan</th>
                <th style="width: 82px;">Status Item</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
                @php
                    $assetRequest = $item->assetRequest;
                    $unitName = $assetRequest?->department?->name ?? $assetRequest?->cabangUnit?->nama ?? '-';
                @endphp
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $assetRequest?->date ? \Carbon\Carbon::parse($assetRequest->date)->format('d/m/Y') : '-' }}</td>
                    <td>{{ $assetRequest?->document_number ?? '-' }}</td>
                    <td>{{ $unitName }}</td>
                    <td>{{ $assetRequest?->requestedBy?->name ?? '-' }}</td>
                    <td>{{ $item->asset_name ?? '-' }}</td>
                    <td>{{ $item->category?->display_name ?? '-' }}</td>
                    <td class="text-center">{{ $item->quantity ?? '-' }}</td>
                    <td>{{ $item->purpose ?? '-' }}</td>
                    <td class="text-center">{{ $item->purchase_status_label }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @include('pdf.partials.verification', ['verificationTitle' => 'Laporan Permintaan Barang'])

    <div class="footer">
        Dicetak pada: {{ \App\Support\Wib::now()->format('d/m/Y H:i:s') }}
    </div>

</body>
</html>

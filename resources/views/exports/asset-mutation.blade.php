<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Laporan Mutasi Aset</title>

    <style>
        @page { margin: 2.5cm 3cm 3cm 4cm; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 0;
            color: #000;
        }

        /* ===== HEADER ===== */
        .header {
            margin-bottom: 15px;
        }

        .header table {
            width: 100%;
            border-collapse: collapse;
        }

        .header td {
            border: none;
        }

        .logo {
            width: 65px;
        }

        .company-name {
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 0;
        }

        .company-subtitle {
            font-size: 15px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 3px 0 0 0;
        }

        .company-address {
            font-size: 10px;
            margin: 2px 0 0 0;
            line-height: 1.3;
        }

        .header-line {
            border-top: 3px double #000;
            margin-top: 10px;
        }

        /* ===== TITLE ===== */
        .report-title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 15px 0 5px;
        }

        /* ===== FILTER INFO ===== */
        .filter-info {
            text-align: center;
            font-size: 11px;
            margin-bottom: 15px;
        }

        /* ===== TABLE ===== */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px 7px;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }

        td {
            vertical-align: top;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        /* ===== FOOTER ===== */
        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
        }
    </style>
</head>

<body>

    @include('pdf.partials.letterhead')

    <!-- TITLE -->
    <div class="report-title">
        Laporan Mutasi Aset
    </div>

    <!-- FILTER INFO -->
    <div class="filter-info">
        @if($startDate && $endDate)
        <strong>Periode:</strong>
        {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }}
        –
        {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}
        @endif

        @if($transactionStatus)
        | <strong>Status Transaksi:</strong> {{ $transactionStatus }}
        @endif

        @if(!$startDate && !$endDate && !$transactionStatus)
        <em>Menampilkan seluruh data</em>
        @endif
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>Tanggal</th>
                <th>Nomor Mutasi</th>
                <th>Nomor Aset</th>
                <th>Nama Aset</th>
                <th>Lokasi</th>
                <th>Penanggung Jawab</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td class="text-center">
                    {{ $item->mutation_date
                    ? \Carbon\Carbon::parse($item->mutation_date)->format('d/m/Y')
                    : '-' }}
                </td>
                <td>{{ $item->mutations_number ?? '-' }}</td>
                <td>{{ $item->assets_number ?? '-' }}</td>
                <td>{{ $item->name ?? $item->AssetsMutation->name ?? '-' }}</td>
                <td>{{ $item->AssetsMutationlocation->name ?? '-' }}</td>
                <td>{{ $item->AssetsMutationemployee->name ?? '-' }}</td>
                <td class="text-center">
                    {{ $item->AssetsMutationtransactionStatus->name ?? '-' }}
                </td>
                <td>{{ $item->desc ?? '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">
                    Tidak ada data
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- FOOTER -->
    @include('pdf.partials.verification', ['verificationTitle' => 'Laporan Mutasi Aset'])

    <div class="footer">
        Dicetak pada: {{ \App\Support\Wib::now()->format('d/m/Y H:i:s') }}
    </div>

</body>

</html>

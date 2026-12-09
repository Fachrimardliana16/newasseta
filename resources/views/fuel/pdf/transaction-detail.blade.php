@extends('fuel.pdf.layout')

@section('subtitle')
    {{ $transaction->transaction_number ?: '#'.$transaction->id }} · {{ $transaction->usage_date?->translatedFormat('d F Y') }}
@endsection

@section('content')
    <table class="info-table">
        <tr>
            <td class="label">Nomor Transaksi</td><td class="value">{{ $transaction->transaction_number ?: '-' }}</td>
            <td class="label">Tanggal Penggunaan</td><td class="value">{{ $transaction->usage_date?->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Kendaraan</td><td class="value">{{ $transaction->license_plate }} — {{ $transaction->owner }}</td>
            <td class="label">Jenis / Model</td><td class="value">{{ $transaction->vehicle?->vehicleType?->name ?? '-' }} / {{ $transaction->vehicle?->vehicle_model ?: '-' }}</td>
        </tr>
        <tr>
            <td class="label">Jenis BBM</td><td class="value">{{ $transaction->fuelType?->name ?? '-' }}</td>
            <td class="label">Produk BBM</td><td class="value">{{ $transaction->fuel?->name ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Jumlah</td><td class="value">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</td>
            <td class="label">Volume</td><td class="value">{{ number_format((float) $transaction->volume, 2, ',', '.') }} Liter</td>
        </tr>
        <tr>
            <td class="label">Harga Satuan</td><td class="value">{{ $transaction->fuel && (float) $transaction->fuel->price > 0 ? 'Rp '.number_format((float) $transaction->fuel->price, 0, ',', '.') : '-' }}</td>
            <td class="label">Diinput Oleh</td><td class="value">{{ $transaction->user?->name ?? '-' }}</td>
        </tr>
    </table>

    <div class="box">
        <div class="box-title">Keterangan Penggunaan</div>
        <div>{{ $transaction->usage_description }}</div>
    </div>

    <table class="images-table">
        <tr>
            <td>
                <div class="box">
                    <div class="box-title">Struk BBM</div>
                    @if ($receipt_image)
                        <img src="{{ $receipt_image }}" alt="Struk BBM" class="document-image">
                    @else
                        <p class="muted">Tidak dilampirkan.</p>
                    @endif
                </div>
            </td>
            <td>
                <div class="box">
                    <div class="box-title">Form Permintaan</div>
                    @if ($request_image)
                        <img src="{{ $request_image }}" alt="Form permintaan" class="document-image">
                    @elseif ($request_is_pdf)
                        <p class="muted">Form permintaan terlampir dalam format PDF ({{ $request_file_name }}). Buka dokumen melalui aplikasi.</p>
                    @else
                        <p class="muted">Tidak dilampirkan.</p>
                    @endif
                </div>
            </td>
        </tr>
    </table>
@endsection

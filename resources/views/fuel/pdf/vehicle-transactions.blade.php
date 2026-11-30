@extends('fuel.pdf.layout')

@section('subtitle')
    {{ $vehicle->license_plate }} · {{ $vehicle->owner }}@if ($start_date || $end_date) · {{ $start_date ? \Illuminate\Support\Carbon::parse($start_date)->translatedFormat('d M Y') : '…' }} s.d. {{ $end_date ? \Illuminate\Support\Carbon::parse($end_date)->translatedFormat('d M Y') : '…' }}@endif
@endsection

@section('content')
    <table class="info-table">
        <tr>
            <td class="label">Nomor Kendaraan</td><td class="value">{{ $vehicle->license_plate }}</td>
            <td class="label">Pemilik</td><td class="value">{{ $vehicle->owner }}</td>
        </tr>
        <tr>
            <td class="label">Jenis</td><td class="value">{{ $vehicle->vehicleType?->name ?? '-' }}</td>
            <td class="label">BBM Utama</td><td class="value">{{ $vehicle->fuelType?->name ?? 'Semua jenis' }}</td>
        </tr>
        <tr>
            <td class="label">Merek / Model</td><td class="value">{{ $vehicle->brand ?: '-' }} / {{ $vehicle->vehicle_model ?: '-' }}</td>
            <td class="label">Kepemilikan</td><td class="value">{{ $vehicle->ownership_type }}</td>
        </tr>
    </table>

    <table class="summary-grid">
        <tr>
            <td><div class="summary-label">Trx</div><div class="summary-value">{{ $transactions->count() }}</div></td>
            <td><div class="summary-label">Total Biaya</div><div class="summary-value">Rp {{ number_format($total_amount, 0, ',', '.') }}</div></td>
            <td><div class="summary-label">Total Volume</div><div class="summary-value">{{ number_format($total_volume, 2, ',', '.') }} L</div></td>
            <td><div class="summary-label">Rata-rata</div><div class="summary-value">Rp {{ number_format($transactions->count() > 0 ? $total_amount / $transactions->count() : 0, 0, ',', '.') }}</div></td>
        </tr>
    </table>

    @if ($transactions->isEmpty())
        <div class="empty">Belum ada transaksi untuk kendaraan ini.</div>
    @else
        <table class="report">
            <thead>
                <tr>
                    <th style="width:4%;">No</th>
                    <th style="width:16%;">Nomor</th>
                    <th style="width:10%;">Tanggal</th>
                    <th style="width:16%;">BBM</th>
                    <th style="width:12%;" class="money">Jumlah</th>
                    <th style="width:10%;" class="money">Volume</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transactions as $index => $transaction)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>{{ $transaction->transaction_number ?: '#'.$transaction->id }}</td>
                        <td>{{ $transaction->usage_date?->translatedFormat('d/m/Y') }}</td>
                        <td>{{ $transaction->fuel?->name }}<br><span class="muted small">{{ $transaction->fuelType?->name }}</span></td>
                        <td class="money">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</td>
                        <td class="money">{{ number_format((float) $transaction->volume, 2, ',', '.') }} L</td>
                        <td>{{ $transaction->usage_description }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="money">TOTAL</td>
                    <td class="money">Rp {{ number_format($total_amount, 0, ',', '.') }}</td>
                    <td class="money">{{ number_format($total_volume, 2, ',', '.') }} L</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    @endif
@endsection

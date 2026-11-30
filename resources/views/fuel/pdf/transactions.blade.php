@extends('fuel.pdf.layout')

@section('subtitle')
    @php
        $period = ($start_date || $end_date)
            ? 'Periode '.($start_date ? \Illuminate\Support\Carbon::parse($start_date)->translatedFormat('d M Y') : '…').' s.d. '.($end_date ? \Illuminate\Support\Carbon::parse($end_date)->translatedFormat('d M Y') : '…')
            : 'Seluruh periode';
    @endphp
    {{ $period }}@if ($fuelType) · {{ $fuelType->name }}@endif @if ($vehicle) · {{ $vehicle->license_plate }}@endif
@endsection

@section('content')
    <table class="summary-grid">
        <tr>
            <td><div class="summary-label">Jumlah Transaksi</div><div class="summary-value">{{ number_format($transactions->count(), 0, ',', '.') }}</div></td>
            <td><div class="summary-label">Total Pemakaian</div><div class="summary-value">Rp {{ number_format($total_amount, 0, ',', '.') }}</div></td>
            <td><div class="summary-label">Total Volume</div><div class="summary-value">{{ number_format($total_volume, 2, ',', '.') }} L</div></td>
            <td><div class="summary-label">Rata-rata</div><div class="summary-value">Rp {{ number_format($transactions->count() > 0 ? $total_amount / $transactions->count() : 0, 0, ',', '.') }}</div></td>
        </tr>
    </table>

    @if ($transactions->isEmpty())
        <div class="empty">Tidak ada transaksi pada filter yang dipilih.</div>
    @else
        <table class="report">
            <thead>
                <tr>
                    <th style="width:4%;">No</th>
                    <th style="width:13%;">Nomor</th>
                    <th style="width:8%;">Tanggal</th>
                    <th style="width:15%;">Kendaraan</th>
                    <th style="width:12%;">BBM</th>
                    <th style="width:10%;" class="money">Jumlah</th>
                    <th style="width:7%;" class="money">Volume</th>
                    <th style="width:20%;">Keterangan</th>
                    <th style="width:11%;">Petugas</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transactions as $index => $transaction)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>{{ $transaction->transaction_number ?: '#'.$transaction->id }}</td>
                        <td>{{ $transaction->usage_date?->translatedFormat('d/m/Y') }}</td>
                        <td><span class="strong">{{ $transaction->license_plate }}</span><br><span class="muted">{{ $transaction->owner }}</span></td>
                        <td>{{ $transaction->fuel?->name }}<br><span class="muted small">{{ $transaction->fuelType?->name }}</span></td>
                        <td class="money">Rp {{ number_format((float) $transaction->amount, 0, ',', '.') }}</td>
                        <td class="money">{{ number_format((float) $transaction->volume, 2, ',', '.') }} L</td>
                        <td>{{ $transaction->usage_description }}</td>
                        <td>{{ $transaction->user?->name ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="5" class="money">TOTAL</td>
                    <td class="money">Rp {{ number_format($total_amount, 0, ',', '.') }}</td>
                    <td class="money">{{ number_format($total_volume, 2, ',', '.') }} L</td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    @endif
@endsection

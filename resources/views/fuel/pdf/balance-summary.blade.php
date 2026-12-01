@extends('fuel.pdf.layout')

@section('subtitle')
    Jenis BBM: {{ $fuelType?->name ?? 'Semua jenis BBM' }} · Periode {{ \Illuminate\Support\Carbon::parse($start_date)->translatedFormat('d M Y') }} s.d. {{ \Illuminate\Support\Carbon::parse($end_date)->translatedFormat('d M Y') }}
@endsection

@section('content')
    @php
        $totalInitial = (float) $summaries->sum('initial');
        $totalDeposit = (float) $summaries->sum('deposit');
        $totalUsage = (float) $summaries->sum('usage');
        $totalClosing = (float) $summaries->sum('closing');
    @endphp
    <table class="summary-grid">
        <tr>
            <td><div class="summary-label">Saldo Awal</div><div class="summary-value">Rp {{ number_format($totalInitial, 0, ',', '.') }}</div></td>
            <td><div class="summary-label">Deposit</div><div class="summary-value">Rp {{ number_format($totalDeposit, 0, ',', '.') }}</div></td>
            <td><div class="summary-label">Pemakaian</div><div class="summary-value">Rp {{ number_format($totalUsage, 0, ',', '.') }}</div></td>
            <td><div class="summary-label">Saldo Akhir</div><div class="summary-value">Rp {{ number_format($totalClosing, 0, ',', '.') }}</div></td>
        </tr>
    </table>
    <table class="report">
        <thead>
            <tr>
                <th>Jenis BBM</th>
                <th class="money" style="width:16%;">Saldo Awal</th>
                <th class="money" style="width:16%;">Deposit</th>
                <th class="money" style="width:16%;">Pemakaian</th>
                <th class="money" style="width:16%;">Saldo Akhir</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($summaries as $summary)
                <tr>
                    <td><span class="strong">{{ $summary['type']?->name ?? '-' }}</span></td>
                    <td class="money">Rp {{ number_format($summary['initial'], 0, ',', '.') }}</td>
                    <td class="money">Rp {{ number_format($summary['deposit'], 0, ',', '.') }}</td>
                    <td class="money">Rp {{ number_format($summary['usage'], 0, ',', '.') }}</td>
                    <td class="money">Rp {{ number_format($summary['closing'], 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="center muted">Belum ada data.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td>TOTAL</td>
                <td class="money">Rp {{ number_format($totalInitial, 0, ',', '.') }}</td>
                <td class="money">Rp {{ number_format($totalDeposit, 0, ',', '.') }}</td>
                <td class="money">Rp {{ number_format($totalUsage, 0, ',', '.') }}</td>
                <td class="money">Rp {{ number_format($totalClosing, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>
    <p class="section-meta">Saldo akhir dihitung dari saldo sebelum periode + deposit periode − pemakaian periode.</p>
@endsection

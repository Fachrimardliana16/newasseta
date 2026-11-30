@extends('fuel.pdf.layout')

@section('subtitle')
    Periode {{ \Illuminate\Support\Carbon::parse($start_date)->translatedFormat('d M Y') }} s.d. {{ \Illuminate\Support\Carbon::parse($end_date)->translatedFormat('d M Y') }}
@endsection

@section('content')
    <table class="summary-grid">
        <tr>
            <td><div class="summary-label">Saldo Awal</div><div class="summary-value">Rp {{ number_format($opening, 0, ',', '.') }}</div></td>
            <td><div class="summary-label">Pengisian</div><div class="summary-value">Rp {{ number_format($deposit_total, 0, ',', '.') }}</div></td>
            <td><div class="summary-label">Pengeluaran</div><div class="summary-value">Rp {{ number_format($expense_total, 0, ',', '.') }}</div></td>
            <td><div class="summary-label">Saldo Akhir</div><div class="summary-value">Rp {{ number_format($closing, 0, ',', '.') }}</div></td>
        </tr>
    </table>
    @if ($entries->isEmpty())
        <div class="empty">Tidak ada mutasi kas kecil pada periode ini.</div>
    @else
        <table class="report">
            <thead><tr><th style="width:10%;">Tanggal</th><th style="width:16%;">Referensi</th><th>Uraian</th><th style="width:13%;" class="money">Debit</th><th style="width:13%;" class="money">Kredit</th><th style="width:14%;" class="money">Saldo</th></tr></thead>
            <tbody>@foreach ($entries as $entry)<tr><td>{{ \Illuminate\Support\Carbon::parse($entry['date'])->translatedFormat('d/m/Y') }}</td><td>{{ $entry['reference'] }}</td><td>{{ $entry['description'] }}</td><td class="money">{{ $entry['debit'] > 0 ? 'Rp '.number_format($entry['debit'], 0, ',', '.') : '—' }}</td><td class="money">{{ $entry['credit'] > 0 ? 'Rp '.number_format($entry['credit'], 0, ',', '.') : '—' }}</td><td class="money">Rp {{ number_format($entry['balance'], 0, ',', '.') }}</td></tr>@endforeach</tbody>
            <tfoot><tr><td colspan="3" class="money">TOTAL</td><td class="money">Rp {{ number_format($deposit_total, 0, ',', '.') }}</td><td class="money">Rp {{ number_format($expense_total, 0, ',', '.') }}</td><td class="money">Rp {{ number_format($closing, 0, ',', '.') }}</td></tr></tfoot>
        </table>
    @endif
@endsection

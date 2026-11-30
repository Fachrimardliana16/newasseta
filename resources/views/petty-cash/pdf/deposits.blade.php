@extends('fuel.pdf.layout')

@section('subtitle')
    Periode {{ \Illuminate\Support\Carbon::parse($start_date)->translatedFormat('d M Y') }} s.d. {{ \Illuminate\Support\Carbon::parse($end_date)->translatedFormat('d M Y') }}
@endsection

@section('content')
    <table class="summary-grid"><tr><td><div class="summary-label">Jumlah Pengisian</div><div class="summary-value">{{ $deposits->count() }}</div></td><td><div class="summary-label">Total Dana Masuk</div><div class="summary-value">Rp {{ number_format($total, 0, ',', '.') }}</div></td><td colspan="2"></td></tr></table>
    @if ($deposits->isEmpty())
        <div class="empty">Tidak ada pengisian kas kecil pada periode ini.</div>
    @else
        <table class="report">
            <thead><tr><th style="width:10%;">Tanggal</th><th style="width:18%;">Nomor</th><th>Keterangan</th><th style="width:18%;">Petugas</th><th style="width:16%;" class="money">Nominal</th></tr></thead>
            <tbody>@foreach ($deposits as $deposit)<tr><td>{{ $deposit->date?->translatedFormat('d/m/Y') }}</td><td>{{ $deposit->deposit_number }}</td><td>{{ $deposit->description ?: '—' }}</td><td>{{ $deposit->user?->name ?? '-' }}</td><td class="money">Rp {{ number_format((float) $deposit->amount, 0, ',', '.') }}</td></tr>@endforeach</tbody>
            <tfoot><tr><td colspan="4" class="money">TOTAL</td><td class="money">Rp {{ number_format($total, 0, ',', '.') }}</td></tr></tfoot>
        </table>
    @endif
@endsection

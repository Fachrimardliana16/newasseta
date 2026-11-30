@extends('fuel.pdf.layout')

@section('subtitle')
    Periode {{ \Illuminate\Support\Carbon::parse($start_date)->translatedFormat('d M Y') }} s.d. {{ \Illuminate\Support\Carbon::parse($end_date)->translatedFormat('d M Y') }}@if ($category) · {{ $category->name }}@endif
@endsection

@section('content')
    <table class="summary-grid"><tr><td><div class="summary-label">Jumlah Pengeluaran</div><div class="summary-value">{{ $expenses->count() }}</div></td><td><div class="summary-label">Total Pengeluaran</div><div class="summary-value">Rp {{ number_format($total, 0, ',', '.') }}</div></td><td colspan="2"></td></tr></table>
    @if ($expenses->isEmpty())
        <div class="empty">Tidak ada pengeluaran kas kecil pada filter ini.</div>
    @else
        <table class="report">
            <thead><tr><th style="width:4%;">No</th><th style="width:16%;">Nomor</th><th style="width:10%;">Tanggal</th><th style="width:12%;">Kategori</th><th style="width:16%;">Penerima</th><th>Keterangan</th><th style="width:12%;" class="money">Nominal</th></tr></thead>
            <tbody>@foreach ($expenses as $index => $expense)<tr><td class="center">{{ $index + 1 }}</td><td>{{ $expense->expense_number }}</td><td>{{ $expense->date?->translatedFormat('d/m/Y') }}</td><td>{{ $expense->category?->name ?? '-' }}</td><td>{{ $expense->recipient }}</td><td>{{ $expense->description }}</td><td class="money">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</td></tr>@endforeach</tbody>
            <tfoot><tr><td colspan="6" class="money">TOTAL</td><td class="money">Rp {{ number_format($total, 0, ',', '.') }}</td></tr></tfoot>
        </table>
    @endif
@endsection

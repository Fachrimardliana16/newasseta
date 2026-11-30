@extends('fuel.pdf.layout')

@section('subtitle', $expense->expense_number.' · '.$expense->date?->translatedFormat('d F Y'))

@section('content')
    <table class="info-table">
        <tr><td class="label">Nomor</td><td class="value">{{ $expense->expense_number }}</td><td class="label">Tanggal</td><td class="value">{{ $expense->date?->translatedFormat('d F Y') }}</td></tr>
        <tr><td class="label">Kategori</td><td class="value">{{ $expense->category?->name ?? '-' }}</td><td class="label">Nominal</td><td class="value">Rp {{ number_format((float) $expense->amount, 0, ',', '.') }}</td></tr>
        <tr><td class="label">Penerima</td><td class="value">{{ $expense->recipient }}</td><td class="label">Dicatat Oleh</td><td class="value">{{ $expense->user?->name ?? '-' }}</td></tr>
    </table>
    <div class="box"><div class="box-title">Keterangan</div><div>{{ $expense->description }}</div></div>
    <table class="images-table"><tr><td><div class="box"><div class="box-title">Nota / Bukti</div>@if ($receipt_image)<img src="{{ $receipt_image }}" alt="Bukti" class="document-image">@else<p class="muted">Tidak dilampirkan.</p>@endif</div></td><td><div class="box"><div class="box-title">Form Permintaan</div>@if ($document_image)<img src="{{ $document_image }}" alt="Form permintaan" class="document-image">@else<p class="muted">Tidak dilampirkan.</p>@endif</div></td></tr></table>
@endsection

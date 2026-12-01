@extends('fuel.pdf.layout')

@section('subtitle')
    Jenis BBM: {{ $fuelType?->name ?? 'Semua jenis BBM' }}
    @if ($start_date || $end_date)
        · Periode {{ $start_date ? \Illuminate\Support\Carbon::parse($start_date)->translatedFormat('d M Y') : '…' }} s.d. {{ $end_date ? \Illuminate\Support\Carbon::parse($end_date)->translatedFormat('d M Y') : '…' }}
    @else
        · Seluruh deposit tercatat
    @endif
@endsection

@section('content')
    @if ($groups->isEmpty())
        <div class="empty">Belum ada deposit pada filter yang dipilih.</div>
    @endif

    @foreach ($groups as $group)
        <div class="section {{ $loop->first ? '' : 'page-break' }}">
            <h3 class="section-title">{{ $group['type']?->name ?? '-' }}</h3>
            <p class="section-meta">Batas maksimal deposit: Rp {{ number_format((float) ($group['type']?->max_deposit ?? 0), 0, ',', '.') }} · {{ $group['rows']->count() }} deposit</p>
            <table class="report">
                <thead>
                    <tr>
                        <th style="width:12%;">Tanggal</th>
                        <th style="width:16%;">Deposit</th>
                        <th style="width:16%;">Sisa Saldo</th>
                        <th style="width:18%;">Diinput Oleh</th>
                        <th>Dibuat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($group['rows'] as $balance)
                        <tr>
                            <td>{{ $balance->date?->translatedFormat('d/m/Y') }}</td>
                            <td class="money">Rp {{ number_format((float) $balance->deposit_amount, 0, ',', '.') }}</td>
                            <td class="money">Rp {{ number_format((float) $balance->remaining_balance, 0, ',', '.') }}</td>
                            <td>{{ $balance->user?->name ?? '-' }}</td>
                            <td>{{ $balance->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td>Total deposit</td>
                        <td class="money">Rp {{ number_format($group['deposit_total'], 0, ',', '.') }}</td>
                        <td class="money">Rp {{ number_format((float) ($group['latest']?->remaining_balance ?? 0), 0, ',', '.') }}</td>
                        <td colspan="2">Saldo terakhir</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endforeach
@endsection

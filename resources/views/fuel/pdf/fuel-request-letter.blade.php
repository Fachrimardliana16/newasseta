@extends('fuel.pdf.layout')

@section('subtitle', 'Nomor: '.$letter_number)

@section('content')
    <table class="letter-meta">
        <tr>
            <td>
                <div>Nomor: {{ $letter_number }}</div>
                <div>Lampiran: 1 (satu) lembar</div>
                <div>Perihal: Permohonan Pengisian Bahan Bakar</div>
            </td>
            <td class="letter-date">{{ $company->regency ? $company->regency.', ' : '' }}{{ $generated_at->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    <p class="letter-recipient">
        Kepada<br>
        <strong>Pimpinan Stasiun Pengisian Bahan Bakar Umum</strong><br>
        Di tempat
    </p>

    <div class="letter-body">
        <p>Dengan hormat,</p>
        <p>
            Sehubungan dengan kebutuhan operasional kendaraan inventaris {{ $company->company_name ?? config('app.name') }},
            kami mengajukan permohonan pengisian bahan bakar {{ $balance->fuelType?->name ?? 'BBM' }} dengan rincian dana sebagai berikut:
        </p>
        <span class="letter-amount">Rp {{ number_format((float) $balance->deposit_amount, 0, ',', '.') }},- ({{ ucfirst($terbilang) }} rupiah)</span>
        <p>
            Dana tersebut dibebankan pada saldo BBM {{ $balance->fuelType?->name ?? 'BBM' }} tanggal
            {{ $balance->date?->translatedFormat('d F Y') }} dengan sisa saldo sebesar
            Rp {{ number_format((float) $balance->remaining_balance, 0, ',', '.') }}.
        </p>
        <p>
            Demikian surat permohonan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.
        </p>
    </div>
@endsection

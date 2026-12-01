@extends('fuel.pdf.layout')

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
            kami mengajukan permohonan pengisian bahan bakar {{ $balance->fuelType?->name ?? 'BBM' }} dengan rincian sebagai berikut:
        </p>

        <table class="letter-info">
            <tr>
                <td class="label">Jenis Bahan Bakar</td>
                <td class="separator">:</td>
                <td class="value">{{ $balance->fuelType?->name ?? 'BBM' }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal Saldo</td>
                <td class="separator">:</td>
                <td class="value">{{ $balance->date?->translatedFormat('d F Y') ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Nilai Pengajuan</td>
                <td class="separator">:</td>
                <td class="value">Rp {{ number_format((float) $balance->deposit_amount, 0, ',', '.') }},-</td>
            </tr>
            <tr>
                <td class="label">Terbilang</td>
                <td class="separator">:</td>
                <td class="value">{{ ucfirst($terbilang) }} rupiah</td>
            </tr>
            <tr>
                <td class="label">Sisa Saldo</td>
                <td class="separator">:</td>
                <td class="value">Rp {{ number_format((float) $balance->remaining_balance, 0, ',', '.') }}</td>
            </tr>
        </table>

        <p>
            Dana tersebut dibebankan pada saldo BBM {{ $balance->fuelType?->name ?? 'BBM' }} tanggal
            {{ $balance->date?->translatedFormat('d F Y') }} dengan sisa saldo sebesar
            Rp {{ number_format((float) $balance->remaining_balance, 0, ',', '.') }}.
        </p>
        <p class="letter-closing">
            Demikian surat permohonan ini kami sampaikan. Atas perhatian dan kerja sama Bapak/Ibu, kami ucapkan terima kasih.
        </p>
    </div>

    <div class="request-signature">
        <p class="signature-place">{{ $company->regency ? $company->regency.', ' : '' }}{{ $generated_at->translatedFormat('d F Y') }}</p>
        <p class="signature-place">Pemohon,</p>
        <div class="signature-space"></div>
        <p class="signature-name">{{ $requester?->name ?? '................................' }}</p>
        <p class="signature-position">
            {{ $requester?->employee?->position?->name ?? 'Pemohon' }}
            @if ($requester?->employee?->nippam)
                · NIP. {{ $requester->employee->nippam }}
            @endif
        </p>
    </div>
@endsection

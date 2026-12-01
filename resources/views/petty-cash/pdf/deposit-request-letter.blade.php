@extends('fuel.pdf.layout')

@section('content')
    <table class="letter-meta">
        <tr>
            <td>
                <div>Nomor: {{ $letter_number }}</div>
                <div>Lampiran: 1 (satu) lembar</div>
                <div>Perihal: Permohonan Pengisian Kas Kecil</div>
            </td>
            <td class="letter-date">{{ $company->regency ? $company->regency.', ' : '' }}{{ $generated_at->translatedFormat('d F Y') }}</td>
        </tr>
    </table>

    <p class="letter-recipient">
        Kepada<br>
        <strong>Pengelola Kas Kecil {{ $company->company_name ?? config('app.name') }}</strong><br>
        Di tempat
    </p>

    <div class="letter-body">
        <p>Dengan hormat,</p>
        <p>
            Sehubungan dengan kebutuhan operasional {{ $company->company_name ?? config('app.name') }},
            kami mengajukan permohonan pengisian dana kas kecil dengan rincian sebagai berikut:
        </p>

        <table class="letter-info">
            <tr>
                <td class="label">Nomor Pengisian</td>
                <td class="separator">:</td>
                <td class="value">{{ $deposit->deposit_number }}</td>
            </tr>
            <tr>
                <td class="label">Tanggal</td>
                <td class="separator">:</td>
                <td class="value">{{ $deposit->date?->translatedFormat('d F Y') ?? '-' }}</td>
            </tr>
            <tr>
                <td class="label">Nilai Pengajuan</td>
                <td class="separator">:</td>
                <td class="value">Rp {{ number_format((float) $deposit->amount, 0, ',', '.') }},-</td>
            </tr>
            <tr>
                <td class="label">Terbilang</td>
                <td class="separator">:</td>
                <td class="value">{{ ucfirst($terbilang) }} rupiah</td>
            </tr>
            <tr>
                <td class="label">Keterangan</td>
                <td class="separator">:</td>
                <td class="value">{{ $deposit->description ?: '-' }}</td>
            </tr>
        </table>

        <p>
            Dana kas kecil tersebut akan digunakan untuk kebutuhan operasional harian dan akan
            dipertanggungjawabkan sesuai ketentuan yang berlaku.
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

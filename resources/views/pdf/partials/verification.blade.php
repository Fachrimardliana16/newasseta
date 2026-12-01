@php
    $verification = \App\Support\ReportVerification::make(
        $verificationTitle ?? $title ?? 'Laporan',
        $verificationReference ?? ($letter_number ?? null)
    );
@endphp
<style>
    .report-verification {
        margin-top: 16px;
        padding-top: 7px;
        border-top: 1px dashed #94a3b8;
        page-break-inside: avoid;
    }
    .report-verification table { width: 100%; border-collapse: collapse; }
    .report-verification td { vertical-align: middle; padding: 0; border: none; }
    .report-verification .qr-cell { width: 78px; padding-right: 8px; }
    .report-verification .qr-image { width: 72px; height: 72px; }
    .report-verification .verification-title {
        margin: 0;
        font-size: 7.5px;
        font-weight: bold;
        letter-spacing: 0.4px;
        text-transform: uppercase;
        color: #334155;
    }
    .report-verification .verification-text {
        margin: 1px 0 0;
        font-size: 6.8px;
        line-height: 1.35;
        color: #64748b;
    }
    .report-verification .verification-code {
        margin: 1px 0 0;
        font-size: 7px;
        font-weight: bold;
        color: #1e3a8a;
    }
    .report-verification .verification-url {
        margin: 1px 0 0;
        font-size: 5.8px;
        line-height: 1.25;
        color: #94a3b8;
        word-wrap: break-word;
    }
</style>
<div class="report-verification">
    <table>
        <tr>
            <td class="qr-cell">
                <img src="data:image/png;base64,{{ $verification['qr'] }}" class="qr-image" alt="QR verifikasi">
            </td>
            <td>
                <p class="verification-title">Dokumen Terverifikasi — Asseta</p>
                <p class="verification-text">
                    Laporan ini digenerate oleh sistem pada
                    {{ $verification['issued_at']->translatedFormat('d F Y H:i') }} WIB oleh {{ $verification['issued_by'] }}.
                    Pindai QR untuk memeriksa keaslian dokumen.
                </p>
                <p class="verification-code">Kode verifikasi: {{ $verification['code'] }}</p>
                <p class="verification-url">{{ $verification['url'] }}</p>
            </td>
        </tr>
    </table>
</div>

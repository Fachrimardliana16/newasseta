<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Laporan BBM' }}</title>
    <style>
        @page { margin: 2.5cm 3cm 3cm 4cm; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 9.5px;
            line-height: 1.45;
            color: #1e293b;
            background: #ffffff;
        }
        .header-table { width: 100%; border-collapse: collapse; }
        .header-table td { vertical-align: middle; padding: 0; }
        .logo-cell { width: 74px; padding-right: 12px !important; }
        .logo-box {
            width: 64px;
            height: 64px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            text-align: center;
            line-height: 64px;
            font-size: 22px;
            font-weight: bold;
            color: #1e3a8a;
            background: #eff6ff;
        }
        .logo-image { max-width: 68px; max-height: 64px; }
        .government { margin: 0; font-size: 8.5px; letter-spacing: 0.8px; text-transform: uppercase; color: #475569; }
        .company-name { margin: 2px 0 0; font-size: 15px; font-weight: bold; color: #0f172a; letter-spacing: 0.2px; }
        .company-meta { margin: 2px 0 0; font-size: 8px; color: #64748b; }
        .header-rule { margin-top: 10px; border-top: 2px solid #1e3a8a; border-bottom: 1px solid #cbd5e1; height: 3px; }
        .doc-title { margin: 16px 0 3px; text-align: center; font-size: 13px; font-weight: bold; letter-spacing: 0.4px; color: #0f172a; text-transform: uppercase; }
        .doc-subtitle { margin: 0 0 14px; text-align: center; font-size: 8.5px; color: #64748b; }
        .section { margin-top: 13px; page-break-inside: avoid; }
        .section-title { margin: 0 0 6px; font-size: 10.5px; font-weight: bold; color: #1e3a8a; }
        .section-meta { margin: 0 0 8px; font-size: 8.5px; color: #64748b; }
        table.report { width: 100%; border-collapse: collapse; margin: 0 0 10px; page-break-inside: auto; }
        table.report thead { display: table-header-group; }
        table.report tr { page-break-inside: avoid; }
        table.report th {
            background: #1e3a8a;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            text-align: left;
            padding: 6px 5px;
            border: 0.5px solid #1e3a8a;
            letter-spacing: 0.2px;
        }
        table.report td {
            padding: 5px 5px;
            border: 0.5px solid #cbd5e1;
            vertical-align: top;
            font-size: 8.5px;
        }
        table.report tbody tr:nth-child(even) td { background: #f8fafc; }
        table.report tfoot td { background: #eff6ff; font-weight: bold; border-color: #bfdbfe; }
        .money { text-align: right; white-space: nowrap; }
        .center { text-align: center; }
        .muted { color: #64748b; }
        .small { font-size: 8px; }
        .strong { font-weight: bold; }
        .empty { padding: 18px; text-align: center; color: #64748b; border: 1px dashed #cbd5e1; border-radius: 5px; }
        .summary-grid { width: 100%; border-collapse: separate; border-spacing: 5px 0; margin: 0 0 8px; }
        .summary-grid td { width: 25%; vertical-align: top; border: 1px solid #dbeafe; background: #eff6ff; border-radius: 5px; padding: 7px 8px; }
        .summary-label { font-size: 7.5px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; }
        .summary-value { margin-top: 2px; font-size: 11px; font-weight: bold; color: #0f172a; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
        .info-table td { padding: 3px 4px; vertical-align: top; font-size: 9px; }
        .info-table .label { width: 26%; color: #64748b; }
        .info-table .value { font-weight: bold; color: #0f172a; }
        .box { border: 1px solid #cbd5e1; border-radius: 5px; padding: 8px; margin-bottom: 10px; }
        .box-title { font-size: 8px; text-transform: uppercase; letter-spacing: 0.6px; color: #64748b; margin-bottom: 3px; }
        .images-table { width: 100%; border-collapse: collapse; }
        .images-table td { width: 50%; padding: 4px; vertical-align: top; }
        .document-image { max-width: 100%; max-height: 230px; border: 1px solid #cbd5e1; border-radius: 4px; }
        .signature-section { margin-top: 20px; page-break-inside: avoid; }
        .signature-date { text-align: right; font-size: 9px; margin-bottom: 8px; color: #334155; }
        .signature-table { width: 100%; border-collapse: collapse; }
        .signature-table td { text-align: center; vertical-align: top; padding: 3px 8px; font-size: 9px; }
        .signature-title { margin: 0; }
        .signature-position { margin: 0; font-weight: bold; }
        .signature-space { height: 48px; position: relative; }
        .stamp {
            display: inline-block;
            margin-top: 9px;
            padding: 11px 8px;
            border: 1px dashed #94a3b8;
            border-radius: 50%;
            color: #94a3b8;
            font-size: 7px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .signature-name { margin: 0; font-weight: bold; text-decoration: underline; }
        .signature-nip { margin: 1px 0 0; font-size: 8px; color: #475569; }
        .footer { margin-top: 18px; padding-top: 7px; border-top: 0.5px solid #cbd5e1; font-size: 7.5px; color: #94a3b8; }
        .footer-right { text-align: right; }
        .letter-meta { width: 100%; border-collapse: collapse; margin: 4px 0 12px; }
        .letter-meta td { font-size: 9.5px; vertical-align: top; padding: 1px 0; }
        .letter-date { text-align: right; }
        .letter-recipient { margin: 0 0 10px; font-size: 9.5px; line-height: 1.5; }
        .letter-body p { margin: 0 0 8px; text-align: justify; font-size: 9.5px; line-height: 1.55; }
        .letter-amount { display: block; margin: 8px 0 8px 18px; font-size: 10px; font-weight: bold; }
        .letter-info { width: 100%; margin: 7px 0 10px; border: 1px solid #cbd5e1; border-radius: 5px; border-collapse: separate; border-spacing: 0; page-break-inside: avoid; }
        .letter-info tr:not(:last-child) td { border-bottom: 1px solid #e2e8f0; }
        .letter-info td { padding: 5px 8px; font-size: 9px; vertical-align: top; }
        .letter-info .label { width: 28%; color: #475569; }
        .letter-info .separator { width: 8px; padding-left: 0; padding-right: 0; color: #64748b; }
        .letter-info .value { font-weight: bold; color: #0f172a; }
        .letter-closing { margin-top: 12px; }
        .request-signature { width: 42%; margin: 26px 0 0 auto; text-align: center; page-break-inside: avoid; }
        .request-signature .signature-place { margin: 0; font-size: 9px; color: #334155; }
        .request-signature .signature-space { height: 58px; }
        .request-signature .signature-name { margin: 0; font-weight: bold; text-decoration: underline; font-size: 9.5px; }
        .request-signature .signature-position { margin: 1px 0 0; font-size: 8px; color: #475569; }
        .page-break { page-break-before: always; }
        @yield('styles')
    </style>
</head>
<body>
    @include('pdf.partials.letterhead')
    <div class="doc-title">{{ $title ?? 'Dokumen BBM' }}</div>
    @hasSection('subtitle')
        <p class="doc-subtitle">@yield('subtitle')</p>
    @endif
    @yield('content')
    @if (($signatures ?? collect())->isNotEmpty())
        @include('fuel.pdf.partials.signatures')
    @endif
    @include('pdf.partials.verification')
    <div class="footer">
        <table style="width:100%;border-collapse:collapse;">
            <tr>
                <td>Dicetak dari Asseta — {{ $company->company_name ?? config('app.name') }}</td>
                <td class="footer-right">{{ $generated_at?->translatedFormat('d F Y H:i') ?? \App\Support\Wib::now()->translatedFormat('d F Y H:i') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>

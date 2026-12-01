<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verifikasi Dokumen — {{ $company->company_name ?? config('app.name') }}</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #f1f5f9;
            color: #0f172a;
            font-family: "Segoe UI", Arial, Helvetica, sans-serif;
        }
        .card {
            width: 100%;
            max-width: 620px;
            overflow: hidden;
            border: 1px solid #dbe3ee;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
        }
        .head {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 22px 26px;
            border-bottom: 1px solid #e2e8f0;
            background: #f8fafc;
        }
        .head img { width: 46px; height: 46px; object-fit: contain; }
        .head p { margin: 0; }
        .company-type {
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #64748b;
        }
        .company-name {
            margin-top: 2px !important;
            font-size: 16px;
            font-weight: 800;
            color: #0f172a;
        }
        .body { padding: 28px 26px 26px; }
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 13px;
            border-radius: 999px;
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #047857;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.03em;
        }
        .badge svg { width: 16px; height: 16px; }
        h1 {
            margin: 18px 0 6px;
            font-size: 25px;
            line-height: 1.2;
            letter-spacing: -0.02em;
        }
        .lead {
            margin: 0 0 22px;
            color: #475569;
            font-size: 14px;
            line-height: 1.6;
        }
        dl {
            display: grid;
            grid-template-columns: 170px 1fr;
            gap: 1px;
            margin: 0;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            background: #e2e8f0;
        }
        dt, dd {
            margin: 0;
            padding: 12px 14px;
            background: #ffffff;
            font-size: 13px;
            line-height: 1.45;
        }
        dt { color: #64748b; font-weight: 600; }
        dd { color: #0f172a; font-weight: 700; word-break: break-word; }
        .code {
            font-family: "SFMono-Regular", Consolas, monospace;
            letter-spacing: 0.06em;
            color: #1e3a8a;
        }
        .note {
            margin: 18px 0 0;
            font-size: 12px;
            line-height: 1.6;
            color: #64748b;
        }
        .foot {
            padding: 16px 26px;
            border-top: 1px solid #e2e8f0;
            background: #f8fafc;
            font-size: 11px;
            line-height: 1.5;
            color: #94a3b8;
            text-align: center;
        }
        @media (max-width: 520px) {
            body { padding: 14px; }
            dl { grid-template-columns: 1fr; }
            dt { padding-bottom: 4px; }
            dd { padding-top: 4px; }
        }
    </style>
</head>
<body>
    <main class="card">
        <div class="head">
            @if ($logo)
                <img src="{{ $logo }}" alt="Logo {{ $company->company_name }}">
            @endif
            <div>
                <p class="company-type">{{ $company->company_type ?: 'Perusahaan Daerah Air Minum' }}</p>
                <p class="company-name">{{ $company->company_name ?: config('app.name') }}</p>
            </div>
        </div>

        <div class="body">
            <span class="badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                Dokumen Terverifikasi
            </span>

            <h1>Dokumen ini benar digenerate oleh Asseta</h1>
            <p class="lead">
                Tautan verifikasi ini ditandatangani secara kriptografis oleh sistem.
                Metadata di bawah berasal dari saat dokumen dibuat, bukan dari halaman yang disalin.
            </p>

            <dl>
                <dt>Jenis dokumen</dt>
                <dd>{{ $report }}</dd>
                <dt>Referensi</dt>
                <dd>{{ $reference ?: '—' }}</dd>
                <dt>Waktu digenerate</dt>
                <dd>{{ $issuedAt->translatedFormat('d F Y, H:i') }} WIB</dd>
                <dt>Digenerate oleh</dt>
                <dd>{{ $issuedBy }}</dd>
                <dt>Kode verifikasi</dt>
                <dd class="code">{{ $code }}</dd>
            </dl>

            <p class="note">
                Cocokkan kode verifikasi di atas dengan kode yang tercetak pada dokumen.
                Jika kode berbeda, dokumen tersebut bukan hasil generate sistem ini.
                Halaman ini memverifikasi metadata pembuatan dokumen; perubahan isi setelah
                dokumen diunduh tidak terdeteksi oleh halaman ini.
            </p>
        </div>

        <div class="foot">
            Halaman verifikasi resmi {{ $company->company_name ?: config('app.name') }}.
            Tautan berlaku selama 10 tahun sejak dokumen digenerate.
        </div>
    </main>
</body>
</html>

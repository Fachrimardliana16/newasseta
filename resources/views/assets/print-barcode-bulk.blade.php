<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Stiker Aset Massal - {{ $assets->count() }} Aset</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            color-adjust: exact !important;
        }

        html, body {
            height: auto;
            overflow: visible;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #e2e8f0;
        }

        .no-print {
            padding: 20px;
            text-align: center;
        }

        .btn-print {
            padding: 14px 34px;
            font-size: 18px;
            background: #1e40af;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-print:hover {
            background: #1e3a8a;
        }

        .btn-zip {
            background: #047857;
            margin-left: 8px;
        }

        .btn-zip:hover {
            background: #065f46;
        }

        /* Satu halaman = tepat A4 210 x 297 mm */
        .label-page {
            position: relative;
            width: 210mm;
            height: 297mm;
            background: #fff;
            overflow: hidden;
            margin: 0 auto 8mm;
            box-shadow: 0 3px 14px rgba(15, 23, 42, 0.18);
        }

        /* 2 kolom x 7 baris, tiap label tepat 100 x 40 mm, tanpa gap */
        .label-grid {
            position: absolute;
            left: 5mm;
            top: 8.5mm;
            width: 200mm;
            height: 280mm;
            display: grid;
            grid-template-columns: repeat(2, 100mm);
            grid-template-rows: repeat(7, 40mm);
            gap: 0;
        }

        .sticker {
            width: 100mm;
            height: 40mm;
            background: #fff;
            display: flex;
            overflow: hidden;
            position: relative;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        .sticker::after {
            content: '';
            position: absolute;
            inset: 0;
            border-right: 0.2mm dashed #cbd5e1;
            border-bottom: 0.2mm dashed #cbd5e1;
            pointer-events: none;
        }

        .sticker:nth-child(2n)::after {
            border-right: none;
        }

        .sticker:nth-child(n+13)::after {
            border-bottom: none;
        }

        /* KOLOM LOGO */
        .logo-column {
            width: 22mm;
            min-width: 22mm;
            height: 40mm;
            background: linear-gradient(135deg, #1e40af 0%, #3b82f6 100%) !important;
            background-color: #1e40af !important;
            color: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5mm;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
            overflow: hidden;
            flex-shrink: 0;
        }

        .logo-container {
            width: 13mm;
            height: 13mm;
            background: white !important;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5mm;
            overflow: hidden;
            flex-shrink: 0;
        }

        .logo-container img {
            width: 10mm;
            height: 10mm;
            object-fit: contain;
        }

        .company-text {
            font-size: 4.5pt;
            font-weight: bold;
            line-height: 1.15;
            text-transform: uppercase;
            text-align: center;
            color: white !important;
        }

        /* KONTEN UTAMA */
        .content-column {
            flex: 1;
            min-width: 0;
            padding: 1.6mm 2mm;
            display: flex;
            flex-direction: column;
            height: 40mm;
            max-height: 40mm;
            overflow: hidden;
        }

        .header-row {
            border-bottom: 0.5px solid #e5e7eb;
            padding-bottom: 1mm;
            margin-bottom: 1mm;
            flex-shrink: 0;
        }

        .company-name {
            font-size: 7.5pt;
            font-weight: bold;
            color: #1e40af !important;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .company-subtitle {
            font-size: 5pt;
            color: #666;
        }

        .main-content {
            display: flex;
            flex: 1;
            gap: 1.5mm;
            align-items: flex-start;
            overflow: hidden;
            min-height: 0;
        }

        .info-section {
            flex: 1;
            min-width: 0;
            overflow: hidden;
        }

        .asset-number {
            font-size: 10pt;
            font-weight: bold;
            color: #1e3a8a !important;
            margin-bottom: 0.8mm;
            letter-spacing: 0.3px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .asset-name {
            font-size: 7pt;
            color: #222;
            line-height: 1.25;
            margin-bottom: 1.2mm;
            font-weight: 500;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .asset-meta {
            display: flex;
            gap: 1.2mm;
            flex-wrap: nowrap;
            align-items: center;
            overflow: hidden;
            height: 4.2mm;
        }

        .asset-category,
        .asset-brand,
        .asset-year {
            font-size: 6pt;
            padding: 0.8mm 2.2mm;
            border-radius: 2mm;
            font-weight: 500;
            white-space: nowrap;
            line-height: 1.2;
            flex-shrink: 0;
            max-width: 29mm;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .asset-category {
            background: #dbeafe !important;
            background-color: #dbeafe !important;
            color: #1e40af !important;
        }

        .asset-brand {
            background: #f3f4f6 !important;
            background-color: #f3f4f6 !important;
            color: #444;
        }

        .asset-year {
            background: #fef3c7 !important;
            background-color: #fef3c7 !important;
            color: #92400e !important;
        }

        /* QR CODE */
        .qr-section {
            flex-shrink: 0;
            width: 21mm;
            min-width: 21mm;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            border-left: 0.5px solid #e5e7eb;
            padding: 1mm 0.5mm;
            overflow: hidden;
        }

        .qr-code {
            width: 18mm;
            height: 18mm;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            overflow: hidden;
        }

        .qr-code img {
            width: 100%;
            height: 100%;
            display: block;
            margin: 0;
            padding: 0;
            object-fit: contain;
            image-rendering: crisp-edges;
            image-rendering: pixelated;
        }

        .qr-label {
            font-size: 4pt;
            color: #555;
            margin-top: 1mm;
            text-align: center;
            line-height: 1.1;
            flex-shrink: 0;
        }

        @media print {
            html, body {
                width: 210mm;
                margin: 0;
                padding: 0;
                background: #fff !important;
            }

            .no-print {
                display: none !important;
            }

            .label-page {
                margin: 0;
                box-shadow: none;
                page-break-after: always;
                break-after: page;
            }

            .label-page:last-child {
                page-break-after: auto;
                break-after: auto;
            }

            .logo-column {
                background: #1e40af !important;
                background-color: #1e40af !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
                color-adjust: exact !important;
            }

            .qr-code img {
                width: 100% !important;
                height: 100% !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>

<body>

    <div class="no-print">
        <h2>Preview Stiker Aset Massal — {{ $assets->count() }} Aset</h2>
        <button class="btn-print" onclick="window.print()">Print Semua Stiker (Ctrl + P)</button>
        <form id="png-zip-download-form" method="POST" action="{{ route('asset.print-barcode-png-zip') }}" style="display:inline-block" data-print-mode="zip" data-print-count="{{ $assets->count() }}" data-progress-url="{{ route('export.progress') }}" data-print-label="Menyiapkan {{ $assets->count() }} label PNG…" data-filename="label-aset-{{ date('Y-m-d') }}.zip">
            @csrf
            <input type="hidden" name="ids" value="{{ $assets->pluck('id')->implode(',') }}">
            <button type="submit" class="btn-print btn-zip">Download PNG (ZIP)</button>
        </form>
        <p style="margin-top:10px; color:#475569;">
            Ukuran Label: <strong>100 × 40 mm (10 × 4 cm)</strong> | Kertas: A4<br>
            Total: {{ $assets->count() }} label | Halaman: {{ ceil($assets->count() / 14) }} lembar<br>
            Layout: 2 kolom × 7 baris per halaman (14 label/halaman), grid rapat tanpa gap<br>
            Saat print ke PDF pilih <strong>Ukuran Aktual / Scale 100%</strong> dan margin <strong>None</strong>.
        </p>
    </div>

    @php $labelIndex = 0; @endphp
    @foreach ($assets->chunk(14) as $pageAssets)
        <div class="label-page">
            <div class="label-grid">
                @foreach ($pageAssets as $asset)
                    @php
                        $labelIndex++;
                        $qrPng = DNS2D::getBarcodePNG(route('asset.scan', $asset->id), 'QRCODE', 12, 12);
                        if (! empty($progressKey)) {
                            \App\Support\ExportProgress::advance($progressKey, 1, 'Menyiapkan label '.$labelIndex.'/'.$assets->count().'…');
                        }
                    @endphp
                    <div class="sticker">
                        <div class="logo-column">
                            <div class="logo-container">
                                @if (file_exists(public_path('images/logo.png')))
                                    <img src="{{ asset('images/logo.png') }}" alt="Logo">
                                @else
                                    <span style="font-size:12pt;">A</span>
                                @endif
                            </div>
                            <div class="company-text">
                                PERUMDA<br>AIR MINUM<br>TIRTA PERWIRA
                            </div>
                        </div>

                        <div class="content-column">
                            <div class="header-row">
                                <div class="company-name">Aset Perumda Air Minum Tirta Perwira</div>
                                <div class="company-subtitle">Kabupaten Purbalingga</div>
                            </div>

                            <div class="main-content">
                                <div class="info-section">
                                    <div class="asset-number">{{ $asset->assets_number }}</div>
                                    <div class="asset-name" title="{{ $asset->name }}">{{ Str::limit($asset->name, 50) }}</div>
                                    <div class="asset-meta">
                                        <span class="asset-category">{{ $asset->categoryAsset->display_name ?? 'Umum' }}</span>
                                        @if ($asset->brand)
                                            <span class="asset-brand">{{ $asset->brand }}</span>
                                        @endif
                                        @if ($asset->purchase_date)
                                            <span class="asset-year">Tahun {{ $asset->purchase_date->format('Y') }}</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="qr-section">
                                    <div class="qr-code">
                                        <img src="data:image/png;base64,{{ $qrPng }}" alt="QR Code {{ $asset->assets_number }}">
                                    </div>
                                    <div class="qr-label">Scan untuk<br>Monitoring</div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endforeach

    @include('partials.bulk-print-script')
    <script>
        (function () {
            var zipForm = document.getElementById('png-zip-download-form');

            if (! zipForm) {
                return;
            }

            zipForm.addEventListener('submit', function (event) {
                if (window.assetaBulkPrint && window.assetaBulkPrint(zipForm, 'zip')) {
                    event.preventDefault();
                }
            });
        })();
    </script>

</body>

</html>

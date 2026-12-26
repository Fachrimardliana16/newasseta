<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Label ATK - {{ $items->count() }} Barang</title>
    <style>
        @page {
            size: A4;
            margin: 5mm;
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
            background: #f1f5f9;
            padding: 18px;
            color: #0f172a;
        }

        #print-area {
            display: grid;
            grid-template-columns: repeat(3, 62mm);
            gap: 2mm;
            justify-content: center;
            max-width: 210mm;
            margin: 0 auto;
        }

        .sticker {
            width: 62mm;
            height: 36mm;
            background: #fff;
            display: flex;
            align-items: center;
            gap: 2.5mm;
            padding: 2.5mm;
            overflow: hidden;
            page-break-inside: avoid;
            position: relative;
            border: 1px dashed #cbd5e1;
            border-radius: 2.5mm;
        }

        .sticker::before {
            content: '';
            position: absolute;
            left: 0;
            top: 3mm;
            bottom: 3mm;
            width: 1mm;
            border-radius: 999px;
            background: linear-gradient(180deg, #059669, #047857);
        }

        .qr-box {
            width: 25mm;
            height: 25mm;
            flex: 0 0 25mm;
            padding: 1mm;
            background: #fff;
            border: 0.4mm solid #d1fae5;
            border-radius: 2mm;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            margin-left: 0.8mm;
        }

        .qr-box img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: contain;
            image-rendering: pixelated;
        }

        .content {
            min-width: 0;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .eyebrow {
            display: flex;
            align-items: center;
            gap: 1mm;
            font-size: 5pt;
            font-weight: bold;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #047857;
            margin-bottom: 1mm;
        }

        .eyebrow::before {
            content: '';
            width: 1.4mm;
            height: 1.4mm;
            border-radius: 50%;
            background: #10b981;
            flex: 0 0 auto;
        }

        .item-name {
            font-size: 7.5pt;
            font-weight: bold;
            color: #0f172a;
            line-height: 1.22;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            max-height: 9.2mm;
        }

        .item-code {
            margin-top: 1.2mm;
            font-family: "Courier New", monospace;
            font-size: 8.5pt;
            font-weight: bold;
            letter-spacing: 0.04em;
            color: #1e3a8a;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .item-meta {
            margin-top: 0.8mm;
            font-size: 5.5pt;
            color: #64748b;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .no-print {
            text-align: center;
            margin-bottom: 18px;
        }

        .btn-print {
            padding: 13px 34px;
            font-size: 17px;
            background: #047857;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: bold;
        }

        .btn-print:hover {
            background: #065f46;
        }

        @media print {
            html, body {
                width: 210mm;
                margin: 0;
                padding: 0;
                background: #fff !important;
            }

            body {
                padding: 5mm;
            }

            #print-area {
                display: grid;
                grid-template-columns: repeat(3, 62mm);
                gap: 2mm;
                justify-content: center;
                max-width: none;
                margin: 0 auto;
            }

            .sticker {
                width: 62mm;
                height: 36mm;
                margin: 0;
                border: none;
                border-radius: 0;
                page-break-inside: avoid;
                overflow: hidden;
            }

            .sticker::before {
                display: none;
            }

            .sticker:nth-child(3n)::after {
                content: '';
                position: absolute;
                right: -1mm;
                top: 0;
                bottom: 0;
                width: 1px;
                border-right: 1px dashed #cbd5e1;
            }

            .sticker:nth-child(3n) + .sticker {
                padding-left: 3mm;
            }

            .sticker:nth-child(21n)::after,
            .sticker:nth-child(21n-1)::after,
            .sticker:nth-child(21n-2)::after {
                border-right: none;
            }

            .sticker:nth-child(21n) {
                page-break-after: always;
            }

            .no-print {
                display: none !important;
            }

            .qr-box {
                border: 0.3mm solid #d1fae5;
            }
        }
    </style>
</head>

<body>
    <div class="no-print">
        <h2>Preview QR Label ATK — {{ $items->count() }} Barang</h2>
        <button class="btn-print" onclick="window.print()">Print Semua Label QR (Ctrl + P)</button>
        <p style="margin-top:10px; color:#64748b;">
            Ukuran Label: 62 × 36 mm | Kertas: A4<br>
            Total: {{ $items->count() }} label | Halaman: {{ ceil($items->count() / 21) }} lembar<br>
            Layout: 3 kolom × 7 baris per halaman (21 label/halaman)
        </p>
    </div>

    <div id="print-area">
        @foreach ($items as $item)
            @php
                $qrValue = $item->barcode ?: $item->id;
                $qrPng = DNS2D::getBarcodePNG($qrValue, 'QRCODE', 12, 12);
            @endphp
            <div class="sticker">
                <div class="qr-box">
                    <img src="data:image/png;base64,{{ $qrPng }}" alt="QR Code {{ $item->name }}">
                </div>
                <div class="content">
                    <div class="eyebrow">Ambil ATK</div>
                    <div class="item-name">{{ $item->name }}</div>
                    <div class="item-code">{{ $qrValue }}</div>
                    <div class="item-meta">{{ $item->category ?: 'Tanpa kategori' }} · {{ $item->unit }}</div>
                </div>
            </div>
        @endforeach
    </div>
</body>

</html>

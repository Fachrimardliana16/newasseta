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
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            padding: 20px;
        }

        #print-area {
            display: grid;
            grid-template-columns: repeat(2, 100mm);
            gap: 2mm;
            justify-content: center;
            max-width: 210mm;
            margin: 0 auto;
        }

        .sticker {
            width: 100mm;
            height: 40mm;
            background: white;
            display: flex;
            overflow: hidden;
            page-break-inside: avoid;
            position: relative;
            border: 1px dashed #cbd5e1;
        }

        .qr-column {
            width: 34mm;
            min-width: 34mm;
            height: 40mm;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2mm;
            border-right: 1px dashed #cbd5e1;
            flex-shrink: 0;
        }

        .qr-code {
            width: 28mm;
            height: 28mm;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .qr-code img {
            width: 100%;
            height: 100%;
            display: block;
            object-fit: contain;
            image-rendering: pixelated;
        }

        .content-column {
            flex: 1;
            min-width: 0;
            padding: 3mm 3.5mm;
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 1.2mm;
            overflow: hidden;
        }

        .eyebrow {
            font-size: 5.5pt;
            font-weight: bold;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #047857;
        }

        .item-name {
            font-size: 9pt;
            font-weight: bold;
            color: #0f172a;
            line-height: 1.25;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .item-barcode {
            font-size: 10pt;
            font-weight: bold;
            font-family: "Courier New", monospace;
            color: #1e3a8a;
            letter-spacing: 0.4px;
        }

        .item-meta {
            font-size: 6.5pt;
            color: #475569;
        }

        .no-print {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn-print {
            padding: 14px 36px;
            font-size: 18px;
            background: #047857;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        .btn-print:hover {
            background: #065f46;
        }

        @media print {
            html, body {
                width: 210mm;
                margin: 0;
                padding: 0;
                background: white !important;
            }

            body {
                padding: 5mm;
            }

            #print-area {
                display: grid;
                grid-template-columns: repeat(2, 100mm);
                gap: 2mm;
                justify-content: center;
            }

            .sticker {
                border: none;
                margin: 0;
                page-break-inside: avoid;
                overflow: hidden;
            }

            .sticker:nth-child(odd)::after {
                content: '';
                position: absolute;
                right: -1mm;
                top: 0;
                bottom: 0;
                width: 1px;
                border-right: 1px dashed #999;
            }

            .sticker:nth-child(2n)::after {
                content: '';
                position: absolute;
                left: -101mm;
                bottom: -1mm;
                width: 202mm;
                height: 1px;
                border-bottom: 1px dashed #999;
            }

            .sticker:nth-child(14n)::after,
            .sticker:nth-child(14n-1)::after {
                border-bottom: none;
            }

            .sticker:nth-child(14n) {
                page-break-after: always;
            }

            .no-print {
                display: none !important;
            }

            .qr-column {
                border-right: none;
            }
        }
    </style>
</head>

<body>
    <div class="no-print">
        <h2>Preview QR Label ATK — {{ $items->count() }} Barang</h2>
        <button class="btn-print" onclick="window.print()">Print Semua Label QR (Ctrl + P)</button>
        <p style="margin-top:10px; color:#666;">
            Ukuran Label: 100 × 40 mm | Kertas: A4<br>
            Total: {{ $items->count() }} label | Halaman: {{ ceil($items->count() / 14) }} lembar<br>
            Layout: 2 kolom × 7 baris per halaman (14 label/halaman)
        </p>
    </div>

    <div id="print-area">
        @foreach ($items as $item)
            @php
                $qrValue = $item->barcode ?: $item->id;
                $qrPng = DNS2D::getBarcodePNG($qrValue, 'QRCODE', 12, 12);
            @endphp
            <div class="sticker">
                <div class="qr-column">
                    <div class="qr-code">
                        <img src="data:image/png;base64,{{ $qrPng }}" alt="QR Code {{ $item->name }}">
                    </div>
                </div>
                <div class="content-column">
                    <div class="eyebrow">Ambil ATK · Scan QR</div>
                    <div class="item-name">{{ $item->name }}</div>
                    <div class="item-barcode">{{ $qrValue }}</div>
                    <div class="item-meta">{{ $item->category ?: 'Tanpa kategori' }} · {{ $item->unit }}</div>
                </div>
            </div>
        @endforeach
    </div>
</body>

</html>

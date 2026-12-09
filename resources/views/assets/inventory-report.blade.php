@php
    $forPdf = $forPdf ?? false;
@endphp
<!DOCTYPE html>
<html lang="id" xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:w="urn:schemas-microsoft-com:office:word">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Inventaris Aset</title>
    <!--[if gte mso 9]>
    <xml><w:WordDocument><w:View>Print</w:View><w:Zoom>90</w:Zoom></w:WordDocument></xml>
    <![endif]-->
    <style>
        @page { size: A4 landscape; margin: 2.5cm 3cm 3cm 4cm; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 24px; background: #f1f5f9; color: #0f172a; font-family: Arial, Helvetica, sans-serif; font-size: 12px; }
        body.pdf-body { background: #fff; padding: 0; }
        .sheet.pdf-sheet { max-width: none; border: 0; border-radius: 0; padding: 0; background: #fff; }
        .toolbar { max-width: 1180px; margin: 0 auto 16px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; }
        .toolbar a, .toolbar button { display: inline-flex; align-items: center; gap: 6px; border: 1px solid #cbd5e1; border-radius: 8px; background: #fff; color: #0f172a; cursor: pointer; font-size: 12px; font-weight: 700; padding: 8px 12px; text-decoration: none; }
        .toolbar a.primary, .toolbar button.primary { background: #1e3a8a; border-color: #1e3a8a; color: #fff; }
        .filter-form { max-width: 1180px; margin: 0 auto 16px; display: flex; flex-wrap: wrap; align-items: end; gap: 8px; border: 1px solid #cbd5e1; border-radius: 10px; background: #fff; padding: 12px; }
        .filter-form label { display: block; margin-bottom: 4px; color: #475569; font-size: 11px; font-weight: 700; }
        .filter-form select { min-width: 190px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; color: #0f172a; font-size: 12px; padding: 7px 9px; }
        .filter-form button, .filter-form a { border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; color: #0f172a; cursor: pointer; font-size: 12px; font-weight: 700; padding: 7px 11px; text-decoration: none; }
        .filter-form button { background: #1e3a8a; border-color: #1e3a8a; color: #fff; }
        .sheet { max-width: 1180px; margin: 0 auto; background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; padding: 26px; }
        .report-header { border-bottom: 2px solid #1e3a8a; padding-bottom: 12px; }
        .brand { color: #1e3a8a; font-size: 13px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        h1 { margin: 6px 0 0; font-size: 22px; letter-spacing: -.01em; }
        .meta { margin: 6px 0 0; color: #475569; font-size: 11px; line-height: 1.55; }
        .summary { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 14px; }
        .summary div { flex: 1 1 180px; border: 1px solid #e2e8f0; border-radius: 8px; background: #f8fafc; padding: 9px 11px; }
        .summary span { display: block; color: #64748b; font-size: 10px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; }
        .summary strong { display: block; margin-top: 3px; font-size: 15px; }
        .location { margin-top: 22px; }
        .location > h2 { margin: 0; border-bottom: 1px solid #cbd5e1; padding-bottom: 6px; color: #1e3a8a; font-size: 15px; }
        .sub-location { margin-top: 12px; }
        .sub-location > h3 { margin: 0 0 6px; color: #334155; font-size: 12px; }
        .sub-location > h3 span { color: #64748b; font-weight: 400; }
        table { width: 100%; border-collapse: collapse; font-size: 10.5px; }
        thead { display: table-header-group; }
        th { border: 1px solid #94a3b8; background: #e2e8f0; padding: 6px 5px; text-align: left; font-size: 9.5px; letter-spacing: .03em; text-transform: uppercase; }
        td { border: 1px solid #cbd5e1; padding: 5px; vertical-align: top; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        .num { text-align: right; white-space: nowrap; }
        tfoot td { background: #f1f5f9; font-weight: 700; }
        .empty { margin-top: 24px; border: 1px dashed #cbd5e1; border-radius: 8px; color: #64748b; padding: 30px; text-align: center; }
        .signature { margin-top: 34px; text-align: right; }
        .signature div { width: 230px; margin-left: auto; text-align: center; color: #334155; font-size: 11px; }
        .signature .line { margin-top: 54px; border-top: 1px solid #64748b; padding-top: 4px; }
        .generated { margin-top: 18px; color: #94a3b8; font-size: 9.5px; text-align: right; }
        @media print {
            body { background: #fff; padding: 0; font-size: 10px; }
            .toolbar, .filter-form { display: none !important; }
            .sheet { max-width: none; border: 0; border-radius: 0; padding: 0; }
            .location { page-break-inside: auto; }
            table { page-break-inside: auto; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body class="{{ $forPdf ? 'pdf-body' : '' }}">
    @if (! $forPdf)
    <div class="toolbar">
        <div class="flex" style="display:flex;flex-wrap:wrap;gap:8px;">
            <a href="{{ route('app.assets.index') }}">&larr; Kembali ke Data Aset</a>
            <button type="button" class="primary" onclick="window.print()">Cetak</button>
            <a class="primary" href="{{ route('app.assets.inventory', array_merge(request()->query(), ['download' => 'pdf'])) }}" title="Laporan PDF A4 dengan kop, watermark, dan QR verifikasi">Unduh PDF (.pdf)</a>
            <a href="{{ route('app.assets.inventory', array_merge(request()->query(), ['download' => 1])) }}" title="File .docx dapat dibuka di Microsoft Word atau diunggah ke Google Docs">Unduh Word (.docx)</a>
        </div>
    </div>

    <form method="GET" action="{{ route('app.assets.inventory') }}" class="filter-form">
        <div>
            <label for="location">Lokasi</label>
            <select id="location" name="location">
                <option value="">Semua lokasi</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}" @selected($locationId === $location->id)>{{ $location->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="sub_location">Sub Lokasi</label>
            <select id="sub_location" name="sub_location">
                <option value="">Semua sub lokasi</option>
                @foreach ($subLocations as $subLocation)
                    <option value="{{ $subLocation->id }}" data-location="{{ $subLocation->location_id }}" @selected($subLocationId === $subLocation->id)>{{ $subLocation->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit">Terapkan</button>
        <a href="{{ route('app.assets.inventory') }}">Reset</a>
    </form>
    @endif

<div class="sheet {{ $forPdf ? 'pdf-sheet' : '' }}">
    @if ($forPdf)
    @include('pdf.partials.letterhead')
    <h1 style="margin:8px 0 0;text-align:center;font-size:16px;text-transform:uppercase;">Daftar Inventaris Aset</h1>
    <p class="meta" style="text-align:center;">
        @if ($filterLocation)
            Lokasi: <strong>{{ $filterLocation->name }}</strong>
        @else
            Semua lokasi
        @endif
        @if ($filterSubLocation)
            &middot; Sub Lokasi: <strong>{{ $filterSubLocation->name }}</strong>
        @endif
        &middot; Dicetak: {{ $generatedAt->translatedFormat('d F Y H:i') }}
    </p>
    <table style="width:100%;border-collapse:separate;border-spacing:6px 0;margin-top:14px;">
        <tr>
            <td style="width:33.33%;vertical-align:top;border:1px solid #dbeafe;background:#eff6ff;padding:9px 11px;">
                <span style="display:block;font-size:10px;font-weight:bold;letter-spacing:.06em;text-transform:uppercase;color:#64748b;">Jumlah Aset</span>
                <strong style="display:block;margin-top:3px;font-size:15px;color:#0f172a;">{{ number_format($assetCount, 0, ',', '.') }} unit</strong>
            </td>
            <td style="width:33.33%;vertical-align:top;border:1px solid #dbeafe;background:#eff6ff;padding:9px 11px;">
                <span style="display:block;font-size:10px;font-weight:bold;letter-spacing:.06em;text-transform:uppercase;color:#64748b;">Nilai Perolehan</span>
                <strong style="display:block;margin-top:3px;font-size:15px;color:#0f172a;">Rp {{ number_format($totalValue, 0, ',', '.') }}</strong>
            </td>
            <td style="width:33.33%;vertical-align:top;border:1px solid #dbeafe;background:#eff6ff;padding:9px 11px;">
                <span style="display:block;font-size:10px;font-weight:bold;letter-spacing:.06em;text-transform:uppercase;color:#64748b;">Jumlah Lokasi</span>
                <strong style="display:block;margin-top:3px;font-size:15px;color:#0f172a;">{{ $grouped->count() }} lokasi</strong>
            </td>
        </tr>
    </table>
    @else
    <header class="report-header">
        <p class="brand">{{ $brandName }}</p>
        <h1>Daftar Inventaris Aset</h1>
        <p class="meta">
            @if ($filterLocation)
                Lokasi: <strong>{{ $filterLocation->name }}</strong>
            @else
                Semua lokasi
            @endif
            @if ($filterSubLocation)
                &middot; Sub Lokasi: <strong>{{ $filterSubLocation->name }}</strong>
            @endif
            &middot; Dicetak: {{ $generatedAt->translatedFormat('d F Y H:i') }}
        </p>
        <div class="summary">
            <div><span>Jumlah Aset</span><strong>{{ number_format($assetCount, 0, ',', '.') }} unit</strong></div>
            <div><span>Nilai Perolehan</span><strong>Rp {{ number_format($totalValue, 0, ',', '.') }}</strong></div>
            <div><span>Jumlah Lokasi</span><strong>{{ $grouped->count() }} lokasi</strong></div>
        </div>
    </header>
    @endif

    @forelse ($grouped as $locationName => $subGroups)
        @php
            $locationAssets = $subGroups->flatten(1);
            $locationValue = $locationAssets->sum(fn ($asset) => (float) $asset->price);
        @endphp
        <section class="location">
            <h2>{{ $locationName }} <span style="color:#64748b;font-size:11px;font-weight:400;">({{ $locationAssets->count() }} aset &middot; Rp {{ number_format($locationValue, 0, ',', '.') }})</span></h2>

            @foreach ($subGroups as $subLocationName => $rows)
                @php $subValue = $rows->sum(fn ($asset) => (float) $asset->price); @endphp
                <div class="sub-location">
                    <h3>{{ $subLocationName }} <span>&middot; {{ $rows->count() }} aset</span></h3>
                    <table>
                        <thead>
                            <tr>
                                <th style="width:26px;">No</th>
                                <th style="width:72px;">Kode Aset</th>
                                <th>Nama Aset</th>
                                <th style="width:76px;">Kategori</th>
                                <th style="width:50px;">Merk</th>
                                <th style="width:58px;">Kondisi</th>
                                <th style="width:54px;">Status</th>
                                <th style="width:86px;">Penanggung Jawab</th>
                                <th style="width:72px;">No. Akun</th>
                                <th style="width:58px;">Tgl Transaksi</th>
                                <th style="width:78px;">Bukti</th>
                                <th style="width:72px;">Harga</th>
                                <th style="width:58px;">Perolehan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($rows as $index => $asset)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $asset->assets_number }}</td>
                                    <td>{{ $asset->name }}</td>
                                    <td>{{ $asset->categoryAsset?->display_name ?? '-' }}</td>
                                    <td>{{ $asset->brand ?: '-' }}</td>
                                    <td>{{ $asset->conditionAsset?->name ?? '-' }}</td>
                                    <td>{{ $asset->assetsStatus?->name ?? '-' }}</td>
                                    <td>{{ $asset->latestMutation?->AssetsMutationemployee?->name ?? '-' }}</td>
                                    <td>{{ $asset->account_number ?: '-' }}</td>
                                    <td>{{ $asset->accounting_transaction_date?->format('d/m/Y') ?? '-' }}</td>
                                    <td>{{ $asset->accounting_proof ?: '-' }}</td>
                                    <td class="num">Rp {{ number_format((float) $asset->price, 0, ',', '.') }}</td>
                                    <td>{{ $asset->purchase_date?->format('d/m/Y') ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="11">Subtotal {{ $subLocationName }} ({{ $rows->count() }} aset)</td>
                                <td class="num">Rp {{ number_format($subValue, 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endforeach
        </section>
    @empty
        <p class="empty">Belum ada aset yang ditempatkan pada lokasi yang dipilih.</p>
    @endforelse

    <div class="signature">
        <div>
            <p>Mengetahui,</p>
            <div class="line">Penanggung Jawab Inventaris</div>
        </div>
    </div>
    <p class="generated">Dokumen ini dihasilkan oleh {{ $brandName }} pada {{ $generatedAt->format('d/m/Y H:i') }}.</p>

    @if ($forPdf)
        @include('pdf.partials.verification', ['verificationTitle' => 'Daftar Inventaris Aset', 'verificationReference' => ($filterLocation?->name ?? 'Semua lokasi').' · '.($filterSubLocation?->name ?? 'Semua sub lokasi')])
    @endif
</div>

    @if (! $forPdf)
    <script>
        (function () {
            var location = document.getElementById('location');
            var subLocation = document.getElementById('sub_location');
            if (!location || !subLocation) return;

            function sync() {
                var selected = location.value;
                Array.prototype.forEach.call(subLocation.options, function (option) {
                    if (!option.dataset.location) return;
                    var hidden = selected !== '' && option.dataset.location !== selected;
                    option.hidden = hidden;
                    option.disabled = hidden;
                });
                if (subLocation.selectedOptions.length && subLocation.selectedOptions[0].disabled) {
                    subLocation.value = '';
                }
            }

            location.addEventListener('change', sync);
            sync();
        })();
    </script>
    @endif
</body>
</html>

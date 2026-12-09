<?php

namespace App\Support;

use App\Models\Asset;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsSubLocation;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use RuntimeException;
use ZipArchive;

final class AssetInventoryWordDocument
{
    /**
     * @param  Collection<string, Collection<string, Collection<int, Asset>>>  $grouped
     */
    public function __construct(
        private readonly Collection $grouped,
        private readonly int $assetCount,
        private readonly float $totalValue,
        private readonly string $brandName,
        private readonly Carbon $generatedAt,
        private readonly ?MasterAssetsLocation $filterLocation = null,
        private readonly ?MasterAssetsSubLocation $filterSubLocation = null,
    ) {}

    public function build(): string
    {
        $path = tempnam(sys_get_temp_dir(), 'inventaris-');

        if ($path === false) {
            throw new RuntimeException('Tidak dapat membuat file sementara.');
        }

        $docxPath = $path.'.docx';
        @unlink($path);

        $zip = new ZipArchive;

        if ($zip->open($docxPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new RuntimeException('Tidak dapat membuat dokumen Word.');
        }

        $zip->addFromString('[Content_Types].xml', $this->contentTypesXml());
        $zip->addFromString('_rels/.rels', $this->rootRelationshipsXml());
        $zip->addFromString('word/_rels/document.xml.rels', $this->documentRelationshipsXml());
        $zip->addFromString('word/styles.xml', $this->stylesXml());
        $zip->addFromString('word/document.xml', $this->documentXml());

        if (! $zip->close()) {
            @unlink($docxPath);

            throw new RuntimeException('Dokumen Word gagal diselesaikan.');
        }

        return $docxPath;
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            .'<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            .'<Default Extension="xml" ContentType="application/xml"/>'
            .'<Override PartName="/word/document.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.document.main+xml"/>'
            .'<Override PartName="/word/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.wordprocessingml.styles+xml"/>'
            .'</Types>';
    }

    private function rootRelationshipsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="word/document.xml"/>'
            .'</Relationships>';
    }

    private function documentRelationshipsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            .'<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            .'</Relationships>';
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:styles xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:docDefaults><w:rPrDefault><w:rPr><w:rFonts w:ascii="Arial" w:hAnsi="Arial" w:eastAsia="Arial" w:cs="Arial"/>'
            .'<w:sz w:val="20"/><w:szCs w:val="20"/></w:rPr></w:rPrDefault>'
            .'<w:pPrDefault><w:pPr><w:spacing w:after="80"/></w:pPr></w:pPrDefault></w:docDefaults>'
            .'<w:style w:type="paragraph" w:default="1" w:styleId="Normal"><w:name w:val="Normal"/><w:qFormat/></w:style>'
            .'</w:styles>';
    }

    private function documentXml(): string
    {
        $body = $this->paragraph($this->brandName, [
            'bold' => true,
            'size' => 18,
            'color' => '1E3A8A',
            'after' => 60,
            'uppercase' => true,
            'align' => 'center',
        ]);

        $body .= $this->paragraph('Daftar Inventaris Aset', [
            'bold' => true,
            'size' => 34,
            'color' => '0F172A',
            'after' => 100,
            'align' => 'center',
        ]);

        $scope = $this->filterLocation !== null
            ? 'Lokasi: '.$this->filterLocation->name
            : 'Semua lokasi';

        if ($this->filterSubLocation !== null) {
            $scope .= ' · Sub Lokasi: '.$this->filterSubLocation->name;
        }

        $body .= $this->paragraph($scope.' · Dicetak: '.$this->generatedAt->format('d/m/Y H:i'), [
            'size' => 18,
            'color' => '475569',
            'after' => 140,
            'align' => 'center',
        ]);

        $body .= $this->paragraph(
            'Jumlah Aset: '.number_format($this->assetCount, 0, ',', '.').' unit'
            .'     Nilai Perolehan: Rp '.number_format($this->totalValue, 0, ',', '.')
            .'     Jumlah Lokasi: '.$this->grouped->count().' lokasi',
            ['bold' => true, 'size' => 19, 'color' => '334155', 'after' => 220, 'align' => 'center'],
        );

        if ($this->grouped->isEmpty()) {
            $body .= $this->paragraph('Belum ada aset yang ditempatkan pada lokasi yang dipilih.', [
                'size' => 20,
                'color' => '64748B',
            ]);
        }

        foreach ($this->grouped as $locationName => $subGroups) {
            $locationAssets = $subGroups->flatMap(fn (Collection $rows): Collection => $rows);
            $locationValue = $locationAssets->sum(fn (Asset $asset): float => (float) $asset->price);

            $body .= $this->paragraph(
                'Lokasi: '.$locationName.' ('.$locationAssets->count().' aset · Rp '.number_format($locationValue, 0, ',', '.').')',
                ['bold' => true, 'size' => 23, 'color' => '1E3A8A', 'before' => 220, 'after' => 100, 'keep_next' => true],
            );

            foreach ($subGroups as $subLocationName => $rows) {
                $subValue = $rows->sum(fn (Asset $asset): float => (float) $asset->price);

                $body .= $this->paragraph(
                    'Sub Lokasi: '.$subLocationName.' · '.$rows->count().' aset',
                    ['bold' => true, 'size' => 19, 'color' => '334155', 'before' => 100, 'after' => 60, 'keep_next' => true],
                );

                $body .= $this->assetTable($rows, $subLocationName, $subValue);
            }
        }

        $body .= $this->spacer(220);
        $body .= $this->paragraph('Mengetahui,', ['size' => 19, 'color' => '334155', 'align' => 'right']);
        $body .= $this->spacer(500);
        $body .= $this->paragraph('(Penanggung Jawab Inventaris)', ['size' => 19, 'color' => '334155', 'align' => 'right']);
        $body .= $this->spacer(220);
        $body .= $this->paragraph(
            'Dokumen ini dihasilkan oleh '.$this->brandName.' pada '.$this->generatedAt->format('d/m/Y H:i').'.',
            ['size' => 15, 'color' => '94A3B8', 'align' => 'right'],
        );

        $verification = ReportVerification::make('Daftar Inventaris Aset', $this->verificationReference());
        $body .= $this->paragraph(
            'Kode verifikasi: '.$verification['code'],
            ['size' => 16, 'color' => '1E3A8A', 'align' => 'right', 'bold' => true],
        );

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            .'<w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main">'
            .'<w:body>'.$body
            .'<w:sectPr>'
            .'<w:pgSz w:w="16838" w:h="11906" w:orient="landscape"/>'
            .'<w:pgMar w:top="1417" w:right="1701" w:bottom="1701" w:left="2268" w:header="360" w:footer="360" w:gutter="0"/>'
            .'</w:sectPr></w:body></w:document>';
    }

    private function verificationReference(): string
    {
        return ($this->filterLocation?->name ?? 'Semua lokasi')
            .' · '.($this->filterSubLocation?->name ?? 'Semua sub lokasi');
    }

    /**
     * @param  Collection<int, Asset>  $assets
     */
    private function assetTable(Collection $assets, string $subLocationName, float $subValue): string
    {
        $widths = [450, 1150, 2300, 1300, 950, 950, 850, 1400, 1250, 950, 1300, 1250, 800];
        $headers = ['No', 'Kode Aset', 'Nama Aset', 'Kategori', 'Merk', 'Kondisi', 'Status', 'Penanggung Jawab', 'No. Akun', 'Tgl Transaksi', 'Bukti', 'Harga', 'Perolehan'];
        $rightAlignedColumns = [11, 12];

        $xml = '<w:tbl><w:tblPr><w:tblW w:w="14900" w:type="dxa"/>'
            .'<w:tblBorders>'
            .$this->tableBorder('top').$this->tableBorder('left').$this->tableBorder('bottom')
            .$this->tableBorder('right').$this->tableBorder('insideH').$this->tableBorder('insideV')
            .'</w:tblBorders><w:tblLayout w:type="fixed"/>'
            .'<w:tblCellMar><w:top w:w="40" w:type="dxa"/><w:left w:w="70" w:type="dxa"/>'
            .'<w:bottom w:w="40" w:type="dxa"/><w:right w:w="70" w:type="dxa"/></w:tblCellMar>'
            .'</w:tblPr><w:tblGrid>';

        foreach ($widths as $width) {
            $xml .= '<w:gridCol w:w="'.$width.'"/>';
        }

        $xml .= '</w:tblGrid><w:tr><w:trPr><w:tblHeader/></w:trPr>';

        foreach ($headers as $index => $header) {
            $xml .= $this->cell($header, $widths[$index], true, '1E3A8A', 'FFFFFF', in_array($index, $rightAlignedColumns, true) ? 'right' : 'left');
        }

        $xml .= '</w:tr>';

        foreach ($assets->values() as $index => $asset) {
            $values = [
                (string) ($index + 1),
                (string) $asset->assets_number,
                (string) $asset->name,
                (string) ($asset->categoryAsset?->name ?? '-'),
                (string) ($asset->brand ?: '-'),
                (string) ($asset->conditionAsset?->name ?? '-'),
                (string) ($asset->assetsStatus?->name ?? '-'),
                (string) ($asset->latestMutation?->AssetsMutationemployee?->name ?? '-'),
                (string) ($asset->account_number ?: '-'),
                $asset->accounting_transaction_date?->format('d/m/Y') ?? '-',
                (string) ($asset->accounting_proof ?: '-'),
                'Rp '.number_format((float) $asset->price, 0, ',', '.'),
                $asset->purchase_date->format('d/m/Y'),
            ];

            $xml .= '<w:tr>';

            foreach ($values as $column => $value) {
                $xml .= $this->cell($value, $widths[$column], false, null, null, in_array($column, $rightAlignedColumns, true) ? 'right' : 'left');
            }

            $xml .= '</w:tr>';
        }

        $subtotal = [
            '',
            'Subtotal',
            $subLocationName.' ('.$assets->count().' aset)',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            '',
            'Rp '.number_format($subValue, 0, ',', '.'),
            '',
        ];

        $xml .= '<w:tr>';

        foreach ($subtotal as $column => $value) {
            $xml .= $this->cell($value, $widths[$column], true, 'F1F5F9', null, $column === 11 ? 'right' : 'left');
        }

        $xml .= '</w:tr></w:tbl>';

        return $xml;
    }

    private function tableBorder(string $side): string
    {
        return '<w:'.$side.' w:val="single" w:sz="4" w:space="0" w:color="94A3B8"/>';
    }

    private function cell(
        string $text,
        int $width,
        bool $bold = false,
        ?string $fill = null,
        ?string $color = null,
        string $align = 'left',
    ): string {
        $properties = '<w:tcPr>';

        if ($width > 0) {
            $properties .= '<w:tcW w:w="'.$width.'" w:type="dxa"/>';
        }

        if ($fill !== null) {
            $properties .= '<w:shd w:val="clear" w:color="auto" w:fill="'.$fill.'"/>';
        }

        $properties .= '<w:vAlign w:val="center"/></w:tcPr>';

        return '<w:tc>'.$properties
            .$this->paragraph($text, [
                'size' => 15,
                'bold' => $bold,
                'color' => $color,
                'align' => $align,
                'after' => 0,
            ])
            .'</w:tc>';
    }

    /**
     * @param  array{bold?: bool, size?: int, color?: ?string, align?: string, before?: int, after?: int, keep_next?: bool, uppercase?: bool}  $options
     */
    private function paragraph(string $text, array $options = []): string
    {
        $size = $options['size'] ?? 20;
        $align = $options['align'] ?? 'left';
        $text = $options['uppercase'] ?? false ? mb_strtoupper($text) : $text;

        $runProperties = '<w:rFonts w:ascii="Arial" w:hAnsi="Arial" w:eastAsia="Arial" w:cs="Arial"/>'
            .'<w:sz w:val="'.$size.'"/><w:szCs w:val="'.$size.'"/>';

        if ($options['bold'] ?? false) {
            $runProperties .= '<w:b/><w:bCs/>';
        }

        if (($options['color'] ?? null) !== null) {
            $runProperties .= '<w:color w:val="'.$options['color'].'"/>';
        }

        $paragraphProperties = '<w:spacing w:before="'.($options['before'] ?? 0).'" w:after="'.($options['after'] ?? 80).'"/>'
            .'<w:jc w:val="'.$align.'"/>';

        if ($options['keep_next'] ?? false) {
            $paragraphProperties .= '<w:keepNext/>';
        }

        return '<w:p><w:pPr>'.$paragraphProperties.'</w:pPr><w:r><w:rPr>'.$runProperties.'</w:rPr>'
            .'<w:t xml:space="preserve">'.$this->escape($text).'</w:t></w:r></w:p>';
    }

    private function spacer(int $after = 120): string
    {
        return '<w:p><w:pPr><w:spacing w:after="'.$after.'"/></w:pPr></w:p>';
    }

    private function escape(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_XML1, 'UTF-8');
    }
}

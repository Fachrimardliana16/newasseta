<?php

namespace Tests\Feature;

use App\Support\PdfMerger;
use Barryvdh\DomPDF\Facade\Pdf;
use Tests\TestCase;

class PdfMergerTest extends TestCase
{
    public function test_it_merges_pdf_pages_into_one_document(): void
    {
        $first = Pdf::loadHTML('<!doctype html><html><body><h1>Halaman Satu</h1></body></html>')->output();
        $second = Pdf::loadHTML('<!doctype html><html><body><h1>Halaman Dua</h1></body></html>')->output();

        $merged = PdfMerger::merge([$first, $second]);

        $this->assertStringStartsWith('%PDF', $merged);
        $this->assertStringEndsWith("%%EOF\n", $merged);
        $this->assertSame(2, preg_match_all('/\/Type\s*\/Page\b/', $merged));
        $this->assertMatchesRegularExpression('/\/Count\s+2\b/', $merged);
    }

    public function test_it_returns_the_single_document_unchanged(): void
    {
        $first = Pdf::loadHTML('<!doctype html><html><body><h1>Hanya Satu</h1></body></html>')->output();

        $this->assertSame($first, PdfMerger::merge([$first]));
    }

    public function test_it_can_merge_pdf_files_to_a_target_path(): void
    {
        $paths = [];

        foreach (['Satu', 'Dua', 'Tiga'] as $label) {
            $path = tempnam(sys_get_temp_dir(), 'pdf-part-');
            file_put_contents($path, Pdf::loadHTML('<!doctype html><html><body><h1>'.$label.'</h1></body></html>')->output());
            $paths[] = $path;
        }

        $target = tempnam(sys_get_temp_dir(), 'pdf-merged-');

        try {
            PdfMerger::mergeFilesToPath($paths, $target);
            $merged = file_get_contents($target);

            $this->assertIsString($merged);
            $this->assertStringStartsWith('%PDF', $merged);
            $this->assertStringEndsWith("%%EOF\n", $merged);
            $this->assertSame(3, preg_match_all('/\/Type\s*\/Page\b/', $merged));
        } finally {
            @unlink($target);
            foreach ($paths as $path) {
                @unlink($path);
            }
        }
    }
}

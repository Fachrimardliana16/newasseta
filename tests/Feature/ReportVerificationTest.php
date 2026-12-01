<?php

namespace Tests\Feature;

use App\Models\ReportVerificationRecord;
use App\Support\ReportVerification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ReportVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_report_verification_builds_a_short_qr_and_verification_code(): void
    {
        $verification = ReportVerification::make('Laporan Data Aset', 'AST-2024-0001');

        $this->assertStringContainsString('/v/', $verification['url']);
        $this->assertNull(parse_url($verification['url'], PHP_URL_QUERY));
        $this->assertNotSame('', $verification['qr']);
        $this->assertSame('Asia/Jakarta', $verification['issued_at']->timezoneName);
        $this->assertMatchesRegularExpression('/^[A-Z2-9]{4}-[A-Z2-9]{4}-[A-Z2-9]{4}$/', $verification['code']);

        $rawCode = str_replace('-', '', $verification['code']);

        $this->assertDatabaseHas('report_verifications', [
            'code' => $rawCode,
            'report' => 'Laporan Data Aset',
            'reference' => 'AST-2024-0001',
        ]);
        $this->assertSame($rawCode, ReportVerificationRecord::query()->firstOrFail()->code);
    }

    public function test_a_short_verification_code_is_publicly_viewable(): void
    {
        $verification = ReportVerification::make('Laporan Data Aset', 'AST-2024-0001');

        $this->get($verification['url'])
            ->assertOk()
            ->assertSee('Dokumen Terverifikasi')
            ->assertSee('Laporan Data Aset')
            ->assertSee('AST-2024-0001')
            ->assertSee($verification['code']);
    }

    public function test_a_signed_verification_url_is_publicly_viewable(): void
    {
        $url = URL::temporarySignedRoute('reports.verify', now()->addDay(), [
            'report' => 'Laporan Data Aset',
            'reference' => 'AST-2024-0001',
            'issued_at' => now()->toIso8601String(),
            'issued_by' => 'Operator Uji',
        ]);

        $this->get($url)
            ->assertOk()
            ->assertSee('Dokumen Terverifikasi')
            ->assertSee('Laporan Data Aset')
            ->assertSee('AST-2024-0001')
            ->assertSee('Operator Uji')
            ->assertSee(ReportVerification::codeForUrl($url));
    }

    public function test_an_unsigned_verification_url_is_rejected(): void
    {
        $this->get(route('reports.verify', [
            'report' => 'Laporan Data Aset',
            'issued_at' => now()->toIso8601String(),
            'issued_by' => 'Operator Uji',
        ]))->assertForbidden();
    }
}

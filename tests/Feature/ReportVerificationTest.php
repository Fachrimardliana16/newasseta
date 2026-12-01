<?php

namespace Tests\Feature;

use App\Support\ReportVerification;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class ReportVerificationTest extends TestCase
{
    public function test_report_verification_builds_a_qr_and_verification_code(): void
    {
        $verification = ReportVerification::make('Laporan Data Aset', 'AST-2024-0001');

        $this->assertStringContainsString('/verifikasi-laporan', $verification['url']);
        $this->assertStringContainsString('signature=', $verification['url']);
        $this->assertNotSame('', $verification['qr']);
        $this->assertMatchesRegularExpression('/^[A-F0-9]{4}-[A-F0-9]{4}-[A-F0-9]{4}$/', $verification['code']);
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

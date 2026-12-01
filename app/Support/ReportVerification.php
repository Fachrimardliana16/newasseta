<?php

namespace App\Support;

use App\Models\ReportVerificationRecord;
use Illuminate\Support\Carbon;
use Milon\Barcode\Facades\DNS2DFacade as DNS2D;

final class ReportVerification
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    /**
     * Record a verification entry and build a short URL/QR for a generated report.
     *
     * The short code keeps the QR sparse while the verification page resolves the
     * full metadata from the database.
     *
     * @return array{url: string, qr: string, code: string, issued_at: Carbon, issued_by: string, report: string, reference: ?string}
     */
    public static function make(string $report, ?string $reference = null): array
    {
        $issuedAt = Wib::now();
        $issuedBy = auth()->user()?->name ?? 'Sistem';

        do {
            $code = self::generateCode();
        } while (ReportVerificationRecord::query()->where('code', $code)->exists());

        ReportVerificationRecord::query()->create([
            'code' => $code,
            'report' => $report,
            'reference' => $reference,
            'issued_by' => $issuedBy,
            'issued_at' => $issuedAt,
        ]);

        $url = route('reports.verify.code', ['code' => $code]);

        return [
            'url' => $url,
            'qr' => DNS2D::getBarcodePNG($url, 'QRCODE', 5, 5),
            'code' => self::formatCode($code),
            'issued_at' => $issuedAt,
            'issued_by' => $issuedBy,
            'report' => $report,
            'reference' => $reference,
        ];
    }

    public static function formatCode(string $code): string
    {
        return trim(chunk_split(strtoupper($code), 4, '-'), '-');
    }

    public static function codeForUrl(string $url): string
    {
        $query = [];
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);

        $hash = strtoupper(substr(hash('sha256', (string) ($query['signature'] ?? '')), 0, 12));

        return self::formatCode($hash);
    }

    private static function generateCode(): string
    {
        $code = '';
        $max = strlen(self::ALPHABET) - 1;

        for ($i = 0; $i < 12; $i++) {
            $code .= self::ALPHABET[random_int(0, $max)];
        }

        return $code;
    }
}

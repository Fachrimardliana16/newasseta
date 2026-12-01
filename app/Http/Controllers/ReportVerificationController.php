<?php

namespace App\Http\Controllers;

use App\Models\FuelCompanySetting;
use App\Models\ReportVerificationRecord;
use App\Support\ReportVerification;
use App\Support\Wib;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReportVerificationController extends Controller
{
    public function showByCode(string $code): View
    {
        $record = ReportVerificationRecord::query()
            ->where('code', strtoupper($code))
            ->firstOrFail();

        return $this->render(
            $record->report,
            $record->reference,
            $record->issued_at?->copy()->setTimezone(Wib::TIMEZONE)->locale('id') ?? Wib::now(),
            $record->issued_by ?: 'Sistem',
            ReportVerification::formatCode($record->code),
        );
    }

    public function show(Request $request): View
    {
        $report = trim((string) $request->query('report', 'Laporan'));
        $reference = trim((string) $request->query('reference', ''));
        $issuedBy = trim((string) $request->query('issued_by', 'Sistem'));

        try {
            $issuedAt = Carbon::parse((string) $request->query('issued_at'))
                ->setTimezone(Wib::TIMEZONE)
                ->locale('id');
        } catch (\Throwable) {
            $issuedAt = Wib::now()->locale('id');
        }

        return $this->render(
            $report !== '' ? $report : 'Laporan',
            $reference !== '' ? $reference : null,
            $issuedAt,
            $issuedBy !== '' ? $issuedBy : 'Sistem',
            ReportVerification::codeForUrl($request->fullUrl()),
        );
    }

    private function render(
        string $report,
        ?string $reference,
        Carbon $issuedAt,
        string $issuedBy,
        string $code,
    ): View {
        $company = FuelCompanySetting::current();

        return view('reports.verify', [
            'report' => $report,
            'reference' => $reference,
            'issuedAt' => $issuedAt,
            'issuedBy' => $issuedBy,
            'code' => $code,
            'company' => $company,
            'logo' => $this->imageDataUri($company->company_logo),
        ]);
    }

    private function imageDataUri(?string $path): ?string
    {
        if (! $path || ! Storage::disk('public')->exists($path)) {
            return null;
        }

        $mime = Storage::disk('public')->mimeType($path) ?: 'image/png';
        $bytes = Storage::disk('public')->get($path);

        if ($bytes === null) {
            return null;
        }

        return 'data:'.$mime.';base64,'.base64_encode($bytes);
    }
}

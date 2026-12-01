<?php

namespace App\Http\Controllers;

use App\Models\FuelCompanySetting;
use App\Support\ReportVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReportVerificationController extends Controller
{
    public function show(Request $request): View
    {
        $report = trim((string) $request->query('report', 'Laporan'));
        $reference = trim((string) $request->query('reference', ''));
        $issuedBy = trim((string) $request->query('issued_by', 'Sistem'));

        try {
            $issuedAt = Carbon::parse((string) $request->query('issued_at'))->locale('id');
        } catch (\Throwable) {
            $issuedAt = now()->locale('id');
        }

        $company = FuelCompanySetting::current();

        return view('reports.verify', [
            'report' => $report !== '' ? $report : 'Laporan',
            'reference' => $reference !== '' ? $reference : null,
            'issuedAt' => $issuedAt,
            'issuedBy' => $issuedBy !== '' ? $issuedBy : 'Sistem',
            'code' => ReportVerification::codeForUrl($request->fullUrl()),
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

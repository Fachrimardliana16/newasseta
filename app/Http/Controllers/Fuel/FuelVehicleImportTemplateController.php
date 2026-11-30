<?php

namespace App\Http\Controllers\Fuel;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FuelVehicleImportTemplateController extends Controller
{
    public function __invoke(Request $request): StreamedResponse
    {
        abort_unless($request->user()?->can('view_any_fuel::vehicle'), 403);

        $headers = [
            'nomor_kendaraan',
            'pemilik',
            'jenis_kendaraan',
            'jenis_bbm',
            'model',
            'merek',
            'detail',
            'kepemilikan',
            'aktif',
        ];

        return response()->streamDownload(function () use ($headers): void {
            $handle = fopen('php://output', 'wb');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers, ';', '"', '');
            fclose($handle);
        }, 'template-import-kendaraan-bbm.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AssetPurchase;
use App\Models\AssetRequests;
use App\Support\Wib;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PurchaseInvoiceController extends Controller
{
    public function printInvoice(Request $request, $record)
    {
        abort_unless($request->user()?->can('view_asset::purchase'), 403);

        // Ambil data permintaan dengan relationship yang benar
        $assetRequest = AssetRequests::with([
            'items.category',
            'items.location',
            'items.subLocation',
            'department',
            'requestedBy',
        ])->findOrFail($record);

        abort_unless($assetRequest->isVisibleTo($request->user()), 403);

        // Ambil data pembelian dengan relationship lengkap
        $purchases = AssetPurchase::where('assetrequest_id', $record)
            ->with([
                'condition',
                'status',
                'category',
                'location',
                'subLocation',
                'user',
            ])
            ->orderBy('item_index')
            ->get();

        if ($purchases->isEmpty()) {
            abort(404, 'Data pembelian tidak ditemukan');
        }

        // Hitung total harga dari semua pembelian
        $totalPrice = $purchases->sum('price');
        $totalQuantity = $purchases->count();

        // Data untuk invoice
        $data = [
            'request' => $assetRequest,
            'purchases' => $purchases,
            'total_price' => $totalPrice,
            'total_quantity' => $totalQuantity,
            'printed_at' => Wib::now(),
        ];

        // Generate PDF
        $pdf = Pdf::loadView('invoices.purchase-invoice', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->stream('Faktur_Pembelian_'.$assetRequest->document_number.'.pdf');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\AtkItem;
use Illuminate\Http\Request;

class AtkBarcodeController extends Controller
{
    public function __invoke(Request $request)
    {
        $raw = $request->input('ids', $request->input('id', ''));
        $ids = is_array($raw) ? $raw : explode(',', (string) $raw);
        $ids = array_values(array_filter(array_map(fn ($id): string => trim((string) $id), $ids)));

        abort_if($ids === [], 404);

        $items = AtkItem::query()
            ->whereIn('id', $ids)
            ->orderBy('name')
            ->get();

        abort_if($items->isEmpty(), 404);

        return view('atk.print-qr', compact('items'));
    }
}

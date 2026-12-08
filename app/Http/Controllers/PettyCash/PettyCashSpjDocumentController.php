<?php

namespace App\Http\Controllers\PettyCash;

use App\Http\Controllers\Controller;
use App\Models\PettyCashExpense;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;

class PettyCashSpjDocumentController extends Controller
{
    public function show(PettyCashExpense $expense, string $type): Response
    {
        abort_unless(auth()->user()?->can('view_petty_cash::expense'), 403);
        abort_unless(in_array($type, ['receipt', 'request_document'], true), 404);

        $path = $type === 'receipt' ? $expense->spj_receipt : $expense->spj_request_document;

        abort_if($path === null, 404);

        $disk = Storage::disk('local');
        abort_unless($disk->exists($path), 404);

        $contents = $disk->get($path);
        $mime = $disk->mimeType($path) ?: 'application/octet-stream';

        return response($contents, 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="'.basename($path).'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}

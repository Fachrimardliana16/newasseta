<?php

namespace App\Http\Controllers;

use App\Models\ObWorkReport;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ObReportPhotoController extends Controller
{
    public function __invoke(ObWorkReport $report): StreamedResponse
    {
        $user = auth()->user();

        abort_unless($user instanceof User && $user->can('view_any_facility_care'), 403);

        $canView = $user->isFacilityManager()
            || $report->assigned_to === $user->getKey()
            || $report->users_id === $user->getKey();

        abort_unless($canView, 403);

        $path = $report->photo;

        abort_if(! is_string($path) || $path === '', 404);

        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($path)) {
                return Storage::disk($disk)->response($path);
            }
        }

        abort(404);
    }
}

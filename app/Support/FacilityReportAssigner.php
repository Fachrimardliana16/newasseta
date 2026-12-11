<?php

namespace App\Support;

use App\Models\ObWorkReport;
use App\Models\User;
use App\Notifications\FacilityReportAssignedNotification;

final class FacilityReportAssigner
{
    public static function assign(ObWorkReport $report, ?User $assignee): void
    {
        $previous = $report->assigned_to;

        $report->forceFill(['assigned_to' => $assignee?->getKey()])->save();

        AdminActivity::log('assigned', 'Laporan Facility Care ditugaskan', $report, [
            'assigned_to' => $assignee?->getKey(),
            'previous_assigned_to' => $previous,
        ]);

        if ($assignee !== null && $previous !== $assignee->getKey()) {
            $assignee->notify(new FacilityReportAssignedNotification($report));
        }
    }
}

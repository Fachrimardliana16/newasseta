<?php

namespace App\Notifications;

use App\Models\ObWorkReport;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class FacilityReportAssignedNotification extends Notification
{
    use Queueable;

    public function __construct(private readonly ObWorkReport $report) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $label = $this->report->report_type === 'complaint'
            ? 'Pengaduan fasilitas'
            : 'Laporan Facility Care';

        return [
            'report_id' => $this->report->getKey(),
            'type' => 'facility_assigned',
            'message' => $label.' ditugaskan kepada Anda: '.$this->report->task,
            'url' => route('app.ob-reports', [
                'type' => $this->report->report_type === 'complaint' ? 'complaint' : 'task',
                'reportId' => $this->report->getKey(),
            ]).'#report-'.$this->report->getKey(),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return $this->toArray($notifiable);
    }
}

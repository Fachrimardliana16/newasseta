<?php

namespace App\Support;

use App\Models\Agenda;
use App\Models\AssetDisposal;
use App\Models\AssetMaintenance;
use App\Models\AssetMonitoring;
use App\Models\AssetMutation;
use App\Models\AssetPurchase;
use App\Models\AssetRequests;
use App\Models\AssetTax;
use App\Models\AtkStockMovement;
use App\Models\Employee;
use App\Models\FuelBalance;
use App\Models\FuelTransaction;
use App\Models\ObWorkReport;
use App\Models\PettyCashDeposit;
use App\Models\PettyCashExpense;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;

/**
 * Creates one agenda entry for a record created in another module, so the
 * operational record and its agenda do not have to be entered twice.
 */
final class AgendaAutoCreator
{
    private static int $suppressionDepth = 0;

    /**
     * Run a callback without creating automatic agenda entries for records
     * created inside it, used when records are side effects of data entry.
     */
    public static function withoutAutoAgenda(callable $callback): mixed
    {
        self::$suppressionDepth++;

        try {
            return $callback();
        } finally {
            self::$suppressionDepth--;
        }
    }

    public function createFor(Model $record): void
    {
        if (self::$suppressionDepth > 0) {
            return;
        }

        $label = Agenda::RELATED_LABELS[$record::class] ?? null;

        if ($label === null) {
            return;
        }

        $relatedType = $record->getMorphClass();
        $relatedId = (string) $record->getKey();

        $exists = Agenda::query()
            ->withTrashed()
            ->where('related_type', $relatedType)
            ->where('related_id', $relatedId)
            ->exists();

        if ($exists) {
            return;
        }

        try {
            $agenda = Agenda::query()->firstOrCreate(
                [
                    'related_type' => $relatedType,
                    'related_id' => $relatedId,
                ],
                [
                    'title' => $this->titleFor($record, $label),
                    'category' => $record instanceof AssetTax ? 'pajak' : 'kegiatan',
                    'start_date' => $this->dateFor($record),
                    'status' => Agenda::STATUS_PLANNED,
                    'priority' => 'normal',
                    'reminder_days' => 1,
                    'created_by' => auth()->id(),
                    'updated_by' => auth()->id(),
                ],
            );
        } catch (QueryException) {
            // Another process created the linked agenda first.
            return;
        }

        if (! $agenda->wasRecentlyCreated) {
            return;
        }

        $assigneeId = $this->assigneeFor($record);

        if ($assigneeId !== null) {
            $agenda->assignees()->sync([$assigneeId]);
        }
    }

    private function titleFor(Model $record, string $label): string
    {
        if ($record instanceof ObWorkReport && $record->report_type === 'complaint') {
            $label = 'Pengaduan Fasilitas';
        }

        $detail = match (true) {
            $record instanceof AssetRequests => $record->document_number,
            $record instanceof AssetPurchase => $this->joinDetails(
                $record->assets_number,
                $record->asset_name,
            ),
            $record instanceof AssetMutation => $this->joinDetails(
                $record->assets_number,
                $record->name,
            ),
            $record instanceof AssetMonitoring => $this->joinDetails(
                $record->assets_number,
                $record->name,
            ),
            $record instanceof AssetMaintenance => $record->service_type,
            $record instanceof AssetDisposal => $record->disposals_number,
            $record instanceof AssetTax => $this->joinDetails(
                $record->asset?->name ?? 'Aset',
                trim(($record->taxType?->name ?? 'Pajak').' '.($record->tax_year ?? '')),
            ),
            $record instanceof FuelBalance => $this->joinDetails(
                $record->fuelType?->name ?? 'BBM',
                $record->date?->translatedFormat('d M Y'),
            ),
            $record instanceof FuelTransaction => $this->joinDetails(
                $record->transaction_number,
                $record->license_plate,
            ),
            $record instanceof ObWorkReport => $record->task,
            $record instanceof PettyCashDeposit => $record->deposit_number,
            $record instanceof PettyCashExpense => $this->joinDetails(
                $record->expense_number,
                $record->recipient,
            ),
            $record instanceof AtkStockMovement => $this->joinDetails(
                $record->item?->name ?? 'ATK',
                $record->type === 'in' ? 'Stok Masuk' : 'Stok Keluar',
            ),
            default => null,
        };

        return mb_substr(trim($label.($detail !== null && $detail !== '' ? ': '.$detail : '')), 0, 250);
    }

    private function dateFor(Model $record): string
    {
        $date = match (true) {
            $record instanceof AssetRequests => $record->date,
            $record instanceof AssetPurchase => $record->purchase_date,
            $record instanceof AssetMutation => $record->mutation_date,
            $record instanceof AssetMonitoring => $record->monitoring_date,
            $record instanceof AssetMaintenance => $record->maintenance_date,
            $record instanceof AssetDisposal => $record->disposal_date,
            $record instanceof AssetTax => $record->due_date,
            $record instanceof FuelBalance => $record->date,
            $record instanceof FuelTransaction => $record->usage_date,
            $record instanceof ObWorkReport => $record->report_date,
            $record instanceof PettyCashDeposit => $record->date,
            $record instanceof PettyCashExpense => $record->date,
            $record instanceof AtkStockMovement => $record->movement_date,
            default => null,
        };

        if ($date instanceof CarbonInterface) {
            return $date->toDateString();
        }

        if ($date !== null && $date !== '') {
            return Carbon::parse($date)->toDateString();
        }

        return ($record->created_at ?? Wib::now())->toDateString();
    }

    private function assigneeFor(Model $record): ?string
    {
        $candidates = [];

        if ($record instanceof AssetRequests && $record->requested_by !== null) {
            $candidates[] = Employee::query()->whereKey($record->requested_by)->value('users_id');
        }

        foreach (['assigned_to', 'users_id', 'user_id', 'created_by'] as $column) {
            $value = $record->getAttribute($column);

            if ($value !== null) {
                $candidates[] = $value;
            }
        }

        $candidates[] = auth()->id();

        foreach ($candidates as $candidate) {
            if ($candidate === null) {
                continue;
            }

            $assignableId = User::query()->agendaAssignable()->whereKey($candidate)->value('id');

            if ($assignableId !== null) {
                return (string) $assignableId;
            }
        }

        return null;
    }

    private function joinDetails(?string $main, ?string $suffix): ?string
    {
        $main = trim((string) $main);
        $suffix = trim((string) $suffix);

        if ($main === '') {
            return $suffix !== '' ? $suffix : null;
        }

        return $suffix !== '' ? $main.' – '.$suffix : $main;
    }
}

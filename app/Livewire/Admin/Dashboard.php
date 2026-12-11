<?php

namespace App\Livewire\Admin;

use App\Models\ExceptionRecord as AppException;
use App\Models\InternalFormEvent;
use App\Support\Wib;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;

#[Layout('layouts.app')]
#[Title('Administrasi')]
class Dashboard extends Component
{
    #[Url]
    public string $internalRange = '24h';

    public function mount(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['super_admin', 'admin']), 403);

        if (! in_array($this->internalRange, ['1h', '6h', '12h', '24h'], true)) {
            $this->internalRange = '24h';
        }
    }

    public function setInternalRange(string $range): void
    {
        $this->internalRange = in_array($range, ['1h', '6h', '12h', '24h'], true)
            ? $range
            : '24h';
    }

    public function render()
    {
        $user = auth()->user();
        $permissions = $user?->getAllPermissions()->pluck('name')->sort()->values()->all() ?? [];

        $canUsers = in_array('view_any_user', $permissions, true);
        $canRoles = in_array('view_any_shield::role', $permissions, true);
        $canEmployees = in_array('view_any_employee', $permissions, true);
        $canOrganization = (bool) array_intersect([
            'view_any_master::departments',
            'view_any_master::sub::departments',
            'view_any_master::employee::position',
            'view_any_master::cabang::unit',
        ], $permissions);
        $canActivities = in_array('view_any_activity', $permissions, true);
        $canExceptions = in_array('view_any_exception', $permissions, true);

        $cacheKey = 'dashboard:admin:'.sha1(implode('|', $permissions));

        $data = Cache::remember($cacheKey, now()->addSeconds(30), function () use ($canRoles, $canActivities, $canExceptions): array {
            $counts = DB::selectOne(
                'select
                    (select count(*) from users) as users,
                    (select count(*) from roles) as roles,
                    (select count(*) from employees) as employees,
                    (select count(*) from master_departments) as departments,
                    (select count(*) from master_sub_departments) as sub_departments,
                    (select count(*) from master_employee_position) as positions,
                    (select count(*) from master_cabang_unit) as cabang_units,
                    (select count(*) from activity_log where created_at >= ?) as activities,
                    (select count(*) from exception_records) as exceptions',
                [now()->subDay()->toDateTimeString()],
            );

            $roleCounts = $canRoles
                ? Role::query()->withCount('users')->orderByDesc('users_count')->get(['id', 'name'])
                : collect();

            $recentActivities = $canActivities
                ? Activity::query()
                    ->select(['id', 'log_name', 'event', 'subject_type', 'subject_id', 'causer_type', 'causer_id', 'description', 'created_at'])
                    ->with('causer')
                    ->latest('created_at')
                    ->limit(8)
                    ->get()
                : collect();

            $recentExceptions = $canExceptions
                ? AppException::query()
                    ->select(['id', 'type', 'method', 'path', 'code', 'created_at'])
                    ->latest('created_at')
                    ->limit(5)
                    ->get()
                : collect();

            return [
                'stats' => [
                    'users' => (int) ($counts->users ?? 0),
                    'roles' => (int) ($counts->roles ?? 0),
                    'employees' => (int) ($counts->employees ?? 0),
                    'departments' => (int) ($counts->departments ?? 0),
                    'sub_departments' => (int) ($counts->sub_departments ?? 0),
                    'positions' => (int) ($counts->positions ?? 0),
                    'cabang_units' => (int) ($counts->cabang_units ?? 0),
                    'activities' => (int) ($counts->activities ?? 0),
                    'exceptions' => (int) ($counts->exceptions ?? 0),
                ],
                'roleCounts' => $roleCounts,
                'recentActivities' => $recentActivities,
                'recentExceptions' => $recentExceptions,
            ];
        });

        return view('livewire.admin.dashboard', $data + [
            'canUsers' => $canUsers,
            'canRoles' => $canRoles,
            'canEmployees' => $canEmployees,
            'canOrganization' => $canOrganization,
            'canActivities' => $canActivities,
            'canExceptions' => $canExceptions,
            'internalMonitor' => [
                InternalFormEvent::FORM_COMPLAINT => $this->formMonitor(InternalFormEvent::FORM_COMPLAINT),
                InternalFormEvent::FORM_ATK => $this->formMonitor(InternalFormEvent::FORM_ATK),
            ],
            'recentInternalEvents' => InternalFormEvent::query()
                ->latest('id')
                ->limit(8)
                ->get(),
            'internalChart' => $this->internalChart(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function internalChart(): array
    {
        [$hours, $bucketMinutes] = match ($this->internalRange) {
            '1h' => [1, 5],
            '6h' => [6, 30],
            '12h' => [12, 60],
            default => [24, 120],
        };

        $now = Wib::now();
        $start = $now->copy()->subHours($hours)->startOfMinute();
        $startUtc = $start->copy()->utc();
        $bucketCount = (int) ceil(($hours * 60) / $bucketMinutes);

        $access = array_fill(0, $bucketCount, 0);
        $submissions = array_fill(0, $bucketCount, 0);

        InternalFormEvent::query()
            ->whereIn('event', [InternalFormEvent::EVENT_ACCESS, InternalFormEvent::EVENT_SUBMISSION])
            ->where('created_at', '>=', $startUtc)
            ->get(['event', 'created_at'])
            ->each(function (InternalFormEvent $event) use (&$access, &$submissions, $startUtc, $bucketMinutes, $bucketCount): void {
                $minutes = (int) floor(($event->created_at->getTimestamp() - $startUtc->getTimestamp()) / 60);
                $index = intdiv(max(0, $minutes), $bucketMinutes);

                if ($index < 0 || $index >= $bucketCount) {
                    return;
                }

                $event->event === InternalFormEvent::EVENT_ACCESS
                    ? $access[$index]++
                    : $submissions[$index]++;
            });

        $max = max(1, max($access), max($submissions));
        $width = 600;
        $height = 150;
        $padX = 8;
        $padTop = 10;
        $padBottom = 22;
        $plotHeight = $height - $padTop - $padBottom;
        $step = $bucketCount > 1 ? ($width - (2 * $padX)) / ($bucketCount - 1) : 0;

        $x = fn (int $index): float => $padX + ($index * $step);
        $y = fn (int $value): float => $padTop + (1 - ($value / $max)) * $plotHeight;

        $points = function (array $values) use ($x, $y): string {
            return collect($values)
                ->map(fn (int $value, int $index): string => round($x($index), 1).','.round($y($value), 1))
                ->implode(' ');
        };

        $baseY = $padTop + $plotHeight;
        $area = function (array $values) use ($x, $y, $baseY, $bucketCount): string {
            $line = collect($values)
                ->map(fn (int $value, int $index): string => ($index === 0 ? 'M' : 'L').round($x($index), 1).' '.round($y($value), 1))
                ->implode(' ');

            return $line.' L'.round($x($bucketCount - 1), 1).' '.$baseY.' L'.round($x(0), 1).' '.$baseY.' Z';
        };

        $labels = [];

        foreach (range(0, $bucketCount - 1) as $index) {
            if ($index % 3 !== 0 && $index !== $bucketCount - 1) {
                continue;
            }

            $labels[] = [
                'x' => round($x($index), 1),
                'text' => $start->copy()->addMinutes($index * $bucketMinutes)->format('H:i'),
            ];
        }

        return [
            'accessPoints' => $points($access),
            'submissionPoints' => $points($submissions),
            'accessArea' => $area($access),
            'submissionArea' => $area($submissions),
            'labels' => $labels,
            'max' => $max,
            'baseY' => $baseY,
            'accessTotal' => array_sum($access),
            'submissionTotal' => array_sum($submissions),
            'bucketMinutes' => $bucketMinutes,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formMonitor(string $form): array
    {
        $start = Wib::now()->startOfDay()->utc();

        $base = InternalFormEvent::query()
            ->where('form', $form)
            ->where('created_at', '>=', $start);

        return [
            'access' => (clone $base)->where('event', InternalFormEvent::EVENT_ACCESS)->count(),
            'unique_ips' => (clone $base)->where('event', InternalFormEvent::EVENT_ACCESS)->distinct()->count('ip'),
            'submissions' => (clone $base)->where('event', InternalFormEvent::EVENT_SUBMISSION)->count(),
            'blocked' => (clone $base)->where('event', InternalFormEvent::EVENT_BLOCKED)->count(),
            'last_submission' => (clone $base)
                ->where('event', InternalFormEvent::EVENT_SUBMISSION)
                ->latest('id')
                ->first(),
        ];
    }
}

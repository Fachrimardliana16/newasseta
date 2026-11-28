<?php

namespace App\Livewire\Admin;

use App\Models\ExceptionRecord as AppException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Activitylog\Models\Activity;
use Spatie\Permission\Models\Role;

#[Layout('layouts.app')]
#[Title('Administrasi')]
class Dashboard extends Component
{
    public function mount(): void
    {
        abort_unless(auth()->user()?->hasAnyRole(['super_admin', 'admin']), 403);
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
        ]);
    }
}

<?php

namespace App\Providers;

use App\Models\AssetRequestItem;
use App\Models\ExceptionRecord;
use App\Models\User;
use App\Policies\ActivityPolicy;
use App\Policies\AssetRequestItemPolicy;
use App\Policies\ExceptionPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Spatie\Activitylog\Models\Activity;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Activity::class => ActivityPolicy::class,
        ExceptionRecord::class => ExceptionPolicy::class,
        'Spatie\Permission\Models\Role' => 'App\Policies\RolePolicy',
        AssetRequestItem::class => AssetRequestItemPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        // Deletion is a Super Admin-only action across every module. This gate
        // blocks every "delete"/"delete_*"/"force_delete*" ability for other
        // roles, including direct permission checks and model policies.
        Gate::before(static function ($user, string $ability): ?bool {
            if ($user instanceof User
                && ! $user->isSuperAdmin()
                && (str_starts_with($ability, 'delete')
                    || str_starts_with($ability, 'force_delete')
                    || str_starts_with($ability, 'forceDelete'))) {
                return false;
            }

            return null;
        });

        Gate::define('view_petty_cash_expenses', static function ($user): bool {
            return $user->can('view_any_petty_cash::expense')
                || $user->can('verify_petty_cash::expense');
        });

        Gate::define('view_fuel_transactions', static function ($user): bool {
            return $user->can('view_any_fuel::transaction')
                || $user->can('verify_fuel::transaction');
        });
    }
}

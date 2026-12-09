<?php

namespace App\Providers;

use App\Models\AssetRequestItem;
use App\Models\ExceptionRecord;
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

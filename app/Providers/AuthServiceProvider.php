<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate;

use App\Models\AssetRequestItem;
use App\Models\ExceptionRecord;
use App\Policies\ActivityPolicy;
use App\Policies\AssetRequestItemPolicy;
use App\Policies\ExceptionPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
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
        //
    }
}

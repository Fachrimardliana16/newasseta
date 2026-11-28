<?php

namespace App\Providers;

use App\Models\Asset;
use App\Models\AssetDisposal;
use App\Models\AssetMaintenance;
use App\Models\AssetMonitoring;
use App\Models\AssetMutation;
use App\Models\AssetPurchase;
use App\Models\AssetRequestItem;
use App\Models\AssetRequests;
use App\Models\AssetTax;
use App\Models\Employee;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsStatus;
use App\Models\MasterAssetsSubLocation;
use App\Models\MasterCabangUnit;
use App\Models\MasterDepartments;
use App\Models\MasterTaxType;
use App\Observers\AssetRequestItemObserver;
use App\Observers\UserTrackingObserver;
use App\Support\MasterOptions;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register Observers
        AssetRequestItem::observe(AssetRequestItemObserver::class);

        // Register UserTrackingObserver untuk semua models yang membutuhkan user tracking
        Asset::observe(UserTrackingObserver::class);
        Employee::observe(UserTrackingObserver::class);
        AssetTax::observe(UserTrackingObserver::class);
        AssetMaintenance::observe(UserTrackingObserver::class);
        AssetMutation::observe(UserTrackingObserver::class);
        AssetMonitoring::observe(UserTrackingObserver::class);
        AssetDisposal::observe(UserTrackingObserver::class);
        AssetPurchase::observe(UserTrackingObserver::class);
        AssetRequests::observe(UserTrackingObserver::class);
        AssetRequestItem::observe(UserTrackingObserver::class);

        foreach ([
            MasterAssetsCategory::class,
            MasterAssetsCondition::class,
            MasterAssetsStatus::class,
            MasterAssetsLocation::class,
            MasterAssetsSubLocation::class,
            MasterTaxType::class,
            MasterDepartments::class,
            MasterCabangUnit::class,
            Employee::class,
        ] as $model) {
            $model::saved(fn () => MasterOptions::forget());
            $model::deleted(fn () => MasterOptions::forget());
        }
    }
}

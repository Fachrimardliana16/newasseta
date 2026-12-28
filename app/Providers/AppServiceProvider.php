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
use App\Observers\DeletionAuditObserver;
use App\Observers\UserTrackingObserver;
use App\Support\MasterOptions;
use App\Support\PasswordConfirmation;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Illuminate\Support\Facades\Vite;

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
        Livewire::listen('call', function ($component, $method): void {
            $requiresConfirmation = in_array($method, PasswordConfirmation::PROTECTED_LIVEWIRE_METHODS, true)
                || PasswordConfirmation::requiresEditConfirmation($component, $method);

            if (! $requiresConfirmation) {
                return;
            }

            if (! PasswordConfirmation::isFresh()) {
                abort(403, 'Konfirmasi password diperlukan untuk melanjutkan.');
            }
        });

        $this->hardenNumericValidation();

        // Laravel emits a `<link rel="preload" as="style">` immediately before
        // the stylesheet for every CSS entry. The browser then reports
        // "preloaded but not used" because the stylesheet it fetches is the
        // same request. The preload buys nothing for a single render-blocking
        // stylesheet, so drop it and keep only the <link rel="stylesheet">.
        Vite::usePreloadTagAttributes(function (string $src, string $url, ?array $chunk, ?array $manifest) {
            return str_contains($url, '.css') ? false : [];
        });

        // Fail closed in production: without an app key the encrypted settings
        // and session data are recoverable/forgeable, and debug mode leaks
        // stack traces and environment variables to end users.
        if ($this->app->environment('production')) {
            if (blank(config('app.key'))) {
                throw new \RuntimeException('APP_KEY belum diatur. Jalankan "php artisan key:generate" sebelum deploy.');
            }

            if (config('app.debug')) {
                throw new \RuntimeException('APP_DEBUG harus false di lingkungan produksi.');
            }

            URL::forceScheme('https');
        }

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

        // Audit every deletion in the activity log, including soft deletes.
        foreach ([
            \App\Models\Asset::class,
            \App\Models\AssetCategoryField::class,
            \App\Models\AssetDisposal::class,
            \App\Models\AssetMaintenance::class,
            \App\Models\AssetMonitoring::class,
            \App\Models\AssetMutation::class,
            \App\Models\AssetPurchase::class,
            \App\Models\AssetRequestItem::class,
            \App\Models\AssetRequests::class,
            \App\Models\AssetTax::class,
            \App\Models\AtkItem::class,
            \App\Models\AtkStockMovement::class,
            \App\Models\Employee::class,
            \App\Models\Fuel::class,
            \App\Models\FuelType::class,
            \App\Models\FuelVehicleType::class,
            \App\Models\MasterAssetsCategory::class,
            \App\Models\MasterAssetsComplaintStatus::class,
            \App\Models\MasterAssetsCondition::class,
            \App\Models\MasterAssetsLocation::class,
            \App\Models\MasterAssetsStatus::class,
            \App\Models\MasterAssetsSubLocation::class,
            \App\Models\MasterAssetsTransactionStatus::class,
            \App\Models\MasterCabangUnit::class,
            \App\Models\MasterDepartments::class,
            \App\Models\MasterEmployeePosition::class,
            \App\Models\MasterSubDepartments::class,
            \App\Models\MasterTaxType::class,
            \App\Models\PettyCashCategory::class,
            \App\Models\User::class,
        ] as $auditedModel) {
            $auditedModel::observe(DeletionAuditObserver::class);
        }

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

    /**
     * Cap numeric and email input before the framework validators run.
     *
     * This remains useful defense in depth: oversized numeric strings and
     * control characters in email values are rejected cheaply before the
     * more expensive validation and mail paths.
     */
    private function hardenNumericValidation(): void
    {
        Validator::extend('safe_numeric', function (string $attribute, mixed $value): bool {
            if (! is_scalar($value)) {
                return false;
            }

            $string = (string) $value;

            // 40 characters is far beyond any amount this app stores and short
            // enough that exponent/regex handling stays cheap.
            return mb_strlen($string) <= 40 && is_numeric($string);
        });

        Validator::replacer('safe_numeric', fn (string $message, string $attribute): string => 'Nilai '.$attribute.' tidak valid.');

        // Laravel 10's email rule accepts values containing CR/LF, which can be
        // used for header injection when the value reaches a mail header. Reject
        // control characters outright and cap the length before the RFC parser.
        Validator::extend('safe_email', function (string $attribute, mixed $value): bool {
            if (! is_string($value) || mb_strlen($value) > 255) {
                return false;
            }

            if (preg_match('/[\x00-\x1F\x7F]/', $value) === 1) {
                return false;
            }

            return filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
        });

        Validator::replacer('safe_email', fn (string $message, string $attribute): string => 'Format '.$attribute.' tidak valid.');
    }
}

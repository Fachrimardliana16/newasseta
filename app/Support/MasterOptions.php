<?php

namespace App\Support;

use App\Models\Employee;
use App\Models\MasterAssetsCategory;
use App\Models\MasterAssetsCondition;
use App\Models\MasterAssetsLocation;
use App\Models\MasterAssetsStatus;
use App\Models\MasterAssetsSubLocation;
use App\Models\MasterCabangUnit;
use App\Models\MasterDepartments;
use App\Models\MasterTaxType;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

final class MasterOptions
{
    private const TTL_SECONDS = 600;

    public static function categories(): Collection
    {
        return Cache::remember('master_options.categories', self::TTL_SECONDS,
            fn () => MasterAssetsCategory::query()->orderBy('kode')->orderBy('name')->get());
    }

    /**
     * @return array<string, string>
     */
    public static function categoryOptions(): array
    {
        return self::categories()
            ->mapWithKeys(fn (MasterAssetsCategory $category): array => [(string) $category->getKey() => $category->display_name])
            ->all();
    }

    public static function conditions(): Collection
    {
        return Cache::remember('master_options.conditions', self::TTL_SECONDS,
            fn () => MasterAssetsCondition::query()->orderBy('name')->get());
    }

    public static function statuses(): Collection
    {
        return Cache::remember('master_options.statuses', self::TTL_SECONDS,
            fn () => MasterAssetsStatus::query()->orderBy('name')->get());
    }

    public static function locations(): Collection
    {
        return Cache::remember('master_options.locations', self::TTL_SECONDS,
            fn () => MasterAssetsLocation::query()->orderBy('name')->get());
    }

    public static function subLocations(): Collection
    {
        return Cache::remember('master_options.sub_locations', self::TTL_SECONDS,
            fn () => MasterAssetsSubLocation::query()->orderBy('name')->get());
    }

    public static function taxTypes(): Collection
    {
        return Cache::remember('master_options.tax_types', self::TTL_SECONDS,
            fn () => MasterTaxType::query()->where('is_active', true)->orderBy('name')->get());
    }

    public static function departments(): Collection
    {
        return Cache::remember('master_options.departments', self::TTL_SECONDS,
            fn () => MasterDepartments::query()->orderBy('name')->get());
    }

    public static function cabangUnits(): Collection
    {
        return Cache::remember('master_options.cabang_units', self::TTL_SECONDS,
            fn () => MasterCabangUnit::query()->orderBy('nama')->get());
    }

    public static function employees(): Collection
    {
        return Cache::remember('master_options.employees', self::TTL_SECONDS,
            fn () => Employee::query()->with('position')->orderBy('name')->get());
    }

    public static function forget(): void
    {
        foreach ([
            'categories', 'conditions', 'statuses', 'locations', 'sub_locations',
            'tax_types', 'departments', 'cabang_units', 'employees',
        ] as $key) {
            Cache::forget('master_options.'.$key);
        }
    }
}

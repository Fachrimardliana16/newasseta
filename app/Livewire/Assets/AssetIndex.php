<?php

namespace App\Livewire\Assets;

use App\Livewire\Concerns\HandlesPageSelection;
use App\Livewire\Concerns\DispatchesAppNotifications;
use App\Models\Asset;
use App\Models\MasterAssetsCondition;
use App\Support\MasterOptions;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Data Aset')]
class AssetIndex extends Component
{
    use DispatchesAppNotifications;
    use HandlesPageSelection;
    use WithPagination;

    #[Url]
    public string $q = '';

    #[Url]
    public string $category = '';

    #[Url]
    public string $condition = '';

    #[Url]
    public string $status = '';

    #[Url]
    public string $holding = '';

    #[Url]
    public string $location = '';

    #[Url]
    public string $subLocation = '';

    #[Url]
    public string $sort = 'name';

    #[Url]
    public string $direction = 'asc';

    #[Url]
    public string $perPage = '10';

    private const PER_PAGE_OPTIONS = ['10', '25', '50', '100', 'all'];

    #[Locked]
    public ?string $deletingId = null;

    #[Locked]
    public ?string $deletingNumber = null;

    public string $deletePassword = '';

    /** @var array<int, string> */
    public array $selected = [];

    public bool $selectPage = false;

    /** @var array<int, string> */
    public array $pageIds = [];

    public bool $bulkOpen = false;

    public string $bulkPassword = '';

    public function mount(): void
    {
        // Livewire update requests skip route middleware, so enforce here too.
        abort_unless(auth()->user()?->can('view_any_asset'), 403);
    }

    public function updated(string $property): void
    {
        if ($property === 'perPage' && ! in_array((string) $this->perPage, self::PER_PAGE_OPTIONS, true)) {
            $this->perPage = '10';
        }

        if ($property === 'location') {
            $this->subLocation = '';
        }

        if (in_array($property, ['q', 'category', 'condition', 'status', 'holding', 'location', 'subLocation', 'perPage'], true)) {
            $this->clearSelection();
            $this->resetPage();
        }
    }

    public function toggleSelectPage(): void
    {
        $this->selectPage = ! $this->selectPage;
        $this->selected = $this->selectPage ? $this->pageIds : [];
    }

    public function clearSelection(): void
    {
        $this->selected = [];
        $this->selectPage = false;
    }

    public function requestBulkDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_asset'), 403);
        abort_if($this->selected === [], 403);

        $this->bulkPassword = '';
        $this->bulkOpen = true;
        $this->resetValidation('bulkPassword');
    }

    public function cancelBulkDelete(): void
    {
        $this->bulkOpen = false;
        $this->bulkPassword = '';
        $this->resetValidation('bulkPassword');
    }

    public function confirmBulkDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_asset'), 403);

        $this->validate(
            ['bulkPassword' => ['required', 'current_password']],
            [
                'bulkPassword.required' => 'Password wajib diisi untuk menghapus aset.',
                'bulkPassword.current_password' => 'Password yang Anda masukkan salah.',
            ],
        );

        $deleted = 0;

        foreach (Asset::query()->whereIn('id', $this->selected)->get() as $asset) {
            $asset->forceFill(['deleted_by' => auth()->id()])->save();
            $asset->delete();
            $deleted++;
        }

        $this->cancelBulkDelete();
        $this->clearSelection();
        $this->resetPage();

        $this->notify($deleted.' aset berhasil dihapus.');
    }

    public function sortBy(string $column): void
    {
        if (! in_array($column, ['assets_number', 'name', 'purchase_date', 'price', 'condition', 'transaction_date'], true)) {
            return;
        }

        if ($this->sort === $column) {
            $this->direction = $this->direction === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sort = $column;
            $this->direction = 'asc';
        }

        $this->clearSelection();
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['q', 'category', 'condition', 'status', 'holding', 'location', 'subLocation']);
        $this->clearSelection();
        $this->resetPage();
    }

    public function requestDelete(string $id): void
    {
        abort_unless(auth()->user()?->can('delete_asset'), 403);

        $asset = Asset::query()->findOrFail($id);

        $this->deletingId = (string) $asset->getKey();
        $this->deletingNumber = $asset->assets_number;
        $this->deletePassword = '';
        $this->resetValidation('deletePassword');
    }

    public function cancelDelete(): void
    {
        $this->reset('deletingId', 'deletingNumber', 'deletePassword');
        $this->resetValidation('deletePassword');
    }

    public function confirmDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_asset'), 403);

        $this->validate(
            ['deletePassword' => ['required', 'current_password']],
            [
                'deletePassword.required' => 'Password wajib diisi untuk menghapus aset.',
                'deletePassword.current_password' => 'Password yang Anda masukkan salah.',
            ],
        );

        if ($this->deletingId === null) {
            return;
        }

        $asset = Asset::query()->findOrFail($this->deletingId);
        $asset->forceFill(['deleted_by' => auth()->id()])->save();
        $asset->delete();

        $number = $asset->assets_number;

        $this->cancelDelete();
        $this->resetPage();

        $this->notify('Aset '.$number.' berhasil dihapus.');
    }

    public function render()
    {
        $sort = in_array($this->sort, ['assets_number', 'name', 'purchase_date', 'price', 'condition', 'transaction_date'], true) ? $this->sort : 'name';
        $direction = $this->direction === 'desc' ? 'desc' : 'asc';
        $perPageOption = in_array((string) $this->perPage, self::PER_PAGE_OPTIONS, true) ? (string) $this->perPage : '10';

        $baseQuery = $this->filteredQuery();

        $stats = (clone $baseQuery)
            ->leftJoin('master_assets_status as stats_status', 'stats_status.id', '=', 'assets.status_id')
            ->leftJoin('master_assets_condition as stats_condition', 'stats_condition.id', '=', 'assets.condition_id')
            ->selectRaw(
                'count(*) as total_assets,
                sum(case when stats_status.is_active = 1 then 1 else 0 end) as active_assets,
                sum(case when stats_condition.requires_attention = 1 then 1 else 0 end) as needs_attention,
                coalesce(sum(assets.price), 0) as total_value',
            )
            ->first();

        $assetsQuery = (clone $baseQuery)
            ->with([
                'categoryAsset',
                'conditionAsset',
                'assetsStatus',
                'latestMutation.AssetsMutationemployee',
                'latestMutation.AssetsMutationlocation',
                'latestMutation.transactionStatus',
            ]);

        if ($sort === 'condition') {
            $assetsQuery->orderBy(
                MasterAssetsCondition::query()
                    ->select('name')
                    ->whereColumn('master_assets_condition.id', 'assets.condition_id'),
                $direction,
            );
        } else {
            $assetsQuery->orderBy(
                $sort === 'transaction_date' ? 'accounting_transaction_date' : $sort,
                $direction,
            );
        }

        $perPage = $perPageOption === 'all' ? max((int) ($stats->total_assets ?? 0), 1) : (int) $perPageOption;
        $assets = $assetsQuery->paginate($perPage);

        $this->pageIds = $assets->getCollection()->map(fn ($asset): string => (string) $asset->getKey())->all();

        return view('livewire.assets.asset-index', [
            'assets' => $assets,
            'categories' => MasterOptions::categories(),
            'conditions' => MasterOptions::conditions(),
            'statuses' => MasterOptions::statuses(),
            'locations' => MasterOptions::locations(),
            'subLocations' => MasterOptions::subLocations(),
            'stats' => $stats,
        ]);
    }

    private function filteredQuery(): Builder
    {
        return Asset::query()
            ->search($this->q)
            ->when($this->category !== '', fn (Builder $query) => $query->where('category_id', $this->category))
            ->when($this->condition !== '', fn (Builder $query) => $query->where('condition_id', $this->condition))
            ->when($this->status !== '', fn (Builder $query) => $query->where('status_id', $this->status))
            ->when($this->holding === 'with_employee', fn (Builder $query) => $query
                ->whereHas('latestMutation', fn (Builder $query) => $query
                    ->whereHas('transactionStatus', fn (Builder $query) => $query->where('name', 'Transaksi Keluar'))))
            ->when($this->holding === 'in_warehouse', fn (Builder $query) => $query
                ->where(function (Builder $query) {
                    $query->whereDoesntHave('latestMutation')
                        ->orWhereHas('latestMutation', fn (Builder $query) => $query
                            ->whereHas('transactionStatus', fn (Builder $query) => $query->where('name', 'Transaksi Masuk')));
                }))
            ->when($this->holding === 'never_mutated', fn (Builder $query) => $query->whereDoesntHave('latestMutation'))
            ->when($this->location !== '', fn (Builder $query) => $query->whereHas(
                'latestMutation',
                fn (Builder $query) => $query->where('location_id', $this->location),
            ))
            ->when($this->subLocation !== '', fn (Builder $query) => $query->whereHas(
                'latestMutation',
                fn (Builder $query) => $query->where('sub_location_id', $this->subLocation),
            ));
    }
}

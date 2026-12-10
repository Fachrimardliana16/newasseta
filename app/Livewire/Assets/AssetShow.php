<?php

namespace App\Livewire\Assets;

use App\Models\Asset;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Detail Aset')]
class AssetShow extends Component
{
    use WithPagination;

    private const TABS = ['mutasi', 'monitoring', 'pemeliharaan', 'penghapusan', 'pajak'];

    #[Locked]
    public Asset $asset;

    #[Url]
    public string $tab = 'mutasi';

    /** @var array<string, int> */
    public array $tabCounts = [];

    #[Locked]
    public ?string $deletingId = null;

    #[Locked]
    public ?string $deletingNumber = null;

    public string $deletePassword = '';

    public function mount(Asset $asset): void
    {
        abort_unless(auth()->user()?->can('view_asset'), 403);

        $this->asset = $asset->load([
            'categoryAsset.fields',
            'conditionAsset',
            'assetsStatus',
            'AssetTransactionStatus',
            'creator',
            'updater',
        ]);

        if (! in_array($this->tab, self::TABS, true)) {
            $this->tab = 'mutasi';
        }

        $this->asset->loadCount([
            'AssetsMutation',
            'assetMonitoring',
            'AssetMaintenance',
            'assetDisposals',
            'taxes',
        ]);

        $this->tabCounts = [
            'mutasi' => (int) $this->asset->getAttribute('assets_mutation_count'),
            'monitoring' => (int) $this->asset->getAttribute('asset_monitoring_count'),
            'pemeliharaan' => (int) $this->asset->getAttribute('asset_maintenance_count'),
            'penghapusan' => (int) $this->asset->getAttribute('asset_disposals_count'),
            'pajak' => (int) $this->asset->getAttribute('taxes_count'),
        ];
    }

    public function updatedTab(string $tab): void
    {
        if (! in_array($tab, self::TABS, true)) {
            $this->tab = 'mutasi';
        }

        $this->resetPage();
    }

    public function setTab(string $tab): void
    {
        if (in_array($tab, self::TABS, true)) {
            $this->tab = $tab;
        }
    }

    public function requestDelete(): void
    {
        abort_unless(auth()->user()?->can('delete_asset'), 403);

        $this->deletingId = (string) $this->asset->getKey();
        $this->deletingNumber = $this->asset->assets_number;
        $this->deletePassword = '';
        $this->resetValidation('deletePassword');
    }

    public function cancelDelete(): void
    {
        $this->reset('deletingId', 'deletingNumber', 'deletePassword');
        $this->resetValidation('deletePassword');
    }

    public function confirmDelete()
    {
        abort_unless(auth()->user()?->can('delete_asset'), 403);

        $this->validate(
            ['deletePassword' => ['required', 'current_password']],
            [
                'deletePassword.required' => 'Password wajib diisi untuk menghapus aset.',
                'deletePassword.current_password' => 'Password yang Anda masukkan salah.',
            ],
        );

        $asset = Asset::query()->findOrFail($this->asset->getKey());
        $asset->forceFill(['deleted_by' => auth()->id()])->save();
        $asset->delete();

        session()->flash('status', 'Aset '.$asset->assets_number.' berhasil dihapus.');

        return $this->redirectRoute('app.assets.index', navigate: true);
    }

    public function render()
    {
        $items = match ($this->tab) {
            'monitoring' => $this->asset->assetMonitoring()
                ->with(['MonitoringoldCondition', 'MonitoringNewCondition', 'user'])
                ->latest('monitoring_date')
                ->paginate(10),
            'pemeliharaan' => $this->asset->AssetMaintenance()
                ->latest('maintenance_date')
                ->paginate(10),
            'penghapusan' => $this->asset->assetDisposals()
                ->with(['petugas', 'kepalaSubBagian', 'direktur'])
                ->latest('disposal_date')
                ->paginate(10),
            'pajak' => $this->asset->taxes()
                ->with('taxType')
                ->latest('due_date')
                ->paginate(10),
            default => $this->asset->AssetsMutation()
                ->with([
                    'AssetsMutationemployee',
                    'AssetsMutationlocation',
                    'AssetsMutationsubLocation',
                    'transactionStatus',
                    'MutationCondition',
                ])
                ->latest('mutation_date')
                ->paginate(10),
        };

        $latestMutation = $this->asset->latestMutation()
            ->with([
                'AssetsMutationemployee',
                'AssetsMutationlocation',
                'AssetsMutationsubLocation',
                'transactionStatus',
            ])
            ->first();

        return view('livewire.assets.asset-show', [
            'items' => $items,
            'latestMutation' => $latestMutation,
        ]);
    }
}

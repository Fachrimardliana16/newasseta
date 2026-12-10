<?php

namespace App\Livewire\Records;

use App\Models\Asset;
use App\Models\AssetMaintenance;
use App\Models\AssetMonitoring;
use App\Models\AssetMutation;
use App\Support\MasterOptions;
use App\Support\Wib;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Scan Monitoring')]
class MonitoringScanner extends Component
{
    public string $barcodeInput = '';

    #[Locked]
    public ?Asset $scannedAsset = null;

    public bool $showAssetInfo = false;

    /** @var array<int, string> */
    public array $warnings = [];

    /** @var array<string, mixed> */
    public array $form = [];

    public string $scanMessage = '';

    public string $scanMessageType = 'success';

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('create_asset::monitoring'), 403);

        $this->form = [
            'monitoring_date' => Wib::now()->toDateString(),
            'new_condition_id' => '',
            'desc' => '',
        ];

        $asset = (string) request()->query('asset', '');

        if ($asset !== '') {
            $this->barcodeInput = $asset;
            $this->searchAsset();
        }
    }

    public function searchAsset(): void
    {
        abort_unless(auth()->user()?->can('create_asset::monitoring'), 403);

        $value = trim($this->barcodeInput);

        if ($value === '') {
            $this->setMessage('Masukkan atau scan nomor aset terlebih dahulu.', 'error');

            return;
        }

        $asset = $this->resolveAsset($value);

        if (! $asset) {
            $this->scannedAsset = null;
            $this->showAssetInfo = false;
            $this->warnings = [];
            $this->setMessage('Aset tidak ditemukan. Periksa kembali nomor aset atau QR Code.', 'error');

            return;
        }

        $this->showAsset($asset);
    }

    public function scanAssetId(string $id): void
    {
        abort_unless(auth()->user()?->can('create_asset::monitoring'), 403);

        $asset = Asset::query()->find($id);

        if (! $asset) {
            $this->setMessage('Aset tidak ditemukan dari QR Code.', 'error');

            return;
        }

        $this->barcodeInput = $asset->assets_number;
        $this->showAsset($asset);
    }

    public function saveMonitoring(): void
    {
        abort_unless(auth()->user()?->can('create_asset::monitoring'), 403);

        if (! $this->scannedAsset) {
            $this->setMessage('Scan aset terlebih dahulu sebelum menyimpan monitoring.', 'error');

            return;
        }

        $validated = $this->validate([
            'form.monitoring_date' => ['required', 'date', 'before_or_equal:'.Wib::now()->toDateString()],
            'form.new_condition_id' => ['required', 'uuid', 'exists:master_assets_condition,id'],
            'form.desc' => ['nullable', 'string', 'max:1000'],
        ]);

        AssetMonitoring::query()->create([
            'monitoring_date' => $validated['form']['monitoring_date'],
            'assets_id' => $this->scannedAsset->id,
            'assets_number' => $this->scannedAsset->assets_number,
            'name' => $this->scannedAsset->name,
            'old_condition_id' => $this->scannedAsset->condition_id,
            'new_condition_id' => $validated['form']['new_condition_id'],
            'desc' => $validated['form']['desc'] ?: null,
            'user_id' => auth()->id(),
            'users_id' => auth()->id(),
            'created_by' => auth()->id(),
        ]);

        $this->scannedAsset->update(['condition_id' => $validated['form']['new_condition_id']]);
        $this->scannedAsset->refresh()->load(['categoryAsset', 'conditionAsset', 'assetsStatus']);

        $this->warnings = $this->buildWarnings($this->scannedAsset);
        $this->form['new_condition_id'] = $this->scannedAsset->condition_id;
        $this->form['desc'] = '';

        $this->setMessage('Monitoring berhasil disimpan. Kondisi aset sudah diperbarui.', 'success');
    }

    public function resetScan(): void
    {
        $this->barcodeInput = '';
        $this->scannedAsset = null;
        $this->showAssetInfo = false;
        $this->warnings = [];
        $this->scanMessage = '';
        $this->form = [
            'monitoring_date' => Wib::now()->toDateString(),
            'new_condition_id' => '',
            'desc' => '',
        ];
    }

    public function render()
    {
        $latestMutation = null;
        $mutations = collect();
        $monitorings = collect();
        $maintenances = collect();

        if ($this->scannedAsset) {
            $this->scannedAsset->loadMissing(['categoryAsset', 'conditionAsset', 'assetsStatus', 'AssetTransactionStatus']);

            $latestMutation = AssetMutation::query()
                ->with(['AssetsMutationemployee', 'AssetsMutationlocation', 'AssetsMutationsubLocation', 'transactionStatus'])
                ->where('assets_id', $this->scannedAsset->id)
                ->orderByDesc('mutation_date')
                ->orderByDesc('created_at')
                ->first();

            $mutations = AssetMutation::query()
                ->with(['AssetsMutationemployee', 'AssetsMutationlocation', 'transactionStatus'])
                ->where('assets_id', $this->scannedAsset->id)
                ->orderByDesc('mutation_date')
                ->limit(5)
                ->get();

            $monitorings = AssetMonitoring::query()
                ->with(['MonitoringoldCondition', 'MonitoringNewCondition'])
                ->where('assets_id', $this->scannedAsset->id)
                ->orderByDesc('monitoring_date')
                ->limit(5)
                ->get();

            $maintenances = AssetMaintenance::query()
                ->where('assets_id', $this->scannedAsset->id)
                ->orderByDesc('maintenance_date')
                ->limit(5)
                ->get();
        }

        return view('livewire.records.monitoring-scanner', [
            'conditions' => MasterOptions::conditions(),
            'latestMutation' => $latestMutation,
            'mutations' => $mutations,
            'monitorings' => $monitorings,
            'maintenances' => $maintenances,
        ]);
    }

    private function resolveAsset(string $value): ?Asset
    {
        if (preg_match('#/asset/scan/([0-9a-f-]{36})#i', $value, $matches)) {
            return Asset::query()->find($matches[1]);
        }

        $query = parse_url($value, PHP_URL_QUERY);

        if (is_string($query)) {
            parse_str($query, $parameters);

            if (! empty($parameters['asset'])) {
                return Asset::query()->where('assets_number', $parameters['asset'])->first();
            }
        }

        return Asset::query()->where('assets_number', $value)->first();
    }

    private function showAsset(Asset $asset): void
    {
        $this->scannedAsset = $asset->load(['categoryAsset', 'conditionAsset', 'assetsStatus', 'AssetTransactionStatus']);
        $this->showAssetInfo = true;
        $this->warnings = $this->buildWarnings($asset);
        $this->form['new_condition_id'] = $asset->condition_id;
        $this->form['desc'] = '';

        $this->recordScanHistory($asset);
        $this->setMessage("Aset '{$asset->name}' ditemukan dan tercatat di riwayat monitoring.", 'success');
    }

    private function recordScanHistory(Asset $asset): void
    {
        $alreadyScannedToday = AssetMonitoring::query()
            ->where('assets_id', $asset->id)
            ->whereDate('monitoring_date', Wib::now()->toDateString())
            ->where('desc', 'Monitoring via scan QR Code / pencarian manual')
            ->exists();

        if ($alreadyScannedToday) {
            return;
        }

        AssetMonitoring::query()->create([
            'monitoring_date' => Wib::now()->toDateString(),
            'assets_id' => $asset->id,
            'assets_number' => $asset->assets_number,
            'name' => $asset->name,
            'old_condition_id' => $asset->condition_id,
            'new_condition_id' => $asset->condition_id,
            'desc' => 'Monitoring via scan QR Code / pencarian manual',
            'user_id' => auth()->id(),
            'users_id' => auth()->id(),
            'created_by' => auth()->id(),
        ]);
    }

    /**
     * @return array<int, string>
     */
    private function buildWarnings(Asset $asset): array
    {
        $warnings = [];

        if ($asset->book_value_expiry && $asset->book_value_expiry->lte(now())) {
            $warnings[] = 'Nilai buku sudah habis sejak '.$asset->book_value_expiry->format('d M Y').'. Pertimbangkan penggantian aset.';
        }

        if (str_contains(strtolower((string) $asset->conditionAsset?->name), 'rusak')) {
            $warnings[] = 'Aset dalam kondisi '.$asset->conditionAsset?->name.'. Perlu perbaikan atau penggantian.';
        }

        if ($asset->purchase_date && $asset->purchase_date->diffInYears(now()) >= 5) {
            $warnings[] = 'Aset sudah berusia '.$asset->purchase_date->diffInYears(now()).' tahun. Periksa kondisi fisik menyeluruh.';
        }

        return $warnings;
    }

    private function setMessage(string $message, string $type): void
    {
        $this->scanMessage = $message;
        $this->scanMessageType = $type;
    }
}

<?php

namespace App\Livewire\Records;

use App\Actions\SaveAssetRequestAction;
use App\Models\AssetRequestItem;
use App\Models\AssetRequests;
use App\Models\Employee;
use App\Models\MasterSubDepartments;
use App\Support\ImageUpload;
use App\Support\MasterOptions;
use App\Support\TextNormalizer;
use App\Support\Wib;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

#[Layout('layouts.app')]
#[Title('Form Permintaan')]
class AssetRequestForm extends Component
{
    use WithFileUploads;

    private const MAX_ITEMS = 20;

    private const MAX_QUANTITY_PER_ITEM = 100;

    private const MAX_TOTAL_QUANTITY = 250;

    #[Locked]
    public ?string $recordId = null;

    /** @var array<string, mixed> */
    public array $form = [];

    /** @var array<int, array<string, mixed>> */
    public array $items = [];

    public $docs = null;

    public function mount(?string $record = null): void
    {
        // Livewire update requests bypass route middleware, so re-check here.
        abort_unless(
            auth()->user()?->can($record !== null ? 'update_asset::requests' : 'create_asset::requests'),
            403,
        );

        $this->recordId = $record;

        if ($record !== null) {
            $request = AssetRequests::query()->with('items')->findOrFail($record);

            abort_unless(auth()->user() !== null && $request->isVisibleTo(auth()->user()), 403);

            if ($request->purchase_status !== 'pending' || $request->purchases()->exists()) {
                session()->flash('error', 'Permintaan yang sudah diproses pembelian tidak dapat diedit.');

                $this->redirectRoute('app.requests.index', navigate: true);

                return;
            }

            $this->form = [
                'document_number' => $request->document_number,
                'date' => $request->date->format('Y-m-d'),
                'request_origin_type' => $request->request_origin_type ?? 'pusat',
                'department_id' => $request->department_id ?? '',
                'sub_department_id' => $request->sub_department_id ?? '',
                'cabang_unit_id' => $request->cabang_unit_id ?? '',
                'requested_by_pusat' => $request->request_origin_type === 'pusat' ? ($request->requested_by ?? '') : '',
                'requested_by_cabang' => $request->request_origin_type === 'cabang' ? ($request->requested_by ?? '') : '',
                'desc' => $request->desc ?? '',
            ];

            $this->items = $request->items->map(fn (AssetRequestItem $item) => [
                'id' => (string) $item->getKey(),
                'asset_name' => $item->asset_name,
                'category_id' => $item->category_id,
                'quantity' => $item->quantity,
                'purpose' => $item->purpose,
                'location_id' => $item->location_id,
                'sub_location_id' => $item->sub_location_id ?? '',
                'notes' => $item->notes ?? '',
            ])->all();

            if ($this->items === []) {
                $this->addItem();
            }

            return;
        }

        $this->form = [
            'document_number' => 'PR-'.now()->format('Ym').'-'.str_pad((string) (AssetRequests::query()
                ->whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count() + 1), 4, '0', STR_PAD_LEFT),
            'date' => Wib::now()->toDateString(),
            'request_origin_type' => 'pusat',
            'department_id' => '',
            'sub_department_id' => '',
            'cabang_unit_id' => '',
            'requested_by_pusat' => '',
            'requested_by_cabang' => '',
            'desc' => '',
        ];

        $this->addItem();
    }

    public function addItem(): void
    {
        if (count($this->items) >= self::MAX_ITEMS) {
            $this->addError('items', 'Maksimal '.self::MAX_ITEMS.' jenis barang per permintaan.');

            return;
        }

        $this->items[] = [
            'id' => null,
            'asset_name' => '',
            'category_id' => '',
            'quantity' => 1,
            'purpose' => '',
            'location_id' => '',
            'sub_location_id' => '',
            'notes' => '',
        ];
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function updated(string $property, mixed $value): void
    {
        if ($property === 'form.department_id') {
            $this->form['sub_department_id'] = '';
            $this->form['requested_by_pusat'] = '';
        }

        if ($property === 'form.cabang_unit_id') {
            $this->form['requested_by_cabang'] = '';
        }

        if (preg_match('/^items\.(\d+)\.location_id$/', $property, $matches)) {
            $this->items[(int) $matches[1]]['sub_location_id'] = '';
        }

        if (preg_match('/^items\.(\d+)\.asset_name$/', $property, $matches)) {
            $this->items[(int) $matches[1]]['asset_name'] = TextNormalizer::uppercase($value ?? '');
        }
    }

    public function save()
    {
        abort_unless(
            auth()->user()?->can($this->recordId !== null ? 'update_asset::requests' : 'create_asset::requests'),
            403,
        );

        foreach ($this->items as $index => $item) {
            if (is_array($item)) {
                $this->items[$index]['asset_name'] = TextNormalizer::uppercase($item['asset_name'] ?? '');
            }
        }

        $pusat = $this->form['request_origin_type'] === 'pusat';
        $departmentId = $this->form['department_id'] ?? null;
        $subDepartmentId = $this->form['sub_department_id'] ?? null;
        $cabangId = $this->form['cabang_unit_id'] ?? null;

        $rules = [
            'form.document_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('assets_requests', 'document_number')->ignore($this->recordId),
            ],
            'form.date' => ['required', 'date'],
            'form.request_origin_type' => ['required', Rule::in(['pusat', 'cabang'])],
            'form.department_id' => [$pusat ? 'required' : 'nullable', 'uuid', 'exists:master_departments,id'],
            'form.sub_department_id' => [
                'nullable',
                'uuid',
                $departmentId
                    ? Rule::exists('master_sub_departments', 'id')->where(fn ($query) => $query->where('departments_id', $departmentId))
                    : 'exists:master_sub_departments,id',
            ],
            'form.requested_by_pusat' => [
                $pusat ? 'required' : 'nullable',
                'uuid',
                Rule::exists('employees', 'id')->where(function ($query) use ($departmentId, $subDepartmentId) {
                    $query->where('work_location_type', 'pusat');

                    if ($departmentId) {
                        $query->where('departments_id', $departmentId);
                    }

                    if ($subDepartmentId) {
                        $query->where('sub_department_id', $subDepartmentId);
                    }
                }),
            ],
            'form.cabang_unit_id' => [$pusat ? 'nullable' : 'required', 'uuid', 'exists:master_cabang_unit,id'],
            'form.requested_by_cabang' => [
                $pusat ? 'nullable' : 'required',
                'uuid',
                Rule::exists('employees', 'id')->where(function ($query) use ($cabangId) {
                    $query->where('work_location_type', 'cabang');

                    if ($cabangId) {
                        $query->where('cabang_unit_id', $cabangId);
                    }
                }),
            ],
            'form.desc' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1', 'max:'.self::MAX_ITEMS],
            'items.*.id' => ['nullable', 'uuid'],
            'items.*.asset_name' => ['required', 'string', 'max:255'],
            'items.*.category_id' => ['required', 'uuid', 'exists:master_assets_category,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:'.self::MAX_QUANTITY_PER_ITEM],
            'items.*.purpose' => ['required', 'string', 'max:255'],
            'items.*.location_id' => ['required', 'uuid', 'exists:master_assets_locations,id'],
            'items.*.notes' => ['nullable', 'string', 'max:1000'],
            'docs' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ];

        foreach ($this->items as $index => $item) {
            $rules['items.'.$index.'.sub_location_id'] = [
                'nullable',
                'uuid',
                $item['location_id']
                    ? Rule::exists('master_assets_sub_locations', 'id')->where(fn ($query) => $query->where('location_id', $item['location_id']))
                    : 'exists:master_assets_sub_locations,id',
            ];
        }

        $validated = $this->validate($rules);

        if (array_sum(array_map(fn (array $item): int => (int) ($item['quantity'] ?? 0), $this->items)) > self::MAX_TOTAL_QUANTITY) {
            $this->addError('items', 'Total unit per permintaan maksimal '.self::MAX_TOTAL_QUANTITY.'.');

            return;
        }

        $form = $validated['form'];
        $requestedBy = $pusat ? $form['requested_by_pusat'] : $form['requested_by_cabang'];

        $data = [
            'document_number' => $form['document_number'],
            'date' => $form['date'],
            'request_origin_type' => $form['request_origin_type'],
            'department_id' => $pusat ? ($form['department_id'] ?: null) : null,
            'sub_department_id' => $pusat ? ($form['sub_department_id'] ?: null) : null,
            'cabang_unit_id' => $pusat ? null : ($form['cabang_unit_id'] ?: null),
            'requested_by' => $requestedBy ?: null,
            'desc' => $form['desc'] ?: null,
            'updated_by' => auth()->id(),
        ];

        if ($this->recordId === null) {
            $data['users_id'] = auth()->id();
            $data['created_by'] = auth()->id();
            $data['docs'] = '';
        }

        $oldDocs = $this->recordId !== null
            ? AssetRequests::query()->find($this->recordId)?->docs
            : null;

        $newDocs = null;

        if ($this->docs) {
            $newDocs = ImageUpload::store($this->docs, 'request-docs', 'local', 1800);

            if (! is_string($newDocs) || $newDocs === '') {
                $this->addError('docs', 'Lampiran gagal disimpan. Silakan coba lagi.');

                return;
            }

            $data['docs'] = $newDocs;
        }

        $request = $this->recordId !== null
            ? AssetRequests::query()->find($this->recordId)
            : null;

        if ($this->recordId !== null && $request === null) {
            if ($newDocs !== null) {
                Storage::disk('local')->delete($newDocs);
            }

            $this->addError('request', 'Permintaan tidak ditemukan atau sudah dihapus.');

            return;
        }

        if ($request !== null) {
            $user = auth()->user();
            abort_unless($user !== null && $request->isVisibleTo($user), 403);
        }

        try {
            app(SaveAssetRequestAction::class)->handle($request, $data, $this->items);
        } catch (ValidationException $exception) {
            if ($newDocs !== null) {
                Storage::disk('local')->delete($newDocs);
            }

            foreach ($exception->errors() as $field => $messages) {
                $this->addError($field, $messages[0]);
            }

            return;
        } catch (QueryException $exception) {
            if ($newDocs !== null) {
                Storage::disk('local')->delete($newDocs);
            }

            if ($exception->getCode() === '23000') {
                $this->addError('form.document_number', 'Nomor dokumen sudah digunakan. Silakan gunakan nomor lain.');

                return;
            }

            throw $exception;
        } catch (Throwable $exception) {
            if ($newDocs !== null) {
                Storage::disk('local')->delete($newDocs);
            }

            throw $exception;
        }

        if ($newDocs !== null && $oldDocs) {
            Storage::disk('local')->delete($oldDocs);
            Storage::disk('public')->delete($oldDocs);
        }

        session()->flash('status', $this->recordId !== null
            ? 'Permintaan berhasil diperbarui.'
            : 'Permintaan berhasil ditambahkan dan masuk ke Pembelian Barang dengan status Belum Dibeli.');

        return $this->redirectRoute('app.requests.index', navigate: true);
    }

    public function render()
    {
        $departmentId = $this->form['department_id'] ?? null;
        $cabangId = $this->form['cabang_unit_id'] ?? null;

        $employeesPusat = Employee::query()
            ->when($departmentId, fn ($query) => $query->where('departments_id', $departmentId))
            ->when($this->form['sub_department_id'] ?? null, fn ($query, $subDepartmentId) => $query->where('sub_department_id', $subDepartmentId))
            ->where('work_location_type', 'pusat')
            ->orderBy('name')
            ->pluck('name', 'id');

        $employeesCabang = Employee::query()
            ->when($cabangId, fn ($query) => $query->where('cabang_unit_id', $cabangId))
            ->where('work_location_type', 'cabang')
            ->orderBy('name')
            ->pluck('name', 'id');

        $requestModel = $this->recordId !== null
            ? AssetRequests::query()->find($this->recordId)
            : null;

        return view('livewire.records.request-form', [
            'title' => $this->recordId ? 'Edit Permintaan Barang' : 'Tambah Permintaan Barang',
            'departments' => MasterOptions::departments(),
            'subDepartments' => $departmentId
                ? MasterSubDepartments::query()->where('departments_id', $departmentId)->orderBy('name')->get()
                : collect(),
            'cabangUnits' => MasterOptions::cabangUnits(),
            'employeesPusat' => $employeesPusat,
            'employeesCabang' => $employeesCabang,
            'categories' => MasterOptions::categories(),
            'locations' => MasterOptions::locations(),
            'subLocations' => MasterOptions::subLocations(),
            'requestModel' => $requestModel,
            'existingDocs' => $requestModel?->docs,
        ]);
    }
}

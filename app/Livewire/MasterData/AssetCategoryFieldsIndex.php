<?php

namespace App\Livewire\MasterData;

use App\Models\AssetCategoryField;
use App\Models\MasterAssetsCategory;
use App\Support\AdminActivity;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('layouts.app')]
#[Title('Atribut Kategori Aset')]
class AssetCategoryFieldsIndex extends Component
{
    #[Url]
    public string $categoryId = '';

    public bool $formOpen = false;

    public ?int $editingId = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public string $flashMessage = '';

    public string $flashType = 'success';

    public bool $boundaryEnabled = false;

    public function mount(): void
    {
        abort_unless(auth()->user()?->can('view_any_master::assets::category'), 403);

        if ($this->categoryId === '') {
            $this->categoryId = (string) (MasterAssetsCategory::query()->orderBy('kode')->value('id') ?? '');
        }

        $this->resetForm();
        $this->syncBoundaryFlag();
    }

    public function updatedCategoryId(): void
    {
        $this->formOpen = false;
        $this->editingId = null;
        $this->resetForm();
        $this->syncBoundaryFlag();
    }

    public function toggleBoundary(): void
    {
        abort_unless(auth()->user()?->can('update_master::assets::category'), 403);
        abort_if($this->categoryId === '', 403);

        $category = MasterAssetsCategory::query()->findOrFail($this->categoryId);
        $category->boundary_enabled = ! $category->boundary_enabled;
        $category->save();

        $this->boundaryEnabled = $category->boundary_enabled;

        AdminActivity::log('updated', 'Pengaturan batas polygon kategori aset diperbarui', $category, [
            'category_id' => $category->getKey(),
            'boundary_enabled' => $category->boundary_enabled,
        ]);

        $this->flashType = 'success';
        $this->flashMessage = $category->boundary_enabled
            ? 'Editor batas polygon diaktifkan untuk kategori ini.'
            : 'Editor batas polygon dinonaktifkan untuk kategori ini.';
    }

    public function openCreate(): void
    {
        abort_unless(auth()->user()?->can('update_master::assets::category'), 403);
        abort_if($this->categoryId === '', 403);

        $this->resetForm();
        $this->formOpen = true;
    }

    public function edit(int $id): void
    {
        abort_unless(auth()->user()?->can('update_master::assets::category'), 403);

        $field = AssetCategoryField::query()
            ->where('category_id', $this->categoryId)
            ->findOrFail($id);

        $this->editingId = $field->getKey();
        $this->form = [
            'key' => $field->key,
            'label' => $field->label,
            'type' => $field->type,
            'unit' => $field->unit ?? '',
            'help_text' => $field->help_text ?? '',
            'optionsText' => implode("\n", $field->options ?? []),
            'is_required' => $field->is_required,
            'show_in_detail' => $field->show_in_detail,
            'show_in_pdf' => $field->show_in_pdf,
            'sort_order' => $field->sort_order,
        ];
        $this->formOpen = true;
        $this->resetValidation();
    }

    public function save(): void
    {
        abort_unless(auth()->user()?->can('update_master::assets::category'), 403);
        abort_if($this->categoryId === '', 403);

        $this->form['key'] = strtolower(trim((string) ($this->form['key'] ?? '')));

        $this->validate([
            'form.key' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-z][a-z0-9_]*$/',
                Rule::unique('asset_category_fields', 'key')
                    ->where('category_id', $this->categoryId)
                    ->ignore($this->editingId),
            ],
            'form.label' => ['required', 'string', 'max:255'],
            'form.type' => ['required', Rule::in(array_keys(AssetCategoryField::TYPES))],
            'form.unit' => ['nullable', 'string', 'max:30'],
            'form.help_text' => ['nullable', 'string', 'max:255'],
            'form.optionsText' => ['nullable', 'string', 'max:2000'],
            'form.is_required' => ['boolean'],
            'form.show_in_detail' => ['boolean'],
            'form.show_in_pdf' => ['boolean'],
            'form.sort_order' => ['required', 'integer', 'min:0', 'max:10000'],
        ], [
            'form.key.regex' => 'Key hanya boleh huruf kecil, angka, dan garis bawah, diawali huruf.',
        ]);

        $options = collect(preg_split('/\r\n|\r|\n/', (string) ($this->form['optionsText'] ?? '')))
            ->map(fn (string $option): string => trim($option))
            ->filter()
            ->unique()
            ->values()
            ->all();

        if ($this->form['type'] === 'select' && $options === []) {
            $this->addError('form.optionsText', 'Isi minimal satu pilihan untuk tipe Pilihan.');

            return;
        }

        $data = [
            'category_id' => $this->categoryId,
            'key' => $this->form['key'],
            'label' => $this->form['label'],
            'type' => $this->form['type'],
            'options' => $this->form['type'] === 'select' ? $options : null,
            'unit' => $this->form['unit'] ?: null,
            'help_text' => $this->form['help_text'] ?: null,
            'is_required' => (bool) $this->form['is_required'],
            'show_in_detail' => (bool) $this->form['show_in_detail'],
            'show_in_pdf' => (bool) $this->form['show_in_pdf'],
            'sort_order' => (int) $this->form['sort_order'],
        ];

        $field = $this->editingId !== null
            ? AssetCategoryField::query()->where('category_id', $this->categoryId)->findOrFail($this->editingId)
            : new AssetCategoryField;

        $field->fill($data)->save();

        AdminActivity::log(
            $this->editingId !== null ? 'updated' : 'created',
            'Atribut kategori aset '.($this->editingId !== null ? 'diperbarui' : 'ditambahkan'),
            $field,
            ['key' => $field->key, 'category_id' => $field->category_id],
        );

        $this->formOpen = false;
        $this->editingId = null;
        $this->resetForm();

        $this->flashType = 'success';
        $this->flashMessage = 'Atribut kategori berhasil disimpan.';
    }

    public function cancel(): void
    {
        $this->formOpen = false;
        $this->editingId = null;
        $this->resetForm();
    }

    public function delete(int $id): void
    {
        abort_unless(auth()->user()?->can('update_master::assets::category'), 403);

        $field = AssetCategoryField::query()
            ->where('category_id', $this->categoryId)
            ->findOrFail($id);

        $field->delete();

        $this->flashType = 'success';
        $this->flashMessage = 'Atribut kategori dihapus.';
    }

    public function render()
    {
        $categories = MasterAssetsCategory::query()->orderBy('kode')->orderBy('name')->get();
        $fields = $this->categoryId !== ''
            ? AssetCategoryField::query()->where('category_id', $this->categoryId)->orderBy('sort_order')->orderBy('id')->get()
            : collect();

        return view('livewire.master-data.asset-category-fields-index', [
            'categories' => $categories,
            'fields' => $fields,
            'types' => AssetCategoryField::TYPES,
        ]);
    }

    private function syncBoundaryFlag(): void
    {
        $this->boundaryEnabled = $this->categoryId !== ''
            && (bool) MasterAssetsCategory::query()
                ->whereKey($this->categoryId)
                ->value('boundary_enabled');
    }

    private function resetForm(): void
    {
        $this->form = [
            'key' => '',
            'label' => '',
            'type' => 'text',
            'unit' => '',
            'help_text' => '',
            'optionsText' => '',
            'is_required' => false,
            'show_in_detail' => true,
            'show_in_pdf' => false,
            'sort_order' => 0,
        ];
        $this->resetValidation();
    }
}

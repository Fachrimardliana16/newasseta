<?php

namespace App\Livewire\Admin;

use App\Support\AdminActivity;
use App\Support\NavigationMenu;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Title;
use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

#[Layout('layouts.app')]
#[Title('Form Role')]
class RoleForm extends Component
{
    #[Locked]
    public ?Role $role = null;

    /** @var array<string, mixed> */
    public array $form = [];

    public bool $showPasswordModal = false;

    public string $adminPassword = '';

    /** @var array{app: array<int, array{key: string, label: string, group: string, visible: bool}>, admin: array<int, array{key: string, label: string, group: string, visible: bool}>} */
    public array $menuForm = ['app' => [], 'admin' => []];

    public function closePasswordModal(): void
    {
        $this->showPasswordModal = false;
        $this->adminPassword = '';
        $this->resetValidation('adminPassword');
    }

    public function mount(?Role $role = null): void
    {
        $actor = auth()->user();
        abort_unless($actor && $actor->isSuperAdmin(), 403);

        $this->role = $role;

        if ($this->role) {
            abort_unless($actor->can('update_shield::role'), 403);
            abort_if($this->role->name === config('app.super_admin_role', 'super_admin'), 403);

            $this->form = [
                'name' => $this->role->name,
                'guard_name' => $this->role->guard_name,
                'permissions' => $this->role->permissions()->pluck('name')->all(),
            ];
        } else {
            abort_unless($actor->can('create_shield::role'), 403);

            $this->form = [
                'name' => '',
                'guard_name' => config('auth.defaults.guard', 'web'),
                'permissions' => [],
            ];
        }

        $this->menuForm = $this->defaultMenuForm();

        if ($this->role?->exists) {
            $this->loadRoleMenuForm();
        }
    }

    public function moveMenuItem(string $scope, string $key, int $direction): void
    {
        if (! in_array($scope, ['app', 'admin'], true) || ! in_array($direction, [-1, 1], true)) {
            return;
        }

        $items = $this->menuForm[$scope] ?? [];
        $index = null;

        foreach ($items as $candidateIndex => $item) {
            if (($item['key'] ?? null) === $key) {
                $index = $candidateIndex;
                break;
            }
        }

        if ($index === null) {
            return;
        }

        $target = $index + $direction;

        if (! isset($items[$target]) || ($items[$index]['group'] ?? null) !== ($items[$target]['group'] ?? null)) {
            return;
        }

        $current = $items[$index];
        $items[$index] = $items[$target];
        $items[$target] = $current;

        $this->menuForm[$scope] = array_values($items);
    }

    public function resetMenuConfig(): void
    {
        $this->menuForm = $this->defaultMenuForm();
    }

    public function selectAll(): void
    {
        $this->form['permissions'] = Permission::query()
            ->where('guard_name', $this->form['guard_name'] ?: 'web')
            ->pluck('name')
            ->all();
    }

    public function clearAll(): void
    {
        $this->form['permissions'] = [];
    }

    public function save(): void
    {
        $isEditing = (bool) ($this->role?->exists);
        $actor = auth()->user();

        // Route middleware is not re-applied to Livewire requests, so repeat the
        // same guards mount() uses before mutating roles.
        abort_unless($actor && $actor->isSuperAdmin(), 403);
        abort_unless($actor->can($isEditing ? 'update_shield::role' : 'create_shield::role'), 403);
        abort_if($isEditing && $this->role->name === config('app.super_admin_role', 'super_admin'), 403);

        $rules = [
            'form.name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('roles', 'name')
                    ->where('guard_name', $this->form['guard_name'] ?: 'web')
                    ->ignore($this->role?->id),
            ],
            'form.guard_name' => ['required', 'string', 'max:255'],
            'form.permissions' => ['array'],
            'form.permissions.*' => ['string', 'exists:permissions,name'],
        ];

        if ($this->adminPassword === '') {
            $this->validate($rules);
            $this->showPasswordModal = true;

            return;
        }

        $validated = $this->validate($rules + [
            'adminPassword' => ['required', 'current_password'],
        ]);

        $guard = $validated['form']['guard_name'];
        $role = $isEditing ? $this->role : new Role;

        $oldPermissions = $role->exists ? $role->permissions()->pluck('name')->all() : [];

        $role->fill([
            'name' => $validated['form']['name'],
            'guard_name' => $guard,
        ]);
        $role->save();

        $menuConfig = [
            'app' => $this->menuConfigFromForm('app'),
            'admin' => $this->menuConfigFromForm('admin'),
        ];

        $role->forceFill(['menu_config' => json_encode($menuConfig)])->save();

        $permissions = Permission::query()
            ->where('guard_name', $guard)
            ->whereIn('name', $validated['form']['permissions'] ?? [])
            ->pluck('name')
            ->all();

        $role->syncPermissions($permissions);

        AdminActivity::log($isEditing ? 'updated' : 'created', $isEditing ? 'Role diperbarui' : 'Role dibuat', $role, [
            'name' => $role->name,
            'guard_name' => $role->guard_name,
            'permissions_added' => array_values(array_diff($permissions, $oldPermissions)),
            'permissions_removed' => array_values(array_diff($oldPermissions, $permissions)),
            'menu_hidden' => [
                'app' => count($menuConfig['app']['hidden']),
                'admin' => count($menuConfig['admin']['hidden']),
            ],
        ]);

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $this->showPasswordModal = false;
        $this->adminPassword = '';

        $this->redirectRoute('app.admin.roles.index', navigate: true);
    }

    public function render()
    {
        $guard = $this->form['guard_name'] ?: 'web';

        $permissions = Permission::query()
            ->where('guard_name', $guard)
            ->orderBy('name')
            ->get(['name']);

        return view('livewire.admin.role-form', [
            'permissionGroups' => $this->groupPermissions($permissions),
            'selectedPermissions' => $this->form['permissions'] ?? [],
            'editing' => (bool) ($this->role?->exists),
            'isSystemRole' => $this->role?->name === config('app.super_admin_role', 'super_admin'),
            'menuScopes' => $this->menuScopes(),
        ]);
    }

    /**
     * @return array{app: array<int, array{key: string, label: string, group: string, visible: bool}>, admin: array<int, array{key: string, label: string, group: string, visible: bool}>}
     */
    private function defaultMenuForm(): array
    {
        return [
            'app' => NavigationMenu::flatten(NavigationMenu::mainGroups(0, true)),
            'admin' => NavigationMenu::flatten(NavigationMenu::adminGroups()),
        ];
    }

    private function loadRoleMenuForm(): void
    {
        $config = NavigationMenu::decodeConfig($this->role?->getAttribute('menu_config'));

        foreach (['app', 'admin'] as $scope) {
            $default = $this->menuForm[$scope] ?? [];
            $saved = is_array($config[$scope] ?? null) ? $config[$scope] : [];
            $order = array_values(array_filter((array) ($saved['order'] ?? []), 'is_string'));
            $hidden = array_values(array_filter((array) ($saved['hidden'] ?? []), 'is_string'));

            if ($order === [] && $hidden === []) {
                continue;
            }

            $byKey = collect($default)->keyBy('key');
            $hiddenSet = array_flip($hidden);
            $loaded = [];
            $seen = [];

            foreach ($order as $key) {
                if (! $byKey->has($key) || isset($seen[$key])) {
                    continue;
                }

                $item = $byKey->get($key);
                $item['visible'] = ! isset($hiddenSet[$key]);
                $loaded[] = $item;
                $seen[$key] = true;
            }

            foreach ($default as $item) {
                if (isset($seen[$item['key']])) {
                    continue;
                }

                $item['visible'] = ! isset($hiddenSet[$item['key']]);
                $loaded[] = $item;
            }

            $this->menuForm[$scope] = $loaded;
        }
    }

    /**
     * @return array{order: array<int, string>, hidden: array<int, string>}
     */
    private function menuConfigFromForm(string $scope): array
    {
        $defaults = collect($this->defaultMenuForm()[$scope] ?? [])->keyBy('key');
        $order = [];
        $hidden = [];
        $entries = $this->menuForm[$scope] ?? [];

        if (is_array($entries)) {
            foreach ($entries as $entry) {
                if (! is_array($entry)) {
                    continue;
                }

                $key = $entry['key'] ?? null;

                if (! is_string($key) || ! $defaults->has($key) || in_array($key, $order, true)) {
                    continue;
                }

                $order[] = $key;

                if (! filter_var($entry['visible'] ?? true, FILTER_VALIDATE_BOOLEAN)) {
                    $hidden[] = $key;
                }
            }
        }

        foreach ($defaults->keys() as $key) {
            if (is_string($key) && ! in_array($key, $order, true)) {
                $order[] = $key;
            }
        }

        return [
            'order' => $order,
            'hidden' => array_values($hidden),
        ];
    }

    /**
     * @return array<string, array{title: string, description: string, items: array<int, array{key: string, label: string, group: string, visible: bool}>}>
     */
    private function menuScopes(): array
    {
        return [
            'app' => [
                'title' => 'Menu Aplikasi',
                'description' => 'Centang menu yang tampil di sidebar dan menu samping. Gunakan panah untuk mengubah urutan.',
                'items' => array_values($this->menuForm['app'] ?? []),
            ],
            'admin' => [
                'title' => 'Menu Panel Admin',
                'description' => 'Centang menu yang tampil di sidebar panel admin untuk role ini.',
                'items' => array_values($this->menuForm['admin'] ?? []),
            ],
        ];
    }

    /**
     * @return array<int, array{label: string, items: array<int, array{name: string, label: string}>}>
     */
    private function groupPermissions(Collection $permissions): array
    {
        $groups = [];
        $actions = [
            'view_any' => 'Lihat Semua',
            'force_delete_any' => 'Hapus Permanen Semua',
            'force_delete' => 'Hapus Permanen',
            'restore_any' => 'Pulihkan Semua',
            'restore' => 'Pulihkan',
            'delete_any' => 'Hapus Semua',
            'delete' => 'Hapus',
            'view' => 'Lihat',
            'create' => 'Tambah',
            'update' => 'Ubah',
            'replicate' => 'Duplikat',
            'reorder' => 'Urutkan',
        ];

        foreach ($permissions as $permission) {
            $name = $permission->name;
            $actionLabel = $name;
            $groupLabel = 'Lainnya';

            if (str_starts_with($name, 'page_')) {
                $groupLabel = 'Halaman';
                $actionLabel = Str::headline(substr($name, 5));
            } elseif (str_starts_with($name, 'widget_')) {
                $groupLabel = 'Widget';
                $actionLabel = Str::headline(substr($name, 7));
            } else {
                foreach ($actions as $prefix => $label) {
                    if (str_starts_with($name, $prefix.'_')) {
                        $resource = substr($name, strlen($prefix) + 1);
                        $groupLabel = Str::headline(str_replace(['::', '_'], [' / ', ' '], $resource));
                        $actionLabel = $label;
                        break;
                    }
                }
            }

            $groups[$groupLabel]['label'] = $groupLabel;
            $groups[$groupLabel]['items'][] = [
                'name' => $name,
                'label' => $actionLabel,
            ];
        }

        ksort($groups);

        return array_values($groups);
    }
}

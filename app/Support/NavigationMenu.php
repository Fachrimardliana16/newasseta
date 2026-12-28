<?php

namespace App\Support;

use App\Models\User;
use Spatie\Permission\Models\Role;

final class NavigationMenu
{
    /**
     * @return array<int, array{label: string, items: array<int, array<string, mixed>>}>
     */
    public static function mainGroups(int $todayAgendaCount = 0, bool $includeAdminPanel = false): array
    {
        $groups = [
            [
                'label' => 'Utama',
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'app.dashboard', 'active' => 'app.dashboard', 'icon' => 'dashboard'],
                    ['label' => 'Agenda & Kegiatan', 'route' => 'app.agenda.index', 'active' => 'app.agenda.*', 'icon' => 'agenda', 'permission' => 'view_any_agenda', 'badge' => $todayAgendaCount],
                ],
            ],
            [
                'label' => 'Kepegawaian',
                'items' => [
                    ['label' => 'Pegawai', 'route' => 'app.employees.index', 'active' => 'app.employees.*', 'icon' => 'employee', 'permission' => 'view_any_employee'],
                ],
            ],
            [
                'label' => 'Aset',
                'items' => [
                    ['label' => 'Data Aset', 'route' => 'app.assets.index', 'active' => 'app.assets.*', 'icon' => 'assets', 'permission' => 'view_any_asset'],
                    ['label' => 'Permintaan Barang', 'route' => 'app.requests.index', 'active' => 'app.requests.*', 'icon' => 'requests', 'permission' => 'view_any_asset::requests'],
                    ['label' => 'Pembelian Barang', 'route' => 'app.purchases.index', 'active' => 'app.purchases.*', 'icon' => 'purchases', 'permission' => 'view_any_asset::purchase'],
                    ['label' => 'Mutasi', 'route' => 'app.mutations.index', 'active' => 'app.mutations.*', 'icon' => 'mutations', 'permission' => 'view_any_asset::mutation'],
                    ['label' => 'Monitoring', 'route' => 'app.monitorings.index', 'active' => 'app.monitorings.index', 'icon' => 'monitorings', 'permission' => 'view_any_asset::monitoring'],
                    ['label' => 'Pemeliharaan', 'route' => 'app.maintenances.index', 'active' => 'app.maintenances.*', 'icon' => 'maintenances', 'permission' => 'view_any_asset::maintenance'],
                    ['label' => 'Penghapusan', 'route' => 'app.disposals.index', 'active' => 'app.disposals.*', 'icon' => 'disposals', 'permission' => 'view_any_asset::disposal'],
                    ['label' => 'Pajak Aset', 'route' => 'app.taxes.index', 'active' => 'app.taxes.*', 'icon' => 'taxes', 'permission' => 'view_any_asset::tax'],
                ],
            ],
            [
                'label' => 'Kas BBM',
                'items' => [
                    ['label' => 'Saldo & Deposit', 'route' => 'app.fuel.balances.index', 'active' => 'app.fuel.balances.*', 'icon' => 'fuel_balance', 'permission' => 'view_any_fuel::balance'],
                    ['label' => 'Transaksi BBM', 'route' => 'app.fuel.transactions.index', 'active' => 'app.fuel.transactions.*', 'icon' => 'fuel_transaction', 'permission' => ['view_any_fuel::transaction', 'verify_fuel::transaction']],
                    ['label' => 'Kendaraan BBM', 'route' => 'app.fuel.vehicles.index', 'active' => 'app.fuel.vehicles.*', 'icon' => 'fuel_vehicle', 'permission' => 'view_any_fuel::vehicle'],
                ],
            ],
            [
                'label' => 'Kas Kecil',
                'items' => [
                    ['label' => 'Pengisian Kas', 'route' => 'app.petty-cash.deposits.index', 'active' => 'app.petty-cash.deposits.*', 'icon' => 'fuel_balance', 'permission' => 'view_any_petty_cash::deposit'],
                    ['label' => 'Pengeluaran Kas', 'route' => 'app.petty-cash.expenses.index', 'active' => 'app.petty-cash.expenses.*', 'icon' => 'fuel_transaction', 'permission' => ['view_any_petty_cash::expense', 'verify_petty_cash::expense']],
                    ['label' => 'Kategori Kas Kecil', 'route' => 'app.petty-cash.categories', 'active' => 'app.petty-cash.categories', 'icon' => 'categories', 'permission' => 'view_any_petty_cash::category'],
                ],
            ],
            [
                'label' => 'Operasional',
                'items' => [
                    ['label' => 'Laporan Facility Care', 'route' => 'app.ob-reports', 'active' => 'app.ob-reports', 'icon' => 'ob', 'permission' => 'view_any_facility_care'],
                    ['label' => 'Pengaduan Fasilitas', 'route' => 'app.facility-complaints', 'active' => 'app.facility-complaints', 'icon' => 'exception', 'permission' => 'view_any_facility_care'],
                    ['label' => 'Daftar Barang ATK', 'route' => 'app.atk', 'active' => 'app.atk', 'icon' => 'atk', 'permission' => 'view_any_atk'],
                    ['label' => 'Stok & Pengambilan', 'route' => 'app.atk.stock', 'active' => 'app.atk.stock', 'icon' => 'atk', 'permission' => 'view_any_atk'],
                ],
            ],
            [
                'label' => 'Master',
                'items' => [
                    ['label' => 'Kategori', 'route' => 'app.master.categories', 'active' => 'app.master.categories', 'icon' => 'categories', 'permission' => 'view_any_master::assets::category'],
                    ['label' => 'Atribut Kategori', 'route' => 'app.master.categories.fields', 'active' => 'app.master.categories.fields', 'icon' => 'categories', 'permission' => 'view_any_master::assets::category'],
                    ['label' => 'Kondisi', 'route' => 'app.master.conditions', 'active' => 'app.master.conditions', 'icon' => 'conditions', 'permission' => 'view_any_master::assets::condition'],
                    ['label' => 'Status', 'route' => 'app.master.statuses', 'active' => 'app.master.statuses', 'icon' => 'statuses', 'permission' => 'view_any_master::assets::status'],
                    ['label' => 'Lokasi', 'route' => 'app.master.locations', 'active' => 'app.master.locations', 'icon' => 'locations', 'permission' => 'view_any_master::assets::location'],
                    ['label' => 'Sub Lokasi', 'route' => 'app.master.sub-locations', 'active' => 'app.master.sub-locations', 'icon' => 'sublocations', 'permission' => 'view_any_master::assets::sub::location'],
                    ['label' => 'Jenis Pajak', 'route' => 'app.master.tax-types', 'active' => 'app.master.tax-types', 'icon' => 'taxtypes', 'permission' => 'view_any_master::tax::type'],
                ],
            ],
            [
                'label' => 'Master BBM',
                'items' => [
                    ['label' => 'Jenis Kendaraan', 'route' => 'app.fuel.master.vehicle-types', 'active' => 'app.fuel.master.vehicle-types', 'icon' => 'fuel_vehicle', 'permission' => 'view_any_fuel::vehicle::type'],
                    ['label' => 'Jenis BBM', 'route' => 'app.fuel.master.fuel-types', 'active' => 'app.fuel.master.fuel-types', 'icon' => 'fuel', 'permission' => 'view_any_fuel::type'],
                    ['label' => 'Produk BBM', 'route' => 'app.fuel.master.fuels', 'active' => 'app.fuel.master.fuels', 'icon' => 'fuel_transaction', 'permission' => 'view_any_fuel'],
                    ['label' => 'Pengaturan Dokumen', 'route' => 'app.fuel.settings', 'active' => 'app.fuel.settings', 'icon' => 'fuel_setting', 'permission' => 'view_any_fuel::company'],
                ],
            ],
        ];

        if ($includeAdminPanel) {
            $groups[] = [
                'label' => 'Administrasi',
                'items' => [
                    ['label' => 'Panel Admin', 'route' => 'app.admin.dashboard', 'active' => 'app.admin.*', 'icon' => 'shield'],
                ],
            ];
        }

        return $groups;
    }

    /**
     * @return array<int, array{label: string, items: array<int, array<string, mixed>>}>
     */
    public static function adminGroups(): array
    {
        return [
            [
                'label' => 'Ringkasan',
                'items' => [
                    ['label' => 'Dashboard Admin', 'route' => 'app.admin.dashboard', 'active' => 'app.admin.dashboard', 'icon' => 'dashboard'],
                ],
            ],
            [
                'label' => 'Master Pegawai',
                'items' => [
                    ['label' => 'Pegawai', 'route' => 'app.admin.employees.index', 'active' => 'app.admin.employees.*', 'icon' => 'employee', 'permission' => 'view_any_employee'],
                ],
            ],
            [
                'label' => 'Master',
                'items' => [
                    ['label' => 'Bagian', 'route' => 'app.admin.departments.index', 'active' => 'app.admin.departments.*', 'icon' => 'building', 'permission' => 'view_any_master::departments'],
                    ['label' => 'Sub Bagian', 'route' => 'app.admin.sub-departments.index', 'active' => 'app.admin.sub-departments.*', 'icon' => 'subbuilding', 'permission' => 'view_any_master::sub::departments'],
                    ['label' => 'Jabatan', 'route' => 'app.admin.positions.index', 'active' => 'app.admin.positions.*', 'icon' => 'briefcase', 'permission' => 'view_any_master::employee::position'],
                    ['label' => 'Cabang & Unit', 'route' => 'app.admin.cabang-units.index', 'active' => 'app.admin.cabang-units.*', 'icon' => 'building', 'permission' => 'view_any_master::cabang::unit'],
                ],
            ],
            [
                'label' => 'Access',
                'items' => [
                    ['label' => 'Pengguna', 'route' => 'app.admin.users.index', 'active' => 'app.admin.users.*', 'icon' => 'users', 'permission' => 'view_any_user'],
                    ['label' => 'Role & Permission', 'route' => 'app.admin.roles.index', 'active' => 'app.admin.roles.*', 'icon' => 'shield', 'permission' => 'view_any_shield::role'],
                ],
            ],
            [
                'label' => 'Settings',
                'items' => [
                    ['label' => 'Pengaturan Umum', 'route' => 'app.admin.settings.general', 'active' => 'app.admin.settings.general', 'icon' => 'settings', 'permission' => 'page_ManageGeneral'],
                    ['label' => 'Tautan Internal', 'route' => 'app.admin.settings.internal-forms', 'active' => 'app.admin.settings.internal-forms', 'icon' => 'settings', 'permission' => 'page_ManageGeneral'],
                    ['label' => 'Pengaturan Mail', 'route' => 'app.admin.settings.mail', 'active' => 'app.admin.settings.mail', 'icon' => 'mail', 'permission' => 'page_ManageMail'],
                ],
            ],
            [
                'label' => 'Activities',
                'items' => [
                    ['label' => 'Log Aktivitas', 'route' => 'app.admin.activity-logs.index', 'active' => 'app.admin.activity-logs.*', 'icon' => 'activity', 'permission' => 'view_any_activity'],
                ],
            ],
            [
                'label' => 'Exceptions',
                'items' => [
                    ['label' => 'Exception', 'route' => 'app.admin.exceptions.index', 'active' => 'app.admin.exceptions.*', 'icon' => 'exception', 'permission' => 'view_any_exception'],
                ],
            ],
            [
                'label' => 'Dokumen Aplikasi',
                'items' => [
                    ['label' => 'Manual Book', 'route' => 'app.manual', 'active' => 'app.manual', 'icon' => 'book'],
                    ['label' => 'Technical Documentation', 'url' => 'https://docs.google.com/document/d/19wMNkz7oW29tYP5DRw1B4ab1ty61PpwxMdwotJeCRK0/edit?usp=sharing', 'external' => true, 'icon' => 'document', 'permission' => 'page_TechnicalDocumentation'],
                ],
            ],
            [
                'label' => 'Aplikasi',
                'items' => [
                    ['label' => 'Kembali ke Aplikasi', 'route' => 'app.dashboard', 'active' => 'app.dashboard', 'icon' => 'back'],
                ],
            ],
        ];
    }

    /**
     * @param  array<int, array{label: string, items: array<int, array<string, mixed>>}>  $groups
     * @return array<int, array{key: string, label: string, group: string, visible: bool}>
     */
    public static function flatten(array $groups): array
    {
        $items = [];

        foreach ($groups as $group) {
            foreach ($group['items'] as $item) {
                $key = self::itemKey($item);

                if ($key === '') {
                    continue;
                }

                $items[] = [
                    'key' => $key,
                    'label' => (string) $item['label'],
                    'group' => (string) $group['label'],
                    'visible' => true,
                ];
            }
        }

        return $items;
    }

    /**
     * @param  array<string, mixed>  $item
     */
    public static function itemKey(array $item): string
    {
        $key = $item['route'] ?? $item['url'] ?? '';

        return is_string($key) ? $key : '';
    }

    /**
     * @return array{app?: array{order?: array<int, string>, hidden?: array<int, string>}, admin?: array{order?: array<int, string>, hidden?: array<int, string>}}
     */
    public static function preferencesForUser(?User $user): array
    {
        if ($user === null) {
            return [];
        }

        $user->loadMissing('roles');

        $roles = $user->roles->sortBy(function (Role $role): int {
            return match ($role->name) {
                config('app.super_admin_role', 'super_admin') => 0,
                'admin' => 1,
                default => 2,
            };
        });

        foreach ($roles as $role) {
            $config = self::decodeConfig($role->getAttribute('menu_config'));

            if ($config !== []) {
                return $config;
            }
        }

        return [];
    }

    /**
     * @return array<string, mixed>
     */
    public static function decodeConfig(mixed $raw): array
    {
        if (is_string($raw) && $raw !== '') {
            $decoded = json_decode($raw, true);

            return is_array($decoded) ? $decoded : [];
        }

        return is_array($raw) ? $raw : [];
    }

    /**
     * @param  array<int, array{label: string, items: array<int, array<string, mixed>>}>  $groups
     * @param  array<string, mixed>  $scopeConfig
     * @return array<int, array{label: string, items: array<int, array<string, mixed>>}>
     */
    public static function applyPreferences(array $groups, array $scopeConfig): array
    {
        $order = array_values(array_filter((array) ($scopeConfig['order'] ?? []), 'is_string'));
        $hidden = array_values(array_filter((array) ($scopeConfig['hidden'] ?? []), 'is_string'));

        if ($order === [] && $hidden === []) {
            return $groups;
        }

        $orderRank = array_flip($order);
        $hiddenSet = array_flip($hidden);
        $result = [];

        foreach ($groups as $group) {
            $decorated = [];

            foreach ($group['items'] as $originalIndex => $item) {
                $key = self::itemKey($item);

                if (isset($hiddenSet[$key])) {
                    continue;
                }

                $decorated[] = [
                    'item' => $item,
                    'rank' => $orderRank[$key] ?? PHP_INT_MAX,
                    'original' => $originalIndex,
                ];
            }

            usort($decorated, fn (array $a, array $b): int => [$a['rank'], $a['original']] <=> [$b['rank'], $b['original']]);

            $items = array_map(fn (array $entry): array => $entry['item'], $decorated);

            if ($items !== []) {
                $group['items'] = $items;
                $result[] = $group;
            }
        }

        return $result;
    }
}

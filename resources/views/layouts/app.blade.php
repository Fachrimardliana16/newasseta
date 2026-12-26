<!DOCTYPE html>
<html lang="id" class="h-full bg-white">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Asseta' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('partials.pwa')
    @include('partials.theme')
    <style>
        @media (max-width: 1023px) {
            .hide-mobile-create { display: none !important; }
        }
    </style>
    @vite('resources/css/app-ui.css')
    @livewireStyles
</head>
<body class="h-full bg-white text-slate-900 antialiased">
    @include('partials.icon-sprite')
    @php
        $pageTitle = $heading ?? ($title ?? 'Asseta');


        $currentUser = auth()->user();
        $permissionNames = $currentUser?->getAllPermissions()->pluck('name')->all() ?? [];
        $isAdminArea = request()->routeIs('app.admin.*');
        $pageSkeletonRoutes = [
            'app.activity-log',
            'app.agenda.index',
            'app.assets.map',
            'app.assets.show',
            'app.atk',
            'app.atk.stock',
            'app.disposals.index',
            'app.facility-complaints',
            'app.fuel.balances.index',
            'app.fuel.balances.show',
            'app.fuel.master.*',
            'app.fuel.signatures.index',
            'app.fuel.transactions.archive',
            'app.fuel.transactions.index',
            'app.fuel.transactions.show',
            'app.fuel.vehicles.index',
            'app.fuel.vehicles.show',
            'app.maintenances.index',
            'app.master.*',
            'app.monitorings.index',
            'app.mutations.index',
            'app.ob-reports',
            'app.petty-cash.categories',
            'app.petty-cash.deposits.index',
            'app.petty-cash.expenses.archive',
            'app.petty-cash.expenses.index',
            'app.petty-cash.expenses.show',
            'app.purchases.index',
            'app.requests.index',
            'app.requests.show',
            'app.taxes.index',
            'app.admin.activity-logs.index',
            'app.admin.cabang-units.index',
            'app.admin.departments.index',
            'app.admin.employees.index',
            'app.admin.exceptions.index',
            'app.admin.positions.index',
            'app.admin.roles.index',
            'app.admin.sub-departments.index',
            'app.admin.users.index',
        ];
        $showPageSkeleton = request()->routeIs($pageSkeletonRoutes);
        $canAccessAdminPanel = $currentUser?->hasRole('super_admin') ?? false;
        $brandLogoUrl = null;

        try {
            $brandLogo = app(\App\Settings\GeneralSettings::class)->brand_logo;

            if (is_string($brandLogo) && $brandLogo !== '' && \Illuminate\Support\Facades\Storage::disk('public')->exists($brandLogo)) {
                $brandLogoUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($brandLogo);
            }
        } catch (\Throwable) {
            $brandLogoUrl = null;
        }
        $todayAgendaCount = ! $isAdminArea && $currentUser !== null && in_array('view_any_agenda', $permissionNames, true)
            ? \Illuminate\Support\Facades\Cache::remember(
                'layout:agenda-badge:'.$currentUser->getKey().':'.\App\Support\Wib::now()->toDateString().':'.\Illuminate\Support\Facades\Cache::get('agenda:dashboard-version', '0'),
                now()->addSeconds(60),
                fn () => \App\Models\Agenda::query()->visibleTo($currentUser)->pendingToday()->count(),
            )
            : 0;

        $navGroups = [
            [
                'label' => 'Utama',
                'items' => [
                    ['label' => 'Dashboard', 'route' => 'app.dashboard', 'active' => 'app.dashboard', 'icon' => 'dashboard'],
                    ['label' => 'Agenda & Kegiatan', 'route' => 'app.agenda.index', 'active' => 'app.agenda.*', 'icon' => 'agenda', 'permission' => 'view_any_agenda', 'badge' => $todayAgendaCount],
                ],
            ],
            [
                'label' => 'Aset',
                'items' => [
                    ['label' => 'Data Aset', 'route' => 'app.assets.index', 'active' => 'app.assets.*', 'icon' => 'assets', 'permission' => 'view_any_asset'],
                    ['label' => 'Permintaan Barang', 'route' => 'app.requests.index', 'active' => 'app.requests.*', 'icon' => 'requests', 'permission' => 'view_any_asset::requests'],
                    ['label' => 'Pembelian Barang', 'route' => 'app.purchases.index', 'active' => 'app.purchases.*', 'icon' => 'purchases', 'permission' => 'view_any_asset::purchase'],
                    ['label' => 'Mutasi', 'route' => 'app.mutations.index', 'active' => 'app.mutations.*', 'icon' => 'mutations', 'permission' => 'view_any_asset::mutation'],
                    ['label' => 'Monitoring', 'route' => 'app.monitorings.index', 'active' => 'app.monitorings.*', 'icon' => 'monitorings', 'permission' => 'view_any_asset::monitoring'],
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

        if ($canAccessAdminPanel) {
            $navGroups[] = [
                'label' => 'Administrasi',
                'items' => [
                    ['label' => 'Panel Admin', 'route' => 'app.admin.dashboard', 'active' => 'app.admin.*', 'icon' => 'shield'],
                ],
            ];
        }

        $adminNavGroups = [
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

        $filterNavGroups = function (array $groups) use ($permissionNames): array {
            foreach ($groups as &$group) {
                $group['items'] = array_values(array_filter(
                    $group['items'],
                    fn (array $item) => empty($item['permission'])
                        || array_intersect((array) $item['permission'], $permissionNames) !== [],
                ));
            }

            unset($group);

            return array_values(array_filter($groups, fn (array $group) => $group['items'] !== []));
        };

        $navGroups = $filterNavGroups($navGroups);
        $adminNavGroups = $filterNavGroups($adminNavGroups);
        $navGroups = $isAdminArea ? $adminNavGroups : $navGroups;

        $mobileTabs = $isAdminArea
            ? [
                ['label' => 'Ringkasan', 'route' => 'app.admin.dashboard', 'active' => 'app.admin.dashboard', 'icon' => 'dashboard'],
                ['label' => 'Pengguna', 'route' => 'app.admin.users.index', 'active' => 'app.admin.users.*', 'icon' => 'users', 'permission' => 'view_any_user'],
                ['label' => 'Role', 'route' => 'app.admin.roles.index', 'active' => 'app.admin.roles.*', 'icon' => 'shield', 'permission' => 'view_any_shield::role'],
                ['label' => 'Pegawai', 'route' => 'app.admin.employees.index', 'active' => 'app.admin.employees.*', 'icon' => 'employee', 'permission' => 'view_any_employee'],
            ]
            : [
                ['label' => 'Dashboard', 'route' => 'app.dashboard', 'active' => 'app.dashboard', 'icon' => 'dashboard'],
                ['label' => 'Aset', 'route' => 'app.assets.index', 'active' => 'app.assets.*', 'icon' => 'assets', 'permission' => 'view_any_asset'],
                ['label' => 'Monitoring', 'route' => 'app.monitorings.index', 'active' => 'app.monitorings.*', 'icon' => 'monitorings', 'permission' => 'view_any_asset::monitoring', 'center' => true],
                ['label' => 'Stok ATK', 'route' => 'app.atk.stock', 'active' => 'app.atk*', 'icon' => 'atk', 'permission' => 'view_any_atk'],
            ];

        $mobileTabs = array_values(array_filter(
            $mobileTabs,
            fn (array $tab) => empty($tab['permission']) || in_array($tab['permission'], $permissionNames, true),
        ));

        // The bottom bar already shows these destinations. Repeating them in the
        // "Semua Menu" sheet wastes a whole screen of scrolling on a phone.
        $mobileTabRoutes = collect($mobileTabs)->pluck('route')->all();

        $mobileMenuActive = ! collect($mobileTabs)->contains(fn (array $tab) => request()->routeIs($tab['active']));
    @endphp

    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[60] focus:rounded-xl focus:bg-blue-900 focus:px-4 focus:py-2.5 focus:text-sm focus:font-semibold focus:text-white focus:shadow-lg">Lewati ke konten utama</a>

    <div x-data="{ searchOpen: false, userOpen: false, menuOpen: false }" class="min-h-full">
        <aside class="app-sidebar fixed inset-y-0 left-0 z-50 hidden w-64 flex-col overflow-hidden bg-gradient-to-b from-blue-950 via-blue-900 to-blue-950 text-white shadow-2xl shadow-blue-950/30 lg:flex">

            <div class="pointer-events-none absolute -top-24 left-1/2 h-48 w-64 -translate-x-1/2 rounded-full bg-blue-500/25 blur-3xl"></div>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-40 bg-gradient-to-t from-blue-950/80 to-transparent"></div>

            <div class="relative flex h-20 items-center gap-3 border-b border-white/10 px-5">
                <span data-brand-logo-box class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-2xl bg-white p-1.5 text-lg font-bold tracking-tight text-blue-900 shadow-lg shadow-blue-950/30 ring-1 ring-white/60">
                    @if ($brandLogoUrl)
                        <img src="{{ $brandLogoUrl }}" alt="Logo" class="h-full w-full object-contain">
                    @else
                        A
                    @endif
                </span>
                <div class="min-w-0 flex-1">
                    <p class="truncate text-[15px] font-semibold tracking-tight text-white">{{ $isAdminArea ? 'Asseta Admin' : 'Asseta' }}</p>
                    <p class="truncate text-xs font-medium uppercase tracking-[0.18em] text-blue-300">{{ $isAdminArea ? 'Administrasi' : 'Manajemen Aset' }}</p>
                </div>
            </div>

            <nav class="sidebar-scroll relative flex-1 space-y-7 overflow-y-auto px-3 py-6" aria-label="Navigasi utama">
                @foreach ($navGroups as $group)
                    <div>
                        <p class="px-3 pb-2.5 text-xs font-semibold uppercase tracking-[0.2em] text-blue-300/80">{{ $group['label'] }}</p>
                        <div class="space-y-1">
                            @foreach ($group['items'] as $item)
                                @php
                                    $isActive = ! empty($item['active']) && request()->routeIs($item['active']);
                                    $itemUrl = $item['url'] ?? route($item['route']);
                                @endphp
                                <a
                                    href="{{ $itemUrl }}"
                                    @if (empty($item['external'])) wire:navigate.hover @else target="_blank" rel="noopener" @endif
                                    @if ($isActive) aria-current="page" @endif
                                    class="group relative flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium transition duration-150 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white/70 {{ $isActive ? 'bg-white text-blue-900 shadow-sm' : 'text-blue-100/90 hover:bg-white/5 hover:text-white' }}"
                                >
                                    @if ($isActive)
                                        <span class="absolute inset-y-2.5 left-0 w-0.5 rounded-full bg-blue-900"></span>
                                    @endif
                                    <svg class="h-[18px] w-[18px] shrink-0 transition {{ $isActive ? 'text-blue-900' : 'text-blue-300 group-hover:text-blue-100' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><use href="#icon-{{ $item['icon'] }}"/></svg>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                    @if (! empty($item['badge']))
                                        <span aria-label="{{ $item['badge'] }} agenda hari ini" class="ml-auto inline-flex min-w-[1.35rem] shrink-0 items-center justify-center rounded-full bg-rose-500 px-1.5 py-0.5 text-xs font-semibold leading-none text-white">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

        </aside>

        <div class="lg:pl-64">
            <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 pt-[env(safe-area-inset-top)] backdrop-blur supports-[backdrop-filter]:bg-white/75">
                <div class="flex h-16 items-center gap-2 px-4 sm:gap-3 sm:px-6 lg:h-20 lg:px-8">
                    <a href="{{ route('app.dashboard') }}" wire:navigate class="flex shrink-0 items-center gap-2 lg:hidden" aria-label="Asseta">
                        <span data-brand-logo-box class="flex h-8 w-8 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-white p-1 text-sm font-bold text-blue-900 shadow-sm ring-1 ring-slate-200">
                            @if ($brandLogoUrl)
                                <img src="{{ $brandLogoUrl }}" alt="Logo" class="h-full w-full object-contain">
                            @else
                                A
                            @endif
                        </span>
                    </a>

                    <div class="min-w-0 flex-1">
                        <nav class="hidden items-center gap-1.5 text-xs font-semibold uppercase tracking-[0.16em] text-slate-500 lg:flex" aria-label="Breadcrumb">
                            <span>Asseta</span>
                            <svg aria-hidden="true" focusable="false" class="h-3 w-3 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            <span class="truncate text-slate-500">{{ $isAdminArea ? 'Administrasi' : 'Aplikasi' }}</span>
                        </nav>
                        <div class="flex min-w-0 items-center gap-2">
                            <p class="hidden truncate text-sm font-semibold tracking-tight text-slate-900 lg:block lg:mt-0.5 lg:text-[15px]">{{ $pageTitle }}</p>
                            @if ($isAdminArea)
                                <span class="hidden shrink-0 rounded-full bg-blue-50 px-2 py-0.5 text-xs font-bold uppercase tracking-wider text-blue-700 sm:inline-flex">Admin</span>
                            @endif
                        </div>
                    </div>

                    <div class="ml-auto flex shrink-0 items-center gap-0.5 sm:gap-1">
                        <button
                            type="button"
                            onclick="window.appToggleTheme()"
                            aria-label="Ganti mode gelap atau terang"
                            title="Ganti tema"
                            class="tap-target flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                        >
                            <svg aria-hidden="true" focusable="false" class="theme-icon-moon h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z"/></svg>
                            <svg aria-hidden="true" focusable="false" class="theme-icon-sun h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z"/></svg>
                        </button>

                        <div class="relative">
                            <button
                                type="button"
                                @click="searchOpen = !searchOpen; userOpen = false"
                                :aria-expanded="searchOpen.toString()"
                                aria-label="Cari aset"
                                class="tap-target flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 transition hover:bg-slate-100 hover:text-slate-900 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                            >
                                <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                            </button>

                            <div
                                x-cloak
                                x-show="searchOpen"
                                x-transition.origin.top.right
                                x-effect="if (searchOpen) $nextTick(() => $refs.navbarSearch?.focus())"
                                @click.outside="searchOpen = false"
                                class="absolute right-0 z-40 mt-2 w-[min(20rem,calc(100vw_-_2rem))] rounded-2xl border border-slate-200 bg-white p-2 shadow-xl shadow-slate-900/10"
                            >
                                <form action="{{ route('app.assets.index') }}" method="GET">
                                    <label for="navbar-search" class="sr-only">Cari aset</label>
                                    <div class="relative">
                                        <svg aria-hidden="true" focusable="false" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="m20 20-3.5-3.5"/></svg>
                                        <input
                                            id="navbar-search"
                                            x-ref="navbarSearch"
                                            type="search"
                                            name="q"
                                            value="{{ request()->routeIs('app.assets.index') ? request('q') : '' }}"
                                            placeholder="Cari aset, nomor aset…"
                                            @keydown.escape="searchOpen = false"
                                            class="block w-full rounded-xl border border-slate-200 bg-slate-50 py-2 pl-9 pr-3 text-sm text-slate-700 outline-none transition placeholder:text-slate-500 focus:border-blue-400 focus:bg-white focus:ring-2 focus:ring-blue-500/15"
                                        >
                                    </div>
                                </form>
                            </div>
                        </div>

                        <span class="mx-0.5 hidden h-6 w-px bg-slate-200 sm:block" aria-hidden="true"></span>

                        <div class="relative" @click.outside="userOpen = false">
                            <button
                                type="button"
                                @click="userOpen = !userOpen; searchOpen = false"
                                :aria-expanded="userOpen.toString()"
                                aria-haspopup="menu"
                                class="flex items-center gap-2 rounded-full py-1 pl-1 pr-2 transition hover:bg-slate-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500"
                            >
                                @php $headerAvatar = auth()->user()?->getFirstMediaUrl('avatars', 'thumb'); @endphp
                                <span class="relative inline-flex shrink-0 items-center justify-center">
                                    <span class="profile-avatar-ring flex h-9 w-9 items-center justify-center overflow-hidden rounded-full bg-gradient-to-br from-blue-600 to-blue-900 text-xs font-semibold text-white shadow-sm ring-2">
                                        @if ($headerAvatar)
                                            <img src="{{ $headerAvatar }}" alt="{{ auth()->user()?->name }}" class="h-full w-full object-cover">
                                        @else
                                            {{ strtoupper(substr(auth()->user()?->firstname ?? 'U', 0, 1)) }}
                                        @endif
                                    </span>
                                    <span class="profile-status-dot absolute -bottom-0.5 -right-0.5 h-2.5 w-2.5 rounded-full border-2 bg-emerald-400 shadow-sm" aria-hidden="true"></span>
                                </span>
                                <span class="hidden max-w-[150px] truncate py-0.5 text-sm font-medium capitalize leading-normal text-slate-700 sm:block">{{ auth()->user()?->name }}</span>
                                <svg aria-hidden="true" focusable="false" class="hidden h-4 w-4 shrink-0 text-slate-500 sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                            </button>

                            <div
                                x-cloak
                                x-show="userOpen"
                                x-transition.origin.top.right
                                role="menu"
                                class="absolute right-0 z-40 mt-2 w-[min(18rem,calc(100vw_-_2rem))] overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl shadow-slate-900/10"
                            >
                                <div class="border-b border-slate-100 px-4 py-3">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ auth()->user()?->name }}</p>
                                    <p class="mt-0.5 truncate text-xs text-slate-500">{{ auth()->user()?->email }}</p>
                                </div>
                                @if ($canAccessAdminPanel)
                                    <a href="{{ $isAdminArea ? route('app.dashboard') : route('app.admin.dashboard') }}" wire:navigate class="flex items-center gap-2 border-b border-slate-100 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751A11.959 11.959 0 0112 2.714z"/></svg>
                                        {{ $isAdminArea ? 'Kembali ke Aplikasi' : 'Panel Admin' }}
                                    </a>
                                @endif
                                <a href="{{ route('app.manual') }}" wire:navigate class="flex items-center gap-2 border-b border-slate-100 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/></svg>
                                    Manual Book
                                </a>
                                <a href="{{ route('app.activity-log') }}" wire:navigate class="flex items-center gap-2 border-b border-slate-100 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    Log Aktivitas
                                </a>
                                <a href="{{ route('app.profile') }}" wire:navigate class="flex items-center gap-2 border-b border-slate-100 px-4 py-3 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                                    Ubah Profil
                                </a>
                                <form method="POST" action="{{ route('app.logout') }}">
                                    @csrf
                                    <button
                                        type="submit"
                                        class="flex w-full items-center gap-2 px-4 py-3 text-left text-sm font-medium text-rose-600 transition hover:bg-rose-50"
                                    >
                                        <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3-3H9m9 0l-3-3m3 3l-3 3"/></svg>
                                        Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            @include('partials.app-alerts')
            <livewire:notifications.notification-strip />

            <main id="main-content" class="relative mx-auto w-full max-w-[1600px] bg-white px-4 pb-28 pt-6 sm:px-6 lg:px-8 lg:pb-6">
                {{-- Inline install prompt: pushes content instead of covering cards/actions. --}}
                <div id="pwa-install-banner" class="mb-4 hidden rounded-2xl border border-slate-200 bg-slate-50/70 p-3 shadow-sm sm:p-4" role="status" aria-live="polite">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-700 to-blue-950 text-sm font-bold text-white">A</span>
                        <div class="min-w-[10rem] flex-1">
                            <p class="text-sm font-semibold text-slate-900">Pasang Asseta</p>
                            <p class="mt-0.5 text-xs text-slate-600">Buka lebih cepat dari layar utama seperti aplikasi.</p>
                        </div>
                        <div class="flex shrink-0 items-center gap-1.5">
                            <button type="button" id="pwa-install-button" class="rounded-xl bg-blue-900 px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-blue-800">Pasang</button>
                            <button type="button" id="pwa-install-dismiss" class="rounded-lg p-2 text-slate-500 transition hover:bg-white hover:text-slate-700" aria-label="Tutup promosi pasang aplikasi">
                                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                {{ $slot }}

                @if ($showPageSkeleton)
                    <x-page-loading-skeleton />
                @endif
            </main>
        </div>

    @php
        $mobileFab = null;

        foreach ([
            ['app.assets.index', 'route', 'app.assets.create', 'create_asset'],
            ['app.requests.index', 'route', 'app.requests.create', 'create_asset::requests'],
            ['app.mutations.index', 'route', 'app.mutations.create', 'create_asset::mutation'],
            ['app.monitorings.index', 'route', 'app.monitorings.create', 'create_asset::monitoring'],
            ['app.maintenances.index', 'route', 'app.maintenances.create', 'create_asset::maintenance'],
            ['app.disposals.index', 'route', 'app.disposals.create', 'create_asset::disposal'],
            ['app.taxes.index', 'route', 'app.taxes.create', 'create_asset::tax'],
            ['app.fuel.balances.index', 'route', 'app.fuel.balances.create', 'create_fuel::balance'],
            ['app.fuel.transactions.index', 'route', 'app.fuel.transactions.create', 'create_fuel::transaction'],
            ['app.fuel.vehicles.index', 'route', 'app.fuel.vehicles.create', 'create_fuel::vehicle'],
            ['app.petty-cash.deposits.index', 'route', 'app.petty-cash.deposits.create', 'create_petty_cash::deposit'],
            ['app.petty-cash.expenses.index', 'route', 'app.petty-cash.expenses.create', 'create_petty_cash::expense'],
            ['app.agenda.index', 'route', 'app.agenda.create', 'create_agenda'],
            ['app.atk', 'event', 'open-create', 'create_atk'],
            ['app.master.categories', 'event', 'open-create', 'create_master::assets::category'],
            ['app.master.categories.fields', 'event', 'open-create', 'update_master::assets::category'],
            ['app.master.conditions', 'event', 'open-create', 'create_master::assets::condition'],
            ['app.master.statuses', 'event', 'open-create', 'create_master::assets::status'],
            ['app.master.locations', 'event', 'open-create', 'create_master::assets::location'],
            ['app.master.sub-locations', 'event', 'open-create', 'create_master::assets::sub::location'],
            ['app.master.tax-types', 'event', 'open-create', 'create_master::tax::type'],
            ['app.fuel.master.vehicle-types', 'event', 'open-create', 'create_fuel::vehicle::type'],
            ['app.fuel.master.fuel-types', 'event', 'open-create', 'create_fuel::type'],
            ['app.fuel.master.fuels', 'event', 'open-create', 'create_fuel'],
            ['app.petty-cash.categories', 'event', 'open-create', 'create_petty_cash::category'],
        ] as [$pattern, $type, $target, $permission]) {
            if (request()->routeIs($pattern)) {
                $mobileFab = compact('type', 'target', 'permission');
                break;
            }
        }
    @endphp

    @if ($mobileFab && $mobileFab['type'] === 'route' && auth()->user()?->can($mobileFab['permission']))
        @if ($mobileFab['type'] === 'route')
            <a href="{{ route($mobileFab['target']) }}" wire:navigate.hover style="bottom: calc(4rem + env(safe-area-inset-bottom) + 0.75rem)" class="fixed right-3 z-30 inline-flex h-10 items-center gap-1.5 rounded-full bg-blue-900 px-3.5 text-xs font-semibold text-white shadow-md shadow-blue-900/30 transition hover:bg-blue-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 lg:hidden">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                Tambah Data
            </a>
        @else
            <button type="button" x-data @click="$dispatch('{{ $mobileFab['target'] }}')" style="bottom: calc(4rem + env(safe-area-inset-bottom) + 0.75rem)" class="fixed right-3 z-30 inline-flex h-10 items-center gap-1.5 rounded-full bg-blue-900 px-3.5 text-xs font-semibold text-white shadow-md shadow-blue-900/30 transition hover:bg-blue-800 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-blue-500 focus-visible:ring-offset-2 lg:hidden">
                <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M12 5v14M5 12h14"/></svg>
                Tambah Data
            </button>
        @endif
    @endif

    <div class="contents">
    {{-- Mobile bottom tabs --}}
    <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 backdrop-blur-lg lg:hidden" style="padding-bottom: env(safe-area-inset-bottom)" aria-label="Navigasi aplikasi">
        <div class="grid h-[4.5rem]" style="grid-template-columns: repeat({{ count($mobileTabs) + 1 }}, minmax(0, 1fr));">
            @foreach ($mobileTabs as $tab)
                @php $tabActive = request()->routeIs($tab['active']); $isCenterTab = ! empty($tab['center']); @endphp
                @if ($isCenterTab)
                    <a
                        href="{{ route($tab['route']) }}"
                        wire:navigate.hover
                        @if ($tabActive) aria-current="page" @endif
                        class="group relative flex flex-col items-center justify-end gap-0.5 pb-2 text-[11px] font-semibold transition {{ $tabActive ? 'text-blue-900' : 'text-slate-500' }}"
                    >
                        <span class="absolute -top-5 flex h-[3.25rem] w-[3.25rem] items-center justify-center rounded-full bg-gradient-to-br from-blue-700 to-blue-950 text-white shadow-lg shadow-blue-900/30 ring-4 ring-white transition group-hover:scale-105 {{ $tabActive ? 'ring-blue-100' : '' }}">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true"><use href="#icon-{{ $tab['icon'] }}"/></svg>
                        </span>
                        <span class="max-w-full truncate px-1">{{ $tab['label'] }}</span>
                    </a>
                @else
                    <a
                        href="{{ route($tab['route']) }}"
                        wire:navigate.hover
                        @if ($tabActive) aria-current="page" @endif
                        class="group flex flex-col items-center justify-center gap-1 text-xs font-medium transition {{ $tabActive ? 'text-blue-900' : 'text-slate-500' }}"
                    >
                        <span class="flex h-7 w-12 items-center justify-center rounded-xl transition {{ $tabActive ? 'bg-blue-50 text-blue-900' : 'text-slate-500 group-hover:bg-slate-50 group-hover:text-slate-700' }}">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><use href="#icon-{{ $tab['icon'] }}"/></svg>
                        </span>
                        <span class="truncate px-1">{{ $tab['label'] }}</span>
                    </a>
                @endif
            @endforeach

            <button
                type="button"
                @click="menuOpen = true; searchOpen = false; userOpen = false"
                :aria-expanded="menuOpen.toString()"
                aria-haspopup="dialog"
                aria-label="Buka semua menu"
                class="group flex flex-col items-center justify-center gap-1 text-xs font-medium transition {{ $mobileMenuActive ? 'text-blue-900' : 'text-slate-500' }}"
            >
                <span class="flex h-7 w-12 items-center justify-center rounded-xl transition {{ $mobileMenuActive ? 'bg-blue-50 text-blue-900' : 'text-slate-500 group-hover:bg-slate-50 group-hover:text-slate-700' }}">
                    <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/></svg>
                </span>
                <span class="truncate px-1">Menu</span>
            </button>
        </div>
    </nav>

    {{-- All menus sheet --}}
    <div x-cloak x-show="menuOpen" @keydown.escape.window="menuOpen = false" class="fixed inset-0 z-50 lg:hidden" role="dialog" aria-modal="true" aria-label="Semua menu" x-effect="document.body.style.overflow = menuOpen ? 'hidden' : ''">
        <div x-show="menuOpen" x-transition.opacity class="absolute inset-0 bg-slate-950/40 backdrop-blur-sm" @click="menuOpen = false"></div>

        <div
            x-show="menuOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="translate-y-full"
            x-transition:enter-end="translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-y-0"
            x-transition:leave-end="translate-y-full"
            class="absolute inset-x-0 bottom-0 flex max-h-[85dvh] flex-col overflow-hidden sheet-safe-bottom rounded-t-3xl bg-white shadow-2xl"
            style="padding-bottom: env(safe-area-inset-bottom)"
        >
            <div class="mx-auto mt-2 h-1.5 w-10 shrink-0 rounded-full bg-slate-200"></div>

            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3">
                <div>
                    <p class="text-base font-semibold text-slate-900">{{ $isAdminArea ? 'Menu Admin' : 'Semua Menu' }}</p>
                    <p class="text-xs text-slate-500">{{ auth()->user()?->name }}</p>
                </div>
                <button type="button" @click="menuOpen = false" class="rounded-xl p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-700" aria-label="Tutup menu">
                    <svg aria-hidden="true" focusable="false" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-4 py-4" aria-label="Semua menu">
                @foreach ($navGroups as $group)
                    @php
                        // Hide destinations already present in the bottom bar.
                        $sheetItems = collect($group['items'])
                            ->reject(fn (array $item) => in_array($item['route'] ?? null, $mobileTabRoutes, true))
                            ->values();
                    @endphp
                    @continue($sheetItems->isEmpty())
                    <div class="mb-5 last:mb-0">
                        <p class="mb-2 px-1 text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">{{ $group['label'] }}</p>
                        <div class="grid grid-cols-2 gap-2">
                            @foreach ($sheetItems as $item)
                                @php
                                    $menuItemActive = ! empty($item['active']) && request()->routeIs($item['active']);
                                    $menuItemUrl = $item['url'] ?? route($item['route']);
                                @endphp
                                <a
                                    href="{{ $menuItemUrl }}"
                                    @if (empty($item['external'])) wire:navigate.hover @else target="_blank" rel="noopener" @endif
                                    @click="menuOpen = false"
                                    class="flex items-center gap-2.5 rounded-xl border px-3 py-3 text-left text-[13px] font-medium transition {{ $menuItemActive ? 'border-blue-200 bg-blue-50 text-blue-900' : 'border-slate-100 bg-slate-50/60 text-slate-700 hover:border-slate-200 hover:bg-white' }}"
                                >
                                    <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg {{ $menuItemActive ? 'bg-white text-blue-700' : 'bg-white text-slate-500' }}">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><use href="#icon-{{ $item['icon'] }}"/></svg>
                                    </span>
                                    <span class="min-w-0 text-[12px] leading-tight">{{ $item['label'] }}</span>
                                    @if (! empty($item['badge']))
                                        <span aria-label="{{ $item['badge'] }} agenda hari ini" class="ml-auto shrink-0 rounded-full bg-rose-600 px-1.5 py-0.5 text-xs font-semibold leading-none text-white">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

        </div>
    </div>

    </div>
    </div>

    <script>
        (function () {
            var banner = document.getElementById('pwa-install-banner');
            var deferredPrompt = null;

            if (!banner) return;

            try {
                if (localStorage.getItem('asseta-install-dismissed') === '1') return;
            } catch (e) {}

            if (window.matchMedia('(display-mode: standalone)').matches) return;

            window.addEventListener('beforeinstallprompt', function (event) {
                event.preventDefault();
                deferredPrompt = event;
                banner.classList.remove('hidden');
            });

            document.getElementById('pwa-install-button')?.addEventListener('click', async function () {
                if (!deferredPrompt) return;
                deferredPrompt.prompt();
                await deferredPrompt.userChoice;
                deferredPrompt = null;
                banner.classList.add('hidden');
            });

            document.getElementById('pwa-install-dismiss')?.addEventListener('click', function () {
                banner.classList.add('hidden');
                try { localStorage.setItem('asseta-install-dismissed', '1'); } catch (e) {}
            });

            window.addEventListener('appinstalled', function () {
                banner.classList.add('hidden');
            });
        })();
    </script>

    @if (request()->routeIs('app.assets.map', 'app.assets.create', 'app.assets.edit'))
        @include('partials.leaflet-map-scripts')
    @endif
    @include('partials.searchable-select-script')
    @include('partials.image-upload-scripts')
    @include('partials.input-format-scripts')
    @include('partials.sidebar-scroll-script')
    @include('partials.brand-logo-script')
    @include('partials.dialog-a11y')
    @include('partials.bulk-print-script')
    @include('partials.page-skeleton-script')
    @livewireScripts
</body>
</html>

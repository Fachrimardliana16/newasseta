@php
    $user = auth()->user();
    $quickIcons = [
        'users' => ['M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z'],
        'shield' => ['M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751A11.959 11.959 0 0112 2.714z'],
        'employee' => ['M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z'],
        'building' => ['M2.25 21h19.5m-18-18v18m10.5-18v18m6-13.5V21M6.75 6.75h.75m-.75 3h.75m-.75 3h.75m3-6h.75m-.75 3h.75m-.75 3h.75M6.75 21v-3.375c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21M3 3h12m-.75 4.5H21m-3.75 3.75h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008zm0 3h.008v.008h-.008v-.008z'],
        'settings' => ['M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28zM15 12a3 3 0 11-6 0 3 3 0 016 0z'],
        'activity' => ['M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z'],
    ];
    $quickLinks = array_values(array_filter([
        ['label' => 'Pengguna', 'route' => 'app.admin.users.index', 'desc' => 'Akun & role user', 'permission' => 'view_any_user', 'icon' => 'users'],
        ['label' => 'Role & Permission', 'route' => 'app.admin.roles.index', 'desc' => 'Hak akses aplikasi', 'permission' => 'view_any_shield::role', 'icon' => 'shield'],
        ['label' => 'Pegawai', 'route' => 'app.admin.employees.index', 'desc' => 'Data induk pegawai', 'permission' => 'view_any_employee', 'icon' => 'employee'],
        ['label' => 'Bagian & Unit', 'route' => 'app.admin.departments.index', 'desc' => 'Struktur organisasi', 'permission' => 'view_any_master::departments', 'icon' => 'building'],
        ['label' => 'Pengaturan Umum', 'route' => 'app.admin.settings.general', 'desc' => 'Brand & tema', 'permission' => 'page_ManageGeneral', 'icon' => 'settings'],
        ['label' => 'Log Aktivitas', 'route' => 'app.admin.activity-logs.index', 'desc' => 'Jejak perubahan data', 'permission' => 'view_any_activity', 'icon' => 'activity'],
    ], fn (array $link) => $user->can($link['permission'])));
@endphp

<div class="space-y-5">
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-blue-700">Panel Administrasi</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight text-slate-900">Ringkasan Admin</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola akses, pegawai, struktur organisasi, pengaturan, dan audit aplikasi.</p>
        </div>
        <a href="{{ route('app.dashboard') }}" wire:navigate class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/></svg>
            Kembali ke Aplikasi
        </a>
    </div>

    @if ($canUsers || $canEmployees || $canOrganization || $canActivities || $canExceptions)
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @if ($canUsers)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Pengguna</p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">{{ number_format($stats['users'], 0, ',', '.') }}</p>
                    <p class="mt-0.5 text-xs text-slate-500">{{ $canRoles ? number_format($stats['roles'], 0, ',', '.').' role terdaftar' : 'Akun pengguna' }}</p>
                </div>
            @endif
            @if ($canEmployees)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Pegawai</p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">{{ number_format($stats['employees'], 0, ',', '.') }}</p>
                    <p class="mt-0.5 text-xs text-slate-500">Data pegawai aktif</p>
                </div>
            @endif
            @if ($canOrganization)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Organisasi</p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">{{ number_format($stats['departments'] + $stats['sub_departments'] + $stats['positions'] + $stats['cabang_units'], 0, ',', '.') }}</p>
                    <p class="mt-0.5 text-xs text-slate-500">Bagian, sub bagian, jabatan, unit</p>
                </div>
            @endif
            @if ($canActivities || $canExceptions)
                <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <p class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">{{ $canActivities ? 'Aktivitas 24 Jam' : 'Exception' }}</p>
                    <p class="mt-2 text-2xl font-semibold tabular-nums text-slate-900">{{ number_format($canActivities ? $stats['activities'] : $stats['exceptions'], 0, ',', '.') }}</p>
                    <p class="mt-0.5 text-xs text-slate-500">{{ $canActivities && $canExceptions ? number_format($stats['exceptions'], 0, ',', '.').' exception tersimpan' : ($canActivities ? 'Aktivitas tercatat' : 'Exception tersimpan') }}</p>
                </div>
            @endif
        </div>
    @endif

    @if ($quickLinks !== [])
        <div>
            <h2 class="mb-2 text-xs font-semibold uppercase tracking-[0.14em] text-slate-400">Akses Cepat</h2>
            <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 xl:grid-cols-6">
                @foreach ($quickLinks as $link)
                    <a href="{{ route($link['route']) }}" wire:navigate class="group rounded-2xl border border-slate-200 bg-white p-3.5 shadow-sm transition hover:border-blue-200 hover:bg-blue-50/40">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-800 transition group-hover:bg-white">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                                @foreach ($quickIcons[$link['icon']] ?? [] as $path)
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $path }}"/>
                                @endforeach
                            </svg>
                        </span>
                        <p class="mt-2 text-[13px] font-semibold leading-tight text-slate-900">{{ $link['label'] }}</p>
                        <p class="mt-0.5 text-[11px] leading-tight text-slate-500">{{ $link['desc'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid gap-5 xl:grid-cols-3">
        @if ($canActivities)
        <section class="min-w-0 rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-3.5">
                <h2 class="text-sm font-semibold text-slate-900">Aktivitas Terbaru</h2>
                @can('view_any_activity')
                    <a href="{{ route('app.admin.activity-logs.index') }}" wire:navigate class="text-xs font-semibold text-blue-700 hover:text-blue-900">Lihat semua</a>
                @endcan
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentActivities as $activity)
                    <div class="flex items-start gap-3 px-5 py-3">
                        <span class="mt-1 h-2 w-2 shrink-0 rounded-full {{ $activity->log_name === 'Access' ? 'bg-rose-400' : 'bg-blue-500' }}"></span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm text-slate-800">{{ $activity->description }}</p>
                            <p class="mt-0.5 truncate text-[11px] text-slate-500">
                                {{ $activity->causer?->name ?? 'Sistem' }}
                                @if ($activity->subject_type)
                                    · {{ \Illuminate\Support\Str::of($activity->subject_type)->afterLast('\\')->headline() }}
                                @endif
                            </p>
                        </div>
                        <time class="shrink-0 text-[11px] text-slate-400">{{ $activity->created_at?->diffForHumans() }}</time>
                    </div>
                @empty
                    <p class="px-5 py-10 text-center text-sm text-slate-500">Belum ada aktivitas.</p>
                @endforelse
            </div>
        </section>
        @endif

        <div class="space-y-5">
            @if ($canRoles)
            <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-4 py-3.5">
                    <h2 class="text-sm font-semibold text-slate-900">Sebaran Role</h2>
                </div>
                <div class="space-y-2 px-4 py-3">
                    @forelse ($roleCounts as $role)
                        <div class="flex items-center justify-between gap-2 text-xs">
                            <span class="truncate font-medium text-slate-700">{{ \Illuminate\Support\Str::headline($role->name) }}</span>
                            <span class="shrink-0 rounded-full bg-slate-100 px-2 py-0.5 font-semibold tabular-nums text-slate-600">{{ $role->users_count }}</span>
                        </div>
                    @empty
                        <p class="py-3 text-center text-xs text-slate-500">Belum ada role.</p>
                    @endforelse
                </div>
            </section>
            @endif

            @if ($canExceptions)
                <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3.5">
                        <h2 class="text-sm font-semibold text-slate-900">Exception Terbaru</h2>
                        <a href="{{ route('app.admin.exceptions.index') }}" wire:navigate class="text-xs font-semibold text-blue-700 hover:text-blue-900">Lihat</a>
                    </div>
                    <div class="divide-y divide-slate-100">
                        @forelse ($recentExceptions as $exception)
                            <a href="{{ route('app.admin.exceptions.index') }}" wire:navigate class="block px-4 py-2.5 transition hover:bg-slate-50">
                                <p class="truncate text-xs font-semibold text-slate-800">{{ $exception->type }}</p>
                                <p class="mt-0.5 truncate text-[11px] text-slate-500">{{ $exception->method }} {{ $exception->path }} · {{ $exception->code }}</p>
                            </a>
                        @empty
                            <p class="px-4 py-6 text-center text-xs text-slate-500">Tidak ada exception.</p>
                        @endforelse
                    </div>
                </section>
            @endif
        </div>
    </div>
</div>

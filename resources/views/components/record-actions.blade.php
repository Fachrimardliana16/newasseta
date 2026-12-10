@props(['record', 'config', 'mobile' => false])

@php
    $permission = $config['permission'] ?? null;
    $assetId = ! empty($config['asset_key']) ? data_get($record, $config['asset_key']) : null;
    $canViewAsset = $assetId && auth()->user()?->can('view_asset');
    $canViewRecord = ! empty($config['detail_route']) && auth()->user()?->can($config['detail_permission'] ?? 'view_'.$permission);
    $editableStatus = empty($config['edit_allowed_statuses'])
        || in_array($record->purchase_status ?? null, $config['edit_allowed_statuses'], true);
    $deletableStatus = empty($config['delete_allowed_statuses'])
        || in_array($record->purchase_status ?? null, $config['delete_allowed_statuses'], true);
    $canEdit = ! empty($config['edit_route']) && $editableStatus && auth()->user()?->can('update_'.$permission);
    $canDelete = ! empty($config['delete']) && $deletableStatus && auth()->user()?->can('delete_'.$permission);
    $deleteMethod = $config['delete_method'] ?? 'delete';
    $deleteRequiresPassword = ! empty($config['delete_requires_password']);
    $approvalStatus = $record->purchase_status ?? null;
    $canApprove = ! empty($config['approval_route'])
        && auth()->user()?->can($config['approval_permission'] ?? 'approve_'.$permission)
        && ! (bool) ($record->status_request ?? false)
        && in_array($approvalStatus, $config['approval_allowed_statuses'] ?? ['pending'], true);
    $processableStatus = ! isset($config['process_allowed_statuses'])
        || in_array($record->purchase_status ?? null, $config['process_allowed_statuses'], true);
    $approvalSatisfied = empty($config['process_requires_approval']) || (bool) ($record->status_request ?? false);
    $canProcess = ! empty($config['process_route'])
        && $processableStatus
        && $approvalSatisfied
        && auth()->user()?->can('create_'.$permission);
    $canPay = ! empty($config['pay_route'])
        && ($record->payment_status ?? null) !== 'paid'
        && auth()->user()?->can('update_'.$permission);
    $hasActions = $canViewAsset || $canViewRecord || $canEdit || $canDelete || $canProcess || $canPay || $canApprove;
@endphp

@if ($hasActions)
    @if ($mobile)
        <div class="mt-3 flex flex-wrap gap-2">
            @if ($canViewRecord)
                <a href="{{ route($config['detail_route'], $record) }}" wire:navigate.hover class="flex-1 rounded-xl bg-blue-50 px-3 py-2 text-center text-xs font-semibold text-blue-800">Detail</a>
            @elseif ($canViewAsset)
                <a href="{{ route('app.assets.show', $assetId) }}" wire:navigate.hover class="flex-1 rounded-xl bg-blue-50 px-3 py-2 text-center text-xs font-semibold text-blue-800">Detail</a>
            @endif
            @if ($canProcess)
                <a href="{{ route($config['process_route'], $record) }}" wire:navigate.hover class="flex-1 rounded-xl bg-emerald-50 px-3 py-2 text-center text-xs font-semibold text-emerald-800">Proses</a>
            @endif
            @if ($canPay)
                <a href="{{ route($config['pay_route'], $record) }}" wire:navigate.hover class="flex-1 rounded-xl bg-emerald-50 px-3 py-2 text-center text-xs font-semibold text-emerald-800">Bayar</a>
            @endif
            @if ($canApprove)
                <a href="{{ route($config['approval_route'], $record) }}" wire:navigate.hover class="flex-1 rounded-xl bg-amber-50 px-3 py-2 text-center text-xs font-semibold text-amber-800">Setujui</a>
            @endif
            @if ($canEdit)
                <a href="{{ route($config['edit_route'], $record) }}" wire:navigate.hover class="rounded-xl border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600">Edit</a>
            @endif
            @if ($canDelete)
                <button
                    type="button"
                    wire:click="{{ $deleteMethod }}('{{ $record->getKey() }}')"
                    @if (! $deleteRequiresPassword) wire:confirm="Hapus data ini?" @endif
                    class="rounded-xl border border-rose-200 px-3 py-2 text-xs font-medium text-rose-600"
                >Hapus</button>
            @endif
        </div>
    @else
        <div class="inline-flex items-center gap-0.5 rounded-xl border border-slate-200 bg-white p-0.5 shadow-sm">
            @if ($canViewRecord)
                <a href="{{ route($config['detail_route'], $record) }}" wire:navigate.hover title="Detail permintaan" aria-label="Detail permintaan" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-blue-50 hover:text-blue-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </a>
            @elseif ($canViewAsset)
                <a href="{{ route('app.assets.show', $assetId) }}" wire:navigate.hover title="Detail aset" aria-label="Detail aset" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-blue-50 hover:text-blue-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </a>
            @endif
            @if ($canProcess)
                <a href="{{ route($config['process_route'], $record) }}" wire:navigate.hover title="Proses pembelian" aria-label="Proses pembelian" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3l14 9-14 9V3z"/></svg>
                </a>
            @endif
            @if ($canPay)
                <a href="{{ route($config['pay_route'], $record) }}" wire:navigate.hover title="Bayar pajak" aria-label="Bayar pajak" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-emerald-50 hover:text-emerald-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z"/></svg>
                </a>
            @endif
            @if ($canApprove)
                <a href="{{ route($config['approval_route'], $record) }}" wire:navigate.hover title="Persetujuan permintaan" aria-label="Persetujuan permintaan" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-amber-50 hover:text-amber-700">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </a>
            @endif
            @if ($canEdit)
                <a href="{{ route($config['edit_route'], $record) }}" wire:navigate.hover title="Edit" aria-label="Edit" class="tap-target inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-900">
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </a>
            @endif
            @if ($canDelete)
                <button
                    type="button"
                    wire:click="{{ $deleteMethod }}('{{ $record->getKey() }}')"
                    @if (! $deleteRequiresPassword) wire:confirm="Hapus data ini?" @endif
                    title="Hapus"
                    aria-label="Hapus"
                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-rose-50 hover:text-rose-600"
                >
                    <svg aria-hidden="true" focusable="false" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                </button>
            @endif
        </div>
    @endif
@endif

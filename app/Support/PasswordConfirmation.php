<?php

namespace App\Support;

use App\Livewire\Admin\EmployeeForm;
use App\Livewire\Admin\UserForm;
use App\Livewire\Agenda\AgendaForm;
use App\Livewire\Assets\AssetForm;
use App\Livewire\Fuel\BalanceForm;
use App\Livewire\Fuel\TransactionForm;
use App\Livewire\Fuel\VehicleForm;
use App\Livewire\MasterData\AssetCategoryFieldsIndex;
use App\Livewire\MasterData\MasterDataIndex;
use App\Livewire\Operations\AtkItemsIndex;
use App\Livewire\Operations\ObReportsIndex;
use App\Livewire\PettyCash\DepositForm;
use App\Livewire\PettyCash\ExpenseForm;
use App\Livewire\Records\AssetRequestForm;
use App\Livewire\Records\RecordForm;

final class PasswordConfirmation
{
    public const SESSION_KEY = 'sensitive_actions_confirmed_at';

    public const TTL = 120;

    public const PROTECTED_LIVEWIRE_METHODS = [
        'delete',
        'deleteMovement',
        'bulkDelete',
        'bulkDeleteHistory',
        'bulkDeleteUsage',
        'deleteUser',
        'deleteEmployee',
        'revokeShare',
        'removeLogo',
        'removeAssignee',
        'removeCartItem',
        'removeDocument',
        'removeItem',
        'removeReceipt',
        'removeTax',
    ];

    public const EDIT_SAVE_METHODS = [
        'save',
        'saveItem',
    ];

    public static function confirm(): void
    {
        session([self::SESSION_KEY => now()->timestamp]);
    }

    public static function isFresh(?int $ttl = null): bool
    {
        if (! auth()->check()) {
            return false;
        }

        $confirmedAt = session(self::SESSION_KEY);

        return is_numeric($confirmedAt)
            && (time() - (int) $confirmedAt) <= ($ttl ?? self::TTL);
    }

    public static function forget(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    public static function requiresEditConfirmation(object $component, string $method): bool
    {
        if ($method === 'updatePassword') {
            return $component instanceof UserForm && (bool) $component->user?->exists;
        }

        if (! in_array($method, self::EDIT_SAVE_METHODS, true)) {
            return false;
        }

        if ($component instanceof AssetForm) {
            return (bool) $component->asset?->exists;
        }

        if ($component instanceof RecordForm) {
            return $component->recordId !== null;
        }

        if ($component instanceof AssetRequestForm) {
            return $component->recordId !== null;
        }

        if ($component instanceof TransactionForm) {
            return $component->transaction !== null;
        }

        if ($component instanceof BalanceForm) {
            return $component->balance !== null;
        }

        if ($component instanceof VehicleForm) {
            return $component->vehicle !== null;
        }

        if ($component instanceof DepositForm) {
            return $component->deposit !== null;
        }

        if ($component instanceof ExpenseForm) {
            return $component->expense !== null;
        }

        if ($component instanceof AgendaForm) {
            return $component->agenda !== null;
        }

        if ($component instanceof EmployeeForm) {
            return $method === 'save' && (bool) $component->employee?->exists;
        }

        if ($component instanceof MasterDataIndex
            || $component instanceof AssetCategoryFieldsIndex
            || $component instanceof AtkItemsIndex
            || $component instanceof ObReportsIndex) {
            return $component->editingId !== null && $component->editingId !== '';
        }

        return false;
    }
}

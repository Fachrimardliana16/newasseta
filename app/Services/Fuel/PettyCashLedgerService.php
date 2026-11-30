<?php

namespace App\Services\Fuel;

use App\Models\DeletedPettyCashExpense;
use App\Models\PettyCashCategory;
use App\Models\PettyCashDeposit;
use App\Models\PettyCashExpense;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class PettyCashLedgerService
{
    public static function balance(): float
    {
        return round(
            (float) PettyCashDeposit::query()->sum('amount')
            - (float) PettyCashExpense::query()->sum('amount'),
            2,
        );
    }

    public static function balanceBefore(CarbonInterface|string $date): float
    {
        $date = Carbon::parse($date)->toDateString();

        return round(
            (float) PettyCashDeposit::query()->whereDate('date', '<', $date)->sum('amount')
            - (float) PettyCashExpense::query()->whereDate('date', '<', $date)->sum('amount'),
            2,
        );
    }

    /**
     * @param  array{date: string, amount: float|int|string, description?: string|null, receipt?: string|null}  $data
     */
    public static function createDeposit(array $data, User $actor): PettyCashDeposit
    {
        return DB::transaction(function () use ($data, $actor): PettyCashDeposit {
            self::lockLedger();

            $amount = round((float) $data['amount'], 2);
            $date = Carbon::parse($data['date']);

            self::assertAmount($amount);
            self::assertDate($date);

            return PettyCashDeposit::query()->create([
                'deposit_number' => self::nextDepositNumber($date),
                'date' => $date->toDateString(),
                'amount' => $amount,
                'description' => self::nullableText($data['description'] ?? null),
                'receipt' => $data['receipt'] ?? null,
                'user_id' => $actor->getKey(),
            ]);
        });
    }

    /**
     * @param  array{date: string, amount: float|int|string, description?: string|null, receipt?: string|null}  $data
     */
    public static function updateDeposit(PettyCashDeposit $deposit, array $data): PettyCashDeposit
    {
        return DB::transaction(function () use ($deposit, $data): PettyCashDeposit {
            self::lockLedger();

            $amount = round((float) $data['amount'], 2);
            $date = Carbon::parse($data['date']);

            self::assertAmount($amount);
            self::assertDate($date);

            $newBalance = self::balance() - (float) $deposit->amount + $amount;

            if ($newBalance < 0) {
                throw ValidationException::withMessages([
                    'amount' => 'Perubahan deposit membuat saldo kas kecil menjadi negatif.',
                ]);
            }

            $deposit->forceFill([
                'date' => $date->toDateString(),
                'amount' => $amount,
                'description' => self::nullableText($data['description'] ?? null),
                'receipt' => $data['receipt'] ?? null,
            ])->save();

            return $deposit->refresh();
        });
    }

    public static function deleteDeposit(PettyCashDeposit $deposit): void
    {
        DB::transaction(function () use ($deposit): void {
            self::lockLedger();

            if (self::balance() - (float) $deposit->amount < 0) {
                throw ValidationException::withMessages([
                    'deposit' => 'Pengisian kas tidak bisa dihapus karena saldo kas kecil akan menjadi negatif.',
                ]);
            }

            $deposit->delete();
        });
    }

    /**
     * @param  array{date: string, category_id: int|string, amount: float|int|string, recipient: string, description: string, receipt?: string|null, request_document?: string|null}  $data
     */
    public static function createExpense(array $data, User $actor): PettyCashExpense
    {
        return DB::transaction(function () use ($data, $actor): PettyCashExpense {
            self::lockLedger();

            $amount = round((float) $data['amount'], 2);
            $date = Carbon::parse($data['date']);
            $category = PettyCashCategory::query()->findOrFail($data['category_id']);

            self::assertAmount($amount);
            self::assertDate($date);
            self::assertCategory($category);
            self::assertBalance($amount);

            return PettyCashExpense::query()->create([
                'expense_number' => self::nextExpenseNumber($date),
                'date' => $date->toDateString(),
                'category_id' => $category->getKey(),
                'amount' => $amount,
                'recipient' => trim((string) $data['recipient']),
                'description' => trim((string) $data['description']),
                'receipt' => $data['receipt'] ?? null,
                'request_document' => $data['request_document'] ?? null,
                'user_id' => $actor->getKey(),
            ]);
        });
    }

    /**
     * @param  array{date: string, category_id: int|string, amount: float|int|string, recipient: string, description: string, receipt?: string|null, request_document?: string|null}  $data
     */
    public static function updateExpense(PettyCashExpense $expense, array $data): PettyCashExpense
    {
        return DB::transaction(function () use ($expense, $data): PettyCashExpense {
            self::lockLedger();

            $amount = round((float) $data['amount'], 2);
            $date = Carbon::parse($data['date']);
            $category = PettyCashCategory::query()->findOrFail($data['category_id']);

            self::assertAmount($amount);
            self::assertDate($date);
            self::assertCategory($category, (int) $expense->category_id);
            self::assertBalance($amount, (float) $expense->amount);

            $expense->forceFill([
                'date' => $date->toDateString(),
                'category_id' => $category->getKey(),
                'amount' => $amount,
                'recipient' => trim((string) $data['recipient']),
                'description' => trim((string) $data['description']),
                'receipt' => $data['receipt'] ?? null,
                'request_document' => $data['request_document'] ?? null,
            ])->save();

            return $expense->refresh();
        });
    }

    public static function deleteExpense(PettyCashExpense $expense, User $actor, string $reason): void
    {
        DB::transaction(function () use ($expense, $actor, $reason): void {
            DeletedPettyCashExpense::query()->create([
                'original_id' => (string) $expense->getKey(),
                'expense_number' => $expense->expense_number,
                'date' => $expense->date,
                'category_id' => $expense->category_id,
                'amount' => $expense->amount,
                'recipient' => $expense->recipient,
                'description' => $expense->description,
                'receipt' => $expense->receipt,
                'request_document' => $expense->request_document,
                'user_id' => $expense->user_id,
                'deleted_by' => $actor->getKey(),
                'deletion_reason' => trim($reason),
                'deleted_at' => now(),
            ]);

            $expense->forceFill(['expense_number' => 'DELETED-'.$expense->getKey().'-'.now()->format('YmdHis')])->save();
            $expense->delete();
        });
    }

    public static function nextDepositNumber(CarbonInterface $date): string
    {
        $date = Carbon::parse($date);
        $used = PettyCashDeposit::query()
            ->withTrashed()
            ->whereDate('date', $date->toDateString())
            ->whereNotNull('deposit_number')
            ->pluck('deposit_number')
            ->all();

        return self::nextNumber('PKM', $date, $used);
    }

    public static function nextExpenseNumber(CarbonInterface $date): string
    {
        $date = Carbon::parse($date);
        $used = PettyCashExpense::query()
            ->withTrashed()
            ->whereDate('date', $date->toDateString())
            ->whereNotNull('expense_number')
            ->pluck('expense_number')
            ->all();

        return self::nextNumber('PKK', $date, $used);
    }

    private static function lockLedger(): void
    {
        PettyCashDeposit::query()->lockForUpdate()->get(['id', 'amount']);
        PettyCashExpense::query()->lockForUpdate()->get(['id', 'amount']);
    }

    private static function assertAmount(float $amount): void
    {
        if ($amount <= 0) {
            throw ValidationException::withMessages(['amount' => 'Nominal harus lebih besar dari nol.']);
        }
    }

    private static function assertDate(CarbonInterface $date): void
    {
        if ($date->isAfter(today())) {
            throw ValidationException::withMessages(['date' => 'Tanggal tidak boleh melewati hari ini.']);
        }
    }

    private static function assertCategory(PettyCashCategory $category, ?int $currentCategoryId = null): void
    {
        if (! $category->is_active && (int) $category->getKey() !== $currentCategoryId) {
            throw ValidationException::withMessages(['category_id' => 'Kategori kas kecil tidak aktif.']);
        }
    }

    private static function assertBalance(float $amount, float $availableFromEditedExpense = 0): void
    {
        $available = self::balance() + $availableFromEditedExpense;

        if ($amount > $available) {
            throw ValidationException::withMessages([
                'amount' => 'Saldo kas kecil tidak mencukupi. Sisa saldo Rp '.number_format($available, 0, ',', '.').'.',
            ]);
        }
    }

    private static function nullableText(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        return $value === '' ? null : $value;
    }

    /**
     * @param  array<int, string>  $used
     */
    private static function nextNumber(string $prefix, Carbon $date, array $used): string
    {
        $sequence = 1;

        do {
            $number = $prefix.'-'.$date->format('Ymd').'-'.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
            $sequence++;
        } while (in_array($number, $used, true));

        return $number;
    }
}

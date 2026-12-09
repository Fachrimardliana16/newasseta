<?php

namespace App\Services\Fuel;

use App\Models\DeletedFuelTransaction;
use App\Models\Fuel;
use App\Models\FuelBalance;
use App\Models\FuelTransaction;
use App\Models\FuelType;
use App\Models\FuelVehicle;
use App\Models\User;
use App\Services\LowBalanceNotifier;
use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

final class FuelLedgerService
{
    /**
     * The active balance row that holds the current funds for a fuel type.
     */
    public static function latestBalance(int $fuelTypeId): ?FuelBalance
    {
        return FuelBalance::query()
            ->where('fuel_type_id', $fuelTypeId)
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Rebuild every remaining balance for one fuel type from deposits and usage.
     * This keeps corrections and deletions consistent instead of drifting.
     */
    public static function recalculate(int $fuelTypeId): void
    {
        $running = 0.0;

        $balances = FuelBalance::query()
            ->where('fuel_type_id', $fuelTypeId)
            ->orderBy('date')
            ->orderBy('id')
            ->get();

        foreach ($balances as $balance) {
            $running += (float) $balance->deposit_amount;
            $spent = (float) FuelTransaction::query()
                ->where('balance_id', $balance->getKey())
                ->sum('amount');

            $running = round($running - $spent, 2);
            $balance->forceFill(['remaining_balance' => $running])->saveQuietly();
        }
    }

    /**
     * @param  array{fuel_type_id: int|string, date: string, deposit_amount: float|int|string}  $data
     */
    public static function createDeposit(array $data, User $actor): FuelBalance
    {
        return DB::transaction(function () use ($data, $actor): FuelBalance {
            $fuelType = FuelType::query()->lockForUpdate()->findOrFail($data['fuel_type_id']);
            $last = self::latestBalance($fuelType->getKey());
            $lastRemaining = (float) ($last?->remaining_balance ?? 0);
            $amount = round((float) $data['deposit_amount'], 2);
            $capacity = self::depositCapacity($fuelType, $lastRemaining);
            $date = Carbon::parse($data['date']);

            if ($amount <= 0) {
                throw ValidationException::withMessages(['deposit_amount' => 'Jumlah deposit harus lebih besar dari nol.']);
            }

            if ($date->isAfter(today())) {
                throw ValidationException::withMessages(['date' => 'Tanggal deposit tidak boleh melewati hari ini.']);
            }

            if ((float) $fuelType->max_deposit > 0 && $amount > (float) $capacity) {
                throw ValidationException::withMessages([
                    'deposit_amount' => 'Deposit melebihi kapasitas. Maksimal yang bisa ditambahkan Rp '.number_format((float) $capacity, 0, ',', '.').'.',
                ]);
            }

            $balance = FuelBalance::query()->create([
                'user_id' => $actor->getKey(),
                'fuel_type_id' => $fuelType->getKey(),
                'date' => Carbon::parse($data['date'])->toDateString(),
                'deposit_amount' => $amount,
                'remaining_balance' => $lastRemaining + $amount,
            ]);

            self::recalculate($fuelType->getKey());

            return $balance->refresh();
        });
    }

    /**
     * @param  array{date: string, deposit_amount: float|int|string}  $data
     */
    public static function updateDeposit(FuelBalance $balance, array $data): FuelBalance
    {
        return DB::transaction(function () use ($balance, $data): FuelBalance {
            $fuelType = FuelType::query()->lockForUpdate()->findOrFail($balance->fuel_type_id);
            $amount = round((float) $data['deposit_amount'], 2);
            $date = Carbon::parse($data['date']);

            if ($amount <= 0) {
                throw ValidationException::withMessages(['deposit_amount' => 'Jumlah deposit harus lebih besar dari nol.']);
            }

            if ($date->isAfter(today())) {
                throw ValidationException::withMessages(['date' => 'Tanggal deposit tidak boleh melewati hari ini.']);
            }

            $balance->forceFill([
                'date' => $date->toDateString(),
                'deposit_amount' => $amount,
            ])->save();

            self::recalculate($fuelType->getKey());
            self::assertLedgerIsValid($fuelType);
            self::assertCapacity($fuelType);

            return $balance->refresh();
        });
    }

    /**
     * @param  array{fuel_type_id: int|string, fuel_id: int|string, fuel_vehicle_id: int|string, usage_date: string, amount: float|int|string, usage_description: string, fuel_receipt?: string|null, invoice?: string|null}  $data
     */
    public static function createTransaction(array $data, User $actor): FuelTransaction
    {
        $transaction = DB::transaction(function () use ($data, $actor): FuelTransaction {
            $fuelType = FuelType::query()->lockForUpdate()->findOrFail($data['fuel_type_id']);
            $balance = self::latestBalance($fuelType->getKey());

            if (! $balance) {
                throw ValidationException::withMessages([
                    'form.fuel_type_id' => 'Belum ada saldo untuk jenis BBM ini. Tambahkan deposit terlebih dahulu.',
                ]);
            }

            $fuel = Fuel::query()->findOrFail($data['fuel_id']);
            $vehicle = FuelVehicle::query()->findOrFail($data['fuel_vehicle_id']);

            if ((int) $fuel->fuel_type_id !== (int) $fuelType->getKey()) {
                throw ValidationException::withMessages(['form.fuel_id' => 'Produk BBM tidak sesuai dengan jenis BBM.']);
            }

            if ($vehicle->fuel_type_id && (int) $vehicle->fuel_type_id !== (int) $fuelType->getKey()) {
                throw ValidationException::withMessages(['form.fuel_vehicle_id' => 'Kendaraan ini tidak terdaftar untuk jenis BBM yang dipilih.']);
            }

            $amount = round((float) $data['amount'], 2);
            $price = (float) $fuel->price;
            $available = (float) $balance->remaining_balance;
            $usageDate = Carbon::parse($data['usage_date']);

            if ($usageDate->isAfter(today())) {
                throw ValidationException::withMessages(['usage_date' => 'Tanggal penggunaan tidak boleh melewati hari ini.']);
            }

            if ($price <= 0) {
                throw ValidationException::withMessages(['form.fuel_id' => 'Harga BBM belum diatur pada master produk.']);
            }

            if ($amount <= 0) {
                throw ValidationException::withMessages(['form.amount' => 'Jumlah penggunaan harus lebih besar dari nol.']);
            }

            if ($amount > $available) {
                throw ValidationException::withMessages([
                    'form.amount' => 'Saldo tidak mencukupi. Sisa saldo Rp '.number_format($available, 0, ',', '.').'.',
                ]);
            }

            $transaction = FuelTransaction::query()->create([
                'user_id' => $actor->getKey(),
                'transaction_number' => self::nextTransactionNumber(),
                'fuel_vehicle_id' => $vehicle->getKey(),
                'fuel_vehicle_type_id' => $vehicle->vehicle_type_id,
                'license_plate' => $vehicle->license_plate,
                'owner' => $vehicle->owner,
                'usage_date' => Carbon::parse($data['usage_date'])->toDateString(),
                'fuel_id' => $fuel->getKey(),
                'fuel_type_id' => $fuelType->getKey(),
                'amount' => $amount,
                'volume' => round($amount / $price, 2),
                'status' => FuelTransaction::STATUS_BON,
                'usage_description' => trim((string) $data['usage_description']),
                'fuel_receipt' => null,
                'invoice' => null,
                'balance_id' => $balance->getKey(),
            ]);

            self::recalculate($fuelType->getKey());
            self::assertLedgerIsValid($fuelType);

            return $transaction->refresh();
        });

        app(LowBalanceNotifier::class)->checkFuel($transaction->fuel_type_id);

        return $transaction;
    }

    /**
     * @param  array{fuel_type_id: int|string, fuel_id: int|string, fuel_vehicle_id: int|string, usage_date: string, amount: float|int|string, usage_description: string, fuel_receipt?: string|null, invoice?: string|null}  $data
     */
    public static function updateTransaction(FuelTransaction $transaction, array $data): FuelTransaction
    {
        $updated = DB::transaction(function () use ($transaction, $data): FuelTransaction {
            $locked = FuelTransaction::query()->lockForUpdate()->findOrFail($transaction->getKey());

            if (! $locked->isBon()) {
                throw ValidationException::withMessages([
                    'transaction' => 'Transaksi yang sudah diverifikasi tidak dapat diubah.',
                ]);
            }

            $oldFuelTypeId = (int) $locked->fuel_type_id;
            $fuelType = FuelType::query()->lockForUpdate()->findOrFail($data['fuel_type_id']);
            $fuel = Fuel::query()->findOrFail($data['fuel_id']);
            $vehicle = FuelVehicle::query()->findOrFail($data['fuel_vehicle_id']);

            if ((int) $fuel->fuel_type_id !== (int) $fuelType->getKey()) {
                throw ValidationException::withMessages(['form.fuel_id' => 'Produk BBM tidak sesuai dengan jenis BBM.']);
            }

            if ($vehicle->fuel_type_id && (int) $vehicle->fuel_type_id !== (int) $fuelType->getKey()) {
                throw ValidationException::withMessages(['form.fuel_vehicle_id' => 'Kendaraan ini tidak terdaftar untuk jenis BBM yang dipilih.']);
            }

            $amount = round((float) $data['amount'], 2);
            $price = (float) $fuel->price;
            $usageDate = Carbon::parse($data['usage_date']);

            if ($usageDate->isAfter(today())) {
                throw ValidationException::withMessages(['usage_date' => 'Tanggal penggunaan tidak boleh melewati hari ini.']);
            }

            if ($price <= 0) {
                throw ValidationException::withMessages(['form.fuel_id' => 'Harga BBM belum diatur pada master produk.']);
            }

            if ($amount <= 0) {
                throw ValidationException::withMessages(['form.amount' => 'Jumlah penggunaan harus lebih besar dari nol.']);
            }

            $balanceId = $oldFuelTypeId === (int) $fuelType->getKey()
                ? $locked->balance_id
                : self::latestBalance($fuelType->getKey())?->getKey();

            if (! $balanceId) {
                throw ValidationException::withMessages([
                    'form.fuel_type_id' => 'Belum ada saldo untuk jenis BBM ini. Tambahkan deposit terlebih dahulu.',
                ]);
            }

            $locked->forceFill([
                'fuel_vehicle_id' => $vehicle->getKey(),
                'fuel_vehicle_type_id' => $vehicle->vehicle_type_id,
                'license_plate' => $vehicle->license_plate,
                'owner' => $vehicle->owner,
                'usage_date' => Carbon::parse($data['usage_date'])->toDateString(),
                'fuel_id' => $fuel->getKey(),
                'fuel_type_id' => $fuelType->getKey(),
                'amount' => $amount,
                'volume' => round($amount / $price, 2),
                'usage_description' => trim((string) $data['usage_description']),
                'balance_id' => $balanceId,
            ])->save();

            self::recalculate($oldFuelTypeId);

            if ($oldFuelTypeId !== (int) $fuelType->getKey()) {
                self::recalculate($fuelType->getKey());
            }

            self::assertLedgerIsValid($fuelType);

            return $locked->refresh();
        });

        app(LowBalanceNotifier::class)->checkFuel($updated->fuel_type_id);

        return $updated;
    }

    /**
     * @param  array{spj_receipt: string, spj_request_document: string, verification_note?: string|null}  $data
     */
    public static function verifyTransaction(FuelTransaction $transaction, array $data, User $actor): FuelTransaction
    {
        return DB::transaction(function () use ($transaction, $data, $actor): FuelTransaction {
            $locked = FuelTransaction::query()->lockForUpdate()->findOrFail($transaction->getKey());

            if (! Storage::disk('local')->exists($data['spj_receipt']) || ! Storage::disk('local')->exists($data['spj_request_document'])) {
                throw ValidationException::withMessages([
                    'transaction' => 'Berkas SPJ tidak ditemukan. Silakan unggah ulang.',
                ]);
            }

            if (! $locked->isBon()) {
                throw ValidationException::withMessages([
                    'transaction' => 'Transaksi ini sudah diverifikasi.',
                ]);
            }

            $locked->forceFill([
                'status' => FuelTransaction::STATUS_SELESAI,
                'verified_by' => $actor->getKey(),
                'verified_at' => now(),
                'verification_note' => trim((string) ($data['verification_note'] ?? '')) ?: null,
                'spj_receipt' => $data['spj_receipt'],
                'spj_request_document' => $data['spj_request_document'],
            ])->save();

            return $locked->refresh();
        });
    }

    public static function deleteTransaction(FuelTransaction $transaction, User $actor, string $reason): void
    {
        DB::transaction(function () use ($transaction, $actor, $reason): void {
            $fuelTypeId = (int) $transaction->fuel_type_id;

            DeletedFuelTransaction::query()->create([
                'original_id' => (string) $transaction->getKey(),
                'transaction_number' => $transaction->transaction_number,
                'user_id' => $transaction->user_id,
                'fuel_vehicle_id' => $transaction->fuel_vehicle_id,
                'fuel_vehicle_type_id' => $transaction->fuel_vehicle_type_id,
                'license_plate' => $transaction->license_plate,
                'owner' => $transaction->owner,
                'usage_date' => $transaction->usage_date,
                'status' => $transaction->status,
                'verified_at' => $transaction->verified_at,
                'spj_receipt' => $transaction->spj_receipt,
                'spj_request_document' => $transaction->spj_request_document,
                'fuel_id' => $transaction->fuel_id,
                'fuel_type_id' => $transaction->fuel_type_id,
                'amount' => $transaction->amount,
                'volume' => $transaction->volume,
                'usage_description' => $transaction->usage_description,
                'fuel_receipt' => $transaction->fuel_receipt,
                'invoice' => $transaction->invoice,
                'balance_id' => $transaction->balance_id,
                'deleted_by' => $actor->getKey(),
                'deletion_reason' => trim($reason),
                'deleted_at' => now(),
            ]);

            $transaction->forceFill(['transaction_number' => null])->save();
            $transaction->delete();

            self::recalculate($fuelTypeId);
        });
    }

    public static function deleteDeposit(FuelBalance $balance): void
    {
        DB::transaction(function () use ($balance): void {
            if ($balance->transactions()->exists()) {
                throw ValidationException::withMessages([
                    'deposit' => 'Deposit tidak bisa dihapus karena sudah dipakai oleh transaksi.',
                ]);
            }

            $fuelTypeId = (int) $balance->fuel_type_id;
            $fuelType = FuelType::query()->findOrFail($fuelTypeId);
            $balance->delete();
            self::recalculate($fuelTypeId);
            self::assertLedgerIsValid($fuelType);
        });
    }

    /**
     * Remaining deposit capacity. A max_deposit of zero or less means the
     * fuel type is unlimited, so there is no capacity figure.
     */
    public static function depositCapacity(FuelType $fuelType, ?float $lastRemaining = null): ?float
    {
        $max = (float) $fuelType->max_deposit;

        if ($max <= 0) {
            return null;
        }

        return max(0, round($max - ($lastRemaining ?? (float) (self::latestBalance($fuelType->getKey())?->remaining_balance ?? 0)), 2));
    }

    public static function nextTransactionNumber(?CarbonInterface $date = null): string
    {
        $date = $date ? Carbon::parse($date) : now();
        $year = (int) $date->year;
        $month = (int) $date->month;
        $roman = ['I', 'II', 'III', 'IV', 'V', 'VI', 'VII', 'VIII', 'IX', 'X', 'XI', 'XII'][$month - 1];

        $used = FuelTransaction::query()
            ->withTrashed()
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->whereNotNull('transaction_number')
            ->pluck('transaction_number')
            ->all();

        $sequence = 1;

        do {
            $number = sprintf('%03d/KRT-BBM/%s/%d', $sequence, $roman, $year);
            $sequence++;
        } while (in_array($number, $used, true));

        return $number;
    }

    private static function assertLedgerIsValid(FuelType $fuelType): void
    {
        $negative = FuelBalance::query()
            ->where('fuel_type_id', $fuelType->getKey())
            ->where('remaining_balance', '<', 0)
            ->exists();

        if ($negative) {
            throw ValidationException::withMessages([
                'form.amount' => 'Perubahan ini membuat saldo BBM menjadi negatif. Periksa kembali nominal atau deposit.',
            ]);
        }
    }

    private static function assertCapacity(FuelType $fuelType): void
    {
        $max = (float) $fuelType->max_deposit;

        if ($max <= 0) {
            return;
        }

        $latest = self::latestBalance($fuelType->getKey());

        if ($latest && (float) $latest->remaining_balance > $max) {
            throw ValidationException::withMessages([
                'deposit_amount' => 'Saldo akhir melebihi batas maksimal deposit Rp '.number_format($max, 0, ',', '.').'.',
            ]);
        }
    }
}

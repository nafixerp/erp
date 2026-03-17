<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use App\Models\RateHistory;

class GeneralSettingsService
{
    // ========== Integer Settings (generali) ==========

    public function getInt(string $key, int $default = 0): int
    {
        $row = DB::table('generali')->where('key', $key)->first();
        return $row ? (int) $row->value : $default;
    }

    public function setInt(string $key, int $value, ?string $description = null): void
    {
        DB::table('generali')->updateOrInsert(
            ['key' => $key],
            array_filter(['value' => $value, 'description' => $description], fn($v) => $v !== null)
        );
    }

    public function incrementInt(string $key): int
    {
        return DB::transaction(function () use ($key) {
            $row = DB::table('generali')->lockForUpdate()->where('key', $key)->first();
            $newVal = $row ? (int) $row->value + 1 : 1;
            DB::table('generali')->updateOrInsert(['key' => $key], ['value' => $newVal]);
            return $newVal;
        });
    }

    // ========== Decimal Settings (generald) ==========

    public function getDecimal(string $key, float $default = 0): float
    {
        $row = DB::table('generald')->where('key', $key)->first();
        return $row ? (float) $row->value : $default;
    }

    public function setDecimal(string $key, float $value, ?string $description = null): void
    {
        DB::table('generald')->updateOrInsert(
            ['key' => $key],
            array_filter(['value' => $value, 'description' => $description], fn($v) => $v !== null)
        );
    }

    // ========== String Settings (generals) ==========

    public function getString(string $key, string $default = ''): string
    {
        $row = DB::table('generals')->where('key', $key)->first();
        return $row ? (string) $row->value : $default;
    }

    public function setString(string $key, string $value, ?string $description = null): void
    {
        DB::table('generals')->updateOrInsert(
            ['key' => $key],
            array_filter(['value' => $value, 'description' => $description], fn($v) => $v !== null)
        );
    }

    // ========== Rate Management ==========

    public function getRate(string $rateType): float
    {
        return $this->getDecimal($rateType);
    }

    public function setRate(string $rateType, float $rate, ?int $createdBy = null): void
    {
        $this->setDecimal($rateType, $rate);

        RateHistory::create([
            'rate_type' => $rateType,
            'rate' => $rate,
            'date' => now()->toDateString(),
            'time' => now()->toTimeString(),
            'created_by' => $createdBy ?? auth()->id(),
        ]);
    }

    public function getAllRates(): array
    {
        $rateKeys = ['GRATE', 'SRATE', 'PGRATE', 'BULRATE', 'THRATE', 'PRATE', 'JRATE', 'OGRATE', 'OSRATE'];
        $rates = [];
        foreach ($rateKeys as $key) {
            $rates[$key] = $this->getDecimal($key);
        }
        return $rates;
    }

    // ========== Bill Numbering ==========

    public function getNextBillNo(string $counterKey, ?string $prefix = null): string
    {
        $num = $this->incrementInt($counterKey);
        $pfx = $prefix ?? $this->getString($counterKey . '_PREFIX', '');
        return $pfx . str_pad($num, 6, '0', STR_PAD_LEFT);
    }

    // ========== Initialization ==========

    public function initializeDefaults(): void
    {
        $integers = [
            'PURCHASEB' => 0, 'SALESB' => 0, 'SERIALNO' => 0,
            'VCHNOJB' => 0, 'VCHNOJE' => 0, 'SALESRETB' => 0,
            'PURCHASERETB' => 0, 'COLLECTIONB' => 0, 'PAYMENTB' => 0,
        ];
        foreach ($integers as $key => $val) {
            if (!DB::table('generali')->where('key', $key)->exists()) {
                DB::table('generali')->insert(['key' => $key, 'value' => $val]);
            }
        }

        $decimals = [
            'GRATE' => 0, 'SRATE' => 0, 'PGRATE' => 0, 'BULRATE' => 0,
            'THRATE' => 0, 'PRATE' => 0, 'JRATE' => 0, 'OGRATE' => 0, 'OSRATE' => 0,
        ];
        foreach ($decimals as $key => $val) {
            if (!DB::table('generald')->where('key', $key)->exists()) {
                DB::table('generald')->insert(['key' => $key, 'value' => $val]);
            }
        }

        $strings = [
            'SBPREF' => 'INV-', 'PBPREF' => 'PUR-', 'SRBPREF' => 'SRN-',
            'PRBPREF' => 'PRN-', 'COLPREF' => 'RCT-', 'PAYPREF' => 'PAY-',
        ];
        foreach ($strings as $key => $val) {
            if (!DB::table('generals')->where('key', $key)->exists()) {
                DB::table('generals')->insert(['key' => $key, 'value' => $val]);
            }
        }
    }
}

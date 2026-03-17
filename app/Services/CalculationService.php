<?php

namespace App\Services;

use App\Models\MCTable;
use App\Models\WastageTable;
use App\Models\PartyMCTable;
use Illuminate\Support\Facades\DB;

class CalculationService
{
    /**
     * Calculate a sale line item (weight-based or qty-based).
     */
    public function calculateSaleItem(array $data): array
    {
        $grossWeight = (float) ($data['gross_weight'] ?? 0);
        $stoneWeight = (float) ($data['stone_weight'] ?? 0);
        $stoneAmount = (float) ($data['stone_amount'] ?? 0);
        $rate = (float) ($data['rate'] ?? 0);
        $touch = (float) ($data['touch'] ?? 0);
        $wastageRate = (float) ($data['wastage_rate'] ?? 0);
        $vaPerc = (float) ($data['va_percent'] ?? 0);
        $mc = (float) ($data['mc'] ?? 0);
        $mcPerGm = (float) ($data['mc_per_gm'] ?? 0);
        $isWeightBased = (bool) ($data['is_weight_based'] ?? false);
        $quantity = (float) ($data['quantity'] ?? 1);
        $lessPercent = (float) ($data['less_percent'] ?? 0);

        $netWeight = $grossWeight - $stoneWeight;
        $lessWeight = $lessPercent > 0 ? ($netWeight * $lessPercent / 100) : 0;
        $netWeight -= $lessWeight;

        // Wastage calculation
        $wastageWeight = $wastageRate > 0 ? ($netWeight * $wastageRate / 100) : 0;
        $netWeightFinal = $netWeight + $wastageWeight;

        // Making charge calculation
        $mcAmount = 0;
        if ($vaPerc > 0) {
            $mcAmount = round($netWeight * $rate * $vaPerc / 100, 2);
        } elseif ($mcPerGm > 0) {
            $mcAmount = round($mcPerGm * $netWeight, 2);
        } else {
            $mcAmount = $mc;
        }

        // Amount calculation
        $amount = $isWeightBased
            ? round($netWeightFinal * $rate, 2)
            : round($quantity * $rate, 2);

        $total = $amount + $stoneAmount + $mcAmount;

        return [
            'gross_weight' => $grossWeight,
            'stone_weight' => $stoneWeight,
            'stone_amount' => $stoneAmount,
            'net_weight' => round($netWeight, 3),
            'wastage_rate' => $wastageRate,
            'wastage_weight' => round($wastageWeight, 3),
            'less_percent' => $lessPercent,
            'less_weight' => round($lessWeight, 3),
            'mc_amount' => $mcAmount,
            'va_percent' => $vaPerc,
            'amount' => $amount,
            'total' => round($total, 2),
            'is_weight_based' => $isWeightBased,
        ];
    }

    /**
     * Calculate a purchase line item (GoldApp PB pattern).
     */
    public function calculatePurchaseItem(array $data): array
    {
        $grossWeight = (float) ($data['gross_weight'] ?? 0);
        $stoneWeight = (float) ($data['stone_weight'] ?? 0);
        $stonePrice = (float) ($data['stone_price'] ?? 0);
        $rate = (float) ($data['rate'] ?? 0);
        $touch = (float) ($data['touch'] ?? 0);
        $lessPerc = (float) ($data['less_percent'] ?? 0);
        $mud = (float) ($data['mud_weight'] ?? 0);
        $mc = (float) ($data['mc'] ?? 0);
        $isWeightBased = (bool) ($data['is_weight_based'] ?? false);
        $quantity = (float) ($data['quantity'] ?? 1);

        // Less weight: touch-based or percentage-based
        $lessWeight = 0;
        if ($touch > 0) {
            $lessWeight = round($grossWeight * (100 - $touch) / 100, 3);
        } elseif ($lessPerc > 0) {
            $lessWeight = round($grossWeight * $lessPerc / 100, 3);
        }

        $netWeight = $grossWeight - $stoneWeight - $lessWeight - $mud;
        if ($netWeight < 0) $netWeight = 0;

        $amount = $isWeightBased
            ? round($netWeight * $rate, 2)
            : round($quantity * $rate, 2);

        $total = $amount + $stonePrice + $mc;

        return [
            'gross_weight' => $grossWeight,
            'stone_weight' => $stoneWeight,
            'stone_price' => $stonePrice,
            'net_weight' => round($netWeight, 3),
            'touch' => $touch,
            'less_percent' => $lessPerc,
            'less_weight' => round($lessWeight, 3),
            'mud_weight' => $mud,
            'mc_amount' => $mc,
            'amount' => $amount,
            'total' => round($total, 2),
            'is_weight_based' => $isWeightBased,
        ];
    }

    /**
     * Calculate sale bill balance (GoldApp balcalc pattern).
     */
    public function calculateBillBalance(array $data): array
    {
        $billTotal = (float) ($data['bill_total'] ?? 0);
        $discount = (float) ($data['discount'] ?? 0);
        $exchange = (float) ($data['exchange_amount'] ?? 0);
        $hmc = (float) ($data['hmc'] ?? 0);
        $tax = (float) ($data['tax'] ?? 0);
        $cess = (float) ($data['cess'] ?? 0);
        $tcsPerc = (float) ($data['tcs_perc'] ?? 0);
        $others = (float) ($data['others'] ?? 0);
        $paidAmount = (float) ($data['paid_amount'] ?? 0);
        $ob = (float) ($data['ob'] ?? 0);
        $taxExternal = (bool) ($data['tax_external'] ?? false);
        $taxDeduct = (bool) ($data['tax_deduct'] ?? false);

        $nettot = $billTotal - $discount - $exchange + $hmc;

        if ($taxExternal) {
            $tax = 0;
            $cess = 0;
        }

        if ($taxDeduct) {
            $nettot -= ($tax + $cess);
        } else {
            $nettot += ($tax + $cess);
        }

        $tcsAmount = round($nettot * $tcsPerc / 100);
        $nettot += $tcsAmount;

        $balance = $nettot + $others - $paidAmount;
        $cb = $ob + $balance;

        return [
            'net_total' => round($nettot, 2),
            'tcs_amount' => $tcsAmount,
            'balance' => round($balance, 2),
            'closing_balance' => round($cb, 2),
        ];
    }

    /**
     * Find MC from mc_table by weight range.
     */
    public function findMCForItem(string $itemCode, float $weight, ?string $purityCode = null): ?array
    {
        $mc = MCTable::findForWeight($itemCode, $weight, $purityCode);
        return $mc ? $mc->toArray() : null;
    }

    /**
     * Find wastage from wastage_table by weight range.
     */
    public function findWastageForItem(string $itemCode, float $weight, ?string $purityCode = null): ?array
    {
        $w = WastageTable::findForWeight($itemCode, $weight, $purityCode);
        return $w ? $w->toArray() : null;
    }

    /**
     * Find party-specific MC.
     */
    public function findPartyMC(string $partyCode, string $itemCode, ?string $model = null): ?array
    {
        $q = PartyMCTable::where('party_code', $partyCode)->where('item_code', $itemCode);
        if ($model) $q->where('model', $model);
        $row = $q->first();
        return $row ? $row->toArray() : null;
    }
}

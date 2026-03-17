<?php

namespace App\Services;

use App\Models\Company;
use App\Models\TaxGroup;

class TaxService
{
    /**
     * Calculate tax for a line item.
     *
     * @param float $taxableAmount
     * @param int|null $taxGroupId
     * @param bool $isInterstate
     * @return array
     */
    public function calculateTax(float $taxableAmount, ?int $taxGroupId, bool $isInterstate = false): array
    {
        $result = [
            'taxable_amount' => round($taxableAmount, 2),
            'sgst_rate' => 0,
            'sgst_amount' => 0,
            'cgst_rate' => 0,
            'cgst_amount' => 0,
            'igst_rate' => 0,
            'igst_amount' => 0,
            'cess_rate' => 0,
            'cess_amount' => 0,
            'total_tax' => 0,
            'total_with_tax' => round($taxableAmount, 2),
        ];

        if (!$taxGroupId) return $result;

        $taxGroup = TaxGroup::find($taxGroupId);
        if (!$taxGroup || !$taxGroup->active) return $result;

        if ($isInterstate) {
            // IGST for interstate
            $result['igst_rate'] = $taxGroup->igst_rate;
            $result['igst_amount'] = round($taxableAmount * $taxGroup->igst_rate / 100, 2);
        } else {
            // SGST + CGST for intrastate
            $result['sgst_rate'] = $taxGroup->sgst_rate;
            $result['sgst_amount'] = round($taxableAmount * $taxGroup->sgst_rate / 100, 2);
            $result['cgst_rate'] = $taxGroup->cgst_rate;
            $result['cgst_amount'] = round($taxableAmount * $taxGroup->cgst_rate / 100, 2);
        }

        // Cess
        if ($taxGroup->cess_rate > 0) {
            $result['cess_rate'] = $taxGroup->cess_rate;
            $result['cess_amount'] = round($taxableAmount * $taxGroup->cess_rate / 100, 2);
        }

        $result['total_tax'] = $result['sgst_amount'] + $result['cgst_amount'] + $result['igst_amount'] + $result['cess_amount'];
        $result['total_with_tax'] = round($taxableAmount + $result['total_tax'], 2);

        return $result;
    }

    /**
     * Determine if a transaction is interstate based on client state vs company state.
     */
    public function isInterstate(?string $clientStateCode): bool
    {
        $company = Company::first();
        if (!$company || !$clientStateCode) return false;

        return strtoupper($company->statecode) !== strtoupper($clientStateCode);
    }

    /**
     * Calculate TCS (Tax Collected at Source).
     */
    public function calculateTCS(float $amount, ?float $tcsPercent = null): float
    {
        if ($tcsPercent === null) {
            $company = Company::first();
            $tcsPercent = $company?->tcsperc ?? 0;
        }

        return round($amount * $tcsPercent / 100, 2);
    }

    /**
     * Calculate line item amounts (rate * qty - discount + tax).
     */
    public function calculateLineItem(
        float $quantity,
        float $rate,
        float $discountPct,
        ?int $taxGroupId,
        bool $isInterstate = false
    ): array {
        $amount = round($quantity * $rate, 2);
        $discountAmount = round($amount * $discountPct / 100, 2);
        $taxableAmount = $amount - $discountAmount;

        $tax = $this->calculateTax($taxableAmount, $taxGroupId, $isInterstate);

        return array_merge($tax, [
            'quantity' => $quantity,
            'rate' => $rate,
            'amount' => $amount,
            'discount_pct' => $discountPct,
            'discount_amount' => $discountAmount,
        ]);
    }

    /**
     * Round off total amount.
     */
    public function roundOff(float $amount): array
    {
        $rounded = round($amount);
        $roundOff = round($rounded - $amount, 2);

        return [
            'rounded_amount' => $rounded,
            'round_off' => $roundOff,
        ];
    }
}

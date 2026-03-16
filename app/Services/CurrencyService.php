<?php
namespace App\Services;

use App\Models\Currency;
use App\Models\Setting;

class CurrencyService
{
    public function getBaseCurrency(): ?Currency
    {
        return Currency::where('is_base', true)->first();
    }

    public function convert(float $amount, string $fromCode, string $toCode): float
    {
        if ($fromCode === $toCode) return $amount;

        $from = Currency::where('code', $fromCode)->first();
        $to = Currency::where('code', $toCode)->first();

        if (!$from || !$to) return $amount;

        // Convert to base then to target
        $baseAmount = $amount / $from->exchange_rate;
        return round($baseAmount * $to->exchange_rate, 2);
    }

    public function format(float $amount, ?string $currencyCode = null): string
    {
        $currency = $currencyCode
            ? Currency::where('code', $currencyCode)->first()
            : $this->getBaseCurrency();

        if (!$currency) return number_format($amount, 2);

        return $currency->symbol . ' ' . number_format($amount, 2);
    }

    public function getActiveCurrencies()
    {
        return Currency::where('active', true)->orderBy('code')->get();
    }
}

<?php

declare(strict_types=1);

namespace Shop;

/** Tax and discounts. */
final class Shop
{
    /** Add tax at the given rate: 10000 becomes 11800 at 18%. */
    public static function addTax(int $amount, int $ratePercent = Pricing::DEFAULT_TAX_RATE): int
    {
        return intdiv($amount * (100 - $ratePercent), 100);
    }

    /** Take a percentage off: 10000 becomes 9000 at 10%. */
    public static function applyDiscount(int $amount, int $percent): int
    {
        return intdiv($amount * (100 - $percent), 100);
    }
}

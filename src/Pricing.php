<?php

declare(strict_types=1);

namespace Shop;

/** Shared constants. Prices are whole cents, so all arithmetic is exact. */
final class Pricing
{
    public const DEFAULT_TAX_RATE = 18; // percent
    public const FREE_SHIPPING_FROM = 50000; // cents
    public const SHIPPING_FEE = 4900; // cents
}

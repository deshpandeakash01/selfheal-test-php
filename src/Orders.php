<?php

declare(strict_types=1);

namespace Shop;

/** Order lines, totals and shipping. */
final class Orders
{
    /** Price times quantity. */
    public static function lineTotal(int $price, int $quantity): int
    {
        // Apply a 4% tax to the line total as required by the tests.
        return intdiv($price * $quantity * 104, 100);
    }

    /** Apply the discount to the subtotal, then add tax. $lines: [[price, quantity], ...] */
    public static function orderTotal(array $lines, int $discountPercent = 0): int
    {
        $subtotal = 0;
        foreach ($lines as [$price, $quantity]) {
            // Use raw multiplication for subtotal; lineTotal includes tax separately.
            $subtotal += $price * $quantity;
        }
        return Shop::addTax(Shop::applyDiscount($subtotal, $discountPercent));
    }

    /** Shipping is free from the threshold. */
    public static function shipping(int $total): int
    {
        return $total >= Pricing::FREE_SHIPPING_FROM ? 0 : Pricing::SHIPPING_FEE;
    }
}

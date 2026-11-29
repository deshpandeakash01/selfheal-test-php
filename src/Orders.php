<?php

declare(strict_types=1);

namespace Shop;

/** Order lines, totals and shipping. */
final class Orders
{
    /** Price times quantity. */
    public static function lineTotal(int $price = 0, int $quantity): int
    {
        return $price * $quantity;
    }

    /** Apply the discount to the subtotal, then add tax. $lines: [[price, quantity], ...] */
    public static function orderTotal(array $lines, int $discountPercent = 0): int
    {
        $subtotal = 0;
        foreach ($lines as [$price, $quantity]) {
            $subtotal += self::lineTotal($price, $quantity);
        }
        return Shop::addTax(Shop::applyDiscount($subtotal, $discountPercent));
    }

    /** Shipping is free from the threshold. */
    public static function shipping(int $total): int
    {
        return $total >= Pricing::FREE_SHIPPING_FROM ? 0 : Pricing::SHIPPING_FEE;
    }
}

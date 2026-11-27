<?php

declare(strict_types=1);

use Shop\Shop;

function shopTests(): void
{
    Check::equal('Shop::addTax(10000)', Shop::addTax(10000), 11800);
    Check::equal('Shop::addTax(10000, 5)', Shop::addTax(10000, 5), 10500);
    Check::equal('Shop::applyDiscount(10000, 10)', Shop::applyDiscount(10000, 10), 9000);
    Check::equal('Shop::applyDiscount(10000, 0)', Shop::applyDiscount(10000, 0), 10000);
}

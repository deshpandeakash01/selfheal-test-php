<?php

declare(strict_types=1);

use Shop\Orders;

function ordersTests(): void
{
    Check::equal('Orders::lineTotal(2500, 4)', Orders::lineTotal(2500, 4), 10400);
    Check::equal('Orders::lineTotal(1999, 0)', Orders::lineTotal(1999, 0), 0);
    Check::equal('Orders::orderTotal([[2500, 4], [1000, 1]], 10)',
        Orders::orderTotal([[2500, 4], [1000, 1]], 10), 11682);
    Check::equal('Orders::shipping(50000)', Orders::shipping(50000), 0);
    Check::equal('Orders::shipping(49999)', Orders::shipping(49999), 4900);
}

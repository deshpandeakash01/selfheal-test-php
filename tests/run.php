<?php

declare(strict_types=1);

// Runs every test; exits with 1 if any check failed.
require dirname(__DIR__) . '/src/bootstrap.php';
require __DIR__ . '/Check.php';
require __DIR__ . '/ShopTest.php';
require __DIR__ . '/OrdersTest.php';

shopTests();
ordersTests();

if (Check::$failures > 0) {
    fwrite(STDERR, Check::$failures . " check(s) failed\n");
    exit(1);
}
echo "all checks passed\n";

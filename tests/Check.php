<?php

declare(strict_types=1);

/** A tiny test helper: no test framework to install. */
final class Check
{
    public static int $failures = 0;

    public static function equal(string $what, int $actual, int $expected): void
    {
        if ($actual !== $expected) {
            fwrite(STDERR, "FAILED: $what == $expected (got $actual)\n");
            self::$failures++;
        }
    }
}

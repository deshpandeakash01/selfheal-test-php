<?php

declare(strict_types=1);

// Lint: loading the code must not raise a single deprecation, notice or
// warning. PHP reports some mistakes (for example an optional parameter
// declared before a required one) only when a file is loaded, which
// `php -l` does not catch.

$labels = [E_DEPRECATED => 'Deprecated', E_USER_DEPRECATED => 'Deprecated',
           E_NOTICE => 'Notice', E_WARNING => 'Warning', E_USER_WARNING => 'Warning'];
$problems = [];
set_error_handler(function (int $type, string $message, string $file, int $line) use (&$problems, $labels): bool {
    $problems[] = sprintf('%s:%d: %s: %s', $file, $line, $labels[$type] ?? 'Error', $message);
    return true;
});

require dirname(__DIR__) . '/src/bootstrap.php';

foreach ($problems as $problem) {
    fwrite(STDERR, "lint: $problem\n");
}
if ($problems !== []) {
    fwrite(STDERR, count($problems) . " problem(s) found\n");
    exit(1);
}
echo "Lint passed.\n";

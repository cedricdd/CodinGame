<?php

function GCD(string $a, string $b): string {
    $a = ltrim($a, '-');
    $b = ltrim($b, '-');

    while (bccomp($b, '0') != 0) {
        $r = bcmod($a, $b);
        $a = $b;
        $b = $r;
    }

    return $a;
}

function addFractions(string $num1, string $den1, string $num2, string $den2): array {
    if (bccomp($den1, '0') == 0 || bccomp($den2, '0') == 0) {
        throw new InvalidArgumentException("Denominator cannot be zero.");
    }

    $numerator = bcadd(bcmul($num1, $den2), bcmul($num2, $den1));

    $denominator = bcmul($den1, $den2);

    $g = GCD($numerator, $denominator);

    $numerator = bcdiv($numerator, $g);
    $denominator = bcdiv($denominator, $g);

    if (bccomp($denominator, '0') < 0) {
        $numerator = bcmul($numerator, '-1');
        $denominator = bcmul($denominator, '-1');
    }

    return [$numerator, $denominator];
}

function subtractFractions(string $num1, string $den1, string $num2, string $den2): array {
    if (bccomp($den1, '0') == 0 || bccomp($den2, '0') == 0) {
        throw new InvalidArgumentException("Denominator cannot be zero.");
    }

    $numerator = bcsub(bcmul($num1, $den2), bcmul($num2, $den1));

    $denominator = bcmul($den1, $den2);

    $divisor = GCD($numerator, $denominator);

    $numerator = bcdiv($numerator, $divisor);
    $denominator = bcdiv($denominator, $divisor);

    if (bccomp($denominator, '0') < 0) {
        $numerator = bcmul($numerator, '-1');
        $denominator = bcmul($denominator, '-1');
    }

    return [$numerator, $denominator];
}

$rational = trim(stream_get_line(STDIN, 1000, "\n"));
[$p, $q] = explode("/", $rational);
$egyptianFractions = [];

//First handle the integer/improper part: greedily take 1/1, 1/2, 1/3, etc.
$v = '1';

while (true) {
    //Check whether adding 1/v would exceed p/q:
    if (bccomp(bcmul($p, $v), $q) < 0) break;

    $egyptianFractions[] = "1/" . $v;

    [$p, $q] = subtractFractions($p, $q, '1', $v);

    $v = bcadd($v, '1');
}

// Now apply Fibonacci-Sylvester greedy algorithm
while (bccomp($p, '0') > 0) {

    $v = bcdiv($q, $p, 0);

    if (bccomp(bcmod($q, $p), '0') != 0) $v = bcadd($v, '1');

    $egyptianFractions[] = "1/" . $v;

    [$p, $q] = subtractFractions($p, $q, '1', $v);
}

echo implode(" + ", $egyptianFractions) . PHP_EOL;

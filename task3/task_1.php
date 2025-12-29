<?php

$a = 7; // любое целое 1..9
$b = 10 * rand(1, 3);

var_dump($a, $b);

$product = $a * $b;

if ($product < 100) {
    echo "меньше 100";
} elseif ($product < 200) {
    echo "меньше 200";
} else {
    echo "200 или больше";
}

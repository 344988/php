<?php

$initialDeposit = 100000;
$currentDeposit = $initialDeposit;

$rate = 8;
$years = 0;

while ($currentDeposit < $initialDeposit * 2) {
    $years++;

    // Каждые 3 года ставка увеличивается на 2%
    if ($years % 3 === 0) {
        $rate += 2;
    }

    $currentDeposit += $currentDeposit * ($rate / 100);
}

echo "Депозит удвоится через $years лет\n";

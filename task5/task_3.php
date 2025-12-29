<?php

$letters = ['A', 'B'];
$numbers = [];

// Генерация номеров
foreach ($letters as $first) {
    foreach ($letters as $second) {
        foreach ($letters as $third) {
            for ($i = 0; $i <= 999; $i++) {
                $num = str_pad($i, 3, '0', STR_PAD_LEFT);
                $numbers[] = $first . $num . $second . $third;
            }
        }
    }
}

// Вывод всех номеров
foreach ($numbers as $number) {
    echo $number . "\n";
}

echo "\n";

// Удаляем номера без одинаковых цифр
foreach ($numbers as $key => $number) {
    $digits = substr($number, 1, 3);

    if ($digits[0] !== $digits[1] || $digits[1] !== $digits[2]) {
        unset($numbers[$key]);
    }
}

// Вывод оставшихся номеров
echo "Номера с одинаковыми цифрами:\n";
print_r($numbers);

<?php

// Исходная строка (латиница в нижнем регистре и пробелы)
$text = 'hello world';
$shift = 3;

$encrypted = '';

// Шифрование
for ($i = 0; $i < strlen($text); $i++) {
    $char = $text[$i];

    // Пробел не шифруем
    if ($char === ' ') {
        $encrypted .= ' ';
        continue;
    }

    $code = ord($char) - 97;
    $newCode = ($code + $shift) % 26;
    $encrypted .= chr($newCode + 97);
}

echo "Зашифровано: $encrypted\n";

// Расшифровка
$decrypted = '';

for ($i = 0; $i < strlen($encrypted); $i++) {
    $char = $encrypted[$i];

    if ($char === ' ') {
        $decrypted .= ' ';
        continue;
    }

    $code = ord($char) - 97;
    $newCode = ($code - $shift + 26) % 26;
    $decrypted .= chr($newCode + 97);
}

echo "Расшифровано: $decrypted\n";

<?php
/* =====================================================
 * ЗАДАНИЕ 1. Работа со строкой «Лето пришло»
 * ===================================================== */

$str = 'Лето пришло';

// Находим позицию пробела
$spacePos = strpos($str, ' ');

// Часть строки до пробела
$firstPart = substr($str, 0, $spacePos);
echo $firstPart . PHP_EOL;

// Часть строки после пробела
$secondPart = substr($str, $spacePos + 1);
echo $secondPart . PHP_EOL;


echo PHP_EOL;

/* =====================================================
 * ЗАДАНИЕ 2. Замена часто повторяющегося слова
 * ===================================================== */

$text = 'Я люблю море. Я лечу на море. Я умею плавать в море. Какое чистое море! Хочу на море. Завтра поедем на море';

$word = 'море';

// Делаем слово заглавными буквами (с поддержкой кириллицы)
$upperWord = mb_strtoupper($word);

// Заменяем слово в тексте
$resultText = str_replace($word, $upperWord, $text);

echo $resultText . PHP_EOL;


echo PHP_EOL;

/* =====================================================
 * ЗАДАНИЕ 3. Ассоциативный массив и работа с ключами
 * ===================================================== */

$assocArray = [
    'a' => 'Apple',
    'b' => 'Banana',
    'c' => 'Cherry',
];

// Получаем простой массив ключей
$keysArray = array_keys($assocArray);

// Преобразуем массив ключей в строку
$keysString = implode(' ', $keysArray);

echo $keysString . PHP_EOL;


echo PHP_EOL;

/* =====================================================
 * ЗАДАНИЕ 4. Работа с массивом и array_flip
 * ===================================================== */

$array = [
    'one'   => 'apple',
    'two'   => 'banana',
    'three' => 'apple',
    'four'  => 'orange',
    'five'  => 'banana',
];

// Размер исходного массива
$countOriginal = count($array);
echo $countOriginal . PHP_EOL;

// Переворачиваем массив (ключи ↔ значения)
$flippedArray = array_flip($array);

// Размер нового массива
$countFlipped = count($flippedArray);
echo $countFlipped . PHP_EOL;

// Сравнение размеров
var_dump($countOriginal != $countFlipped);


echo PHP_EOL;

/* =====================================================
 * ЗАДАНИЕ 5. Объединение массивов
 * ===================================================== */

// Берём значения массива из задания 4
$valuesArray = array_values($array);

// Добавляем новый элемент, которого раньше не было
$extraArray = ['grape'];
$mergedArray = array_merge($valuesArray, $extraArray);

// Объединяем с значениями массива из задания 3
$assocValues = array_values($assocArray);
$finalArray = array_merge($mergedArray, $assocValues);

// Выводим итоговый массив
print_r($finalArray);

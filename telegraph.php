<?php

declare(strict_types=1);

/*
 * Глобальное хранилище текстов
 */
$textStorage = [];

/*
 * Добавление нового текста
 */
function add(string $title, string $text, array &$storage): void
{
    $storage[] = [
        'title' => $title,
        'text'  => $text,
    ];
}

/*
 * Удаление текста по индексу
 */
function remove(int $index, array &$storage): bool
{
    if (!isset($storage[$index])) {
        return false;
    }

    unset($storage[$index]);

    // переиндексация массива
    $storage = array_values($storage);

    return true;
}

/*
 * Редактирование текста
 */
function edit(int $index, string $title, string $text, array &$storage): bool
{
    if (!isset($storage[$index])) {
        return false;
    }

    $storage[$index]['title'] = $title;
    $storage[$index]['text']  = $text;

    return true;
}

/* =====================================================
 * ПРОВЕРКА РАБОТЫ
 * ===================================================== */

// Добавляем два текста
add('Первый заголовок', 'Первый текст', $textStorage);
add('Второй заголовок', 'Второй текст', $textStorage);

echo "После add():\n";
print_r($textStorage);

// Удаляем элементы
echo "remove(0): ";
var_dump(remove(0, $textStorage));

echo "remove(5): ";
var_dump(remove(5, $textStorage));

echo "После remove():\n";
print_r($textStorage);

// Редактируем существующий текст
echo "edit(0): ";
var_dump(edit(0, 'Обновлённый заголовок', 'Обновлённый текст', $textStorage));

echo "После edit():\n";
print_r($textStorage);

// Пытаемся редактировать несуществующий
echo "edit(10): ";
var_dump(edit(10, 'Ошибка', 'Ошибка', $textStorage));

<?php

declare(strict_types=1);

final class TelegraphText
{
    public const EXTENSION = '.txt';

    public string $title;
    public string $text;
    public string $author;
    public string $published;
    public string $slug;

    public function __construct(string $title, string $author, string $text)
    {
        $this->title = $title;
        $this->author = $author;
        $this->text = $text;

        $this->published = date('Y-m-d H:i:s');
        $this->slug = $this->makeSlug($title);
    }

    public function storeText(): string
    {
        $data = [
            'title'     => $this->title,
            'text'      => $this->text,
            'author'    => $this->author,
            'published' => $this->published,
        ];

        $serialized = serialize($data);
        $filename = $this->slug . self::EXTENSION;

        file_put_contents($filename, $serialized);

        return $this->slug;
    }

    public static function loadText(string $slug): ?TelegraphText
    {
        $filename = $slug . self::EXTENSION;

        if (!file_exists($filename)) {
            return null;
        }

        $content = file_get_contents($filename);
        if ($content === false || $content === '') {
            return null;
        }

        $data = unserialize($content, ['allowed_classes' => false]);
        if (!is_array($data)) {
            return null;
        }

        $title = (string)($data['title'] ?? '');
        $author = (string)($data['author'] ?? '');
        $text = (string)($data['text'] ?? '');
        $published = (string)($data['published'] ?? '');

        $obj = new self($title, $author, $text);
        $obj->published = $published;
        $obj->slug = $slug;

        return $obj;
    }

    public function editText(string $title, string $text): void
    {
        $this->title = $title;
        $this->text = $text;

        // обновляем дату изменения
        $this->published = date('Y-m-d H:i:s');

        // slug по условию строится из title
        $this->slug = $this->makeSlug($title);
    }

    private function makeSlug(string $title): string
    {
        $title = trim($title);
        $title = preg_replace('/\s+/', ' ', $title) ?? $title;

        return str_replace(' ', '-', $title);
    }
}

/* =====================================================
 * ПРОВЕРКА ПО ПУНКТАМ ЗАДАНИЯ
 * ===================================================== */

// 1) Создаём объект
$text = new TelegraphText('some title', 'Ivan', 'Первый текст');

// 2) editText, затем storeText
$text->editText('some title updated', 'Текст после первого редактирования');
$slug1 = $text->storeText();

// 3) loadText и вывод title
$loaded1 = TelegraphText::loadText($slug1);
echo "Loaded #1 title: " . ($loaded1?->title ?? 'NULL') . PHP_EOL;

// 4) editText для загруженного объекта (новые значения), storeText
if ($loaded1 !== null) {
    $loaded1->editText('second title', 'Текст после второго редактирования');
    $slug2 = $loaded1->storeText();

    // 5) loadText по новому slug и вывод title
    $loaded2 = TelegraphText::loadText($slug2);
    echo "Loaded #2 title: " . ($loaded2?->title ?? 'NULL') . PHP_EOL;
}

<?php

declare(strict_types=1);

require_once 'filterByPriceRange.php';

$products = [];

echo "Введите продукты (название и цена через пробел). Пустая строка для завершения:\n";
do {
    echo "> ";
    $line = trim(fgets(STDIN));
    if ($line === '') {
        break;
    }
    $parts = explode(' ', $line, 2);
    if (count($parts) === 2) {
        $products[] = ['name' => $parts[0], 'price' => (float) $parts[1]];
    } else {
        echo "Ошибка: введите название и цену через пробел.\n";
    }
} while (true);

echo "Введите минимальную цену: ";
$min = (float) trim(fgets(STDIN));

echo "Введите максимальную цену: ";
$max = (float) trim(fgets(STDIN));

$filtered = filterByPriceRange($products, $min, $max);

echo "\nРезультат фильтрации:\n";
foreach ($filtered as $item) {
    echo "{$item['name']} — {$item['price']}\n";
}
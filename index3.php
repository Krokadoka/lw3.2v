<?php

declare(strict_types=1);

require_once 'mergeUnique.php';

echo "Введите элементы первого массива через пробел: ";
$line1 = trim(fgets(STDIN));
$array1 = $line1 === '' ? [] : explode(' ', $line1);

echo "Введите элементы второго массива через пробел: ";
$line2 = trim(fgets(STDIN));
$array2 = $line2 === '' ? [] : explode(' ', $line2);

$merged = mergeUnique($array1, $array2);

echo "\nРезультат объединения без дублей:\n";
if (empty($merged)) {
    echo "Пустой массив\n";
} else {
    echo implode(', ', $merged) . "\n";
}
<?php

declare(strict_types=1);

require_once 'groupUsersByRole.php';

$users = [];

do {
    echo "Введите пользователя и роль через пробел: ";
    $line = trim(fgets(STDIN));
    if ($line === '') {
        break;
    }
    $parts = explode(' ', $line, 2);
    if (count($parts) === 2) {
        $users[] = ['name' => $parts[0], 'role' => $parts[1]];
    } else {
        echo "Ошибка: введите имя и роль через пробел.\n";
    }
} while (true);

$grouped = groupUsersByRole($users);

echo "\nРезультат группировки:\n";
foreach ($grouped as $role => $names) {
    echo "$role: " . implode(', ', $names) . "\n";
}
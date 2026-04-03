<?php

declare(strict_types=1);

function groupUsersByRole(array $users): array
{
    $result = [];
    foreach ($users as $user) {
        $role = (string) $user['role'];
        $name = (string) $user['name'];
        if (!array_key_exists($role, $result)) {
            $result[$role] = [];
        }
        $result[$role][] = $name;
    }
    return $result;
}
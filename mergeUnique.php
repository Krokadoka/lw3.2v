<?php

declare(strict_types=1);

function mergeUnique(array $a, array $b): array
{
    $result = [];
    
    foreach ($a as $value) {
        $exists = false;
        foreach ($result as $existing) {
            if ($existing == $value) {
                $exists = true;
                break;
            }
        }
        if (!$exists) {
            $result[] = $value;
        }
    }
    
    foreach ($b as $value) {
        $exists = false;
        foreach ($result as $existing) {
            if ($existing == $value) {
                $exists = true;
                break;
            }
        }
        if (!$exists) {
            $result[] = $value;
        }
    }
    
    return $result;
}
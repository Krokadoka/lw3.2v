<?php

declare(strict_types=1);

function filterByPriceRange(array $products, float $min, float $max): array
{
    $result = [];
    foreach ($products as $product) {
        $price = (float) $product['price'];
        if ($price >= $min && $price <= $max) {
            $result[] = $product;
        }
    }
    return $result;
}
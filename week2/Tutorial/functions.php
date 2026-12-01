<?php

const CURRENCY = "Rs. ";

function formatPrice(int|float $amount): string
{
    return CURRENCY . $amount;
}

function getProductsUnderPrice(array $items, int|float $limit): array
{
    return array_filter($items, fn($item) => $item["price"] <= $limit);
}

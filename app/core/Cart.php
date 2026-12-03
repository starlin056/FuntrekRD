<?php

/**
 * Carrito en sesión (sin cuenta obligatoria).
 */
class Cart
{
    private const SESSION_KEY = 'shopping_cart';

    public static function getItems(): array
    {
        if (empty($_SESSION[self::SESSION_KEY]) || !is_array($_SESSION[self::SESSION_KEY])) {
            return [];
        }
        return $_SESSION[self::SESSION_KEY];
    }

    public static function count(): int
    {
        return count(self::getItems());
    }

    public static function add(array $item): void
    {
        $key = ($item['item_type'] ?? '') . '-' . (int)($item['item_id'] ?? 0);
        if ($key === '-0') {
            return;
        }

        $items = self::getItems();
        if (isset($items[$key])) {
            $items[$key]['adults'] = min(20, (int)($items[$key]['adults'] ?? 1) + 1);
        } else {
            $item['cart_key'] = $key;
            $item['adults'] = max(1, (int)($item['adults'] ?? 1));
            $item['children'] = max(0, (int)($item['children'] ?? 0));
            $items[$key] = $item;
        }

        $_SESSION[self::SESSION_KEY] = $items;
    }

    public static function update(string $key, int $adults, int $children): void
    {
        $items = self::getItems();
        if (!isset($items[$key])) {
            return;
        }
        $items[$key]['adults'] = max(1, min(20, $adults));
        $items[$key]['children'] = max(0, min(20, $children));
        $_SESSION[self::SESSION_KEY] = $items;
    }

    public static function remove(string $key): void
    {
        $items = self::getItems();
        unset($items[$key]);
        $_SESSION[self::SESSION_KEY] = $items;
    }

    public static function clear(): void
    {
        unset($_SESSION[self::SESSION_KEY]);
    }

    public static function lineTotal(array $item): float
    {
        $price = (float)($item['unit_price'] ?? 0);
        $priceType = $item['price_type'] ?? 'persona';
        $adults = max(1, (int)($item['adults'] ?? 1));
        $children = max(0, (int)($item['children'] ?? 0));

        if ($priceType === 'paquete') {
            return $price;
        }

        return ($price * $adults) + ($price * 0.5 * $children);
    }

    public static function total(): float
    {
        $sum = 0.0;
        foreach (self::getItems() as $item) {
            $sum += self::lineTotal($item);
        }
        return round($sum, 2);
    }
}
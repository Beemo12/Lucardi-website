<?php
/**
 * Shopping cart logic. The cart is a simple array of product id => quantity,
 * stored in the session. Prices are never taken from the browser: they're always
 * looked up in products.php, so nobody can change the price by editing the form.
 */

require_once __DIR__ . '/products.php';

const MAX_QUANTITY = 10;

/** Adds one (or more) of a product. Returns false if the product doesn't exist. */
function cart_add(array &$cart, string $id, int $quantity = 1): bool
{
    if (find_product($id) === null || $quantity < 1) {
        return false;
    }
    $cart[$id] = min(MAX_QUANTITY, ($cart[$id] ?? 0) + $quantity);
    return true;
}

/** Sets the quantity. 0 or less removes the product. */
function cart_set_quantity(array &$cart, string $id, int $quantity): void
{
    if ($quantity <= 0 || find_product($id) === null) {
        unset($cart[$id]);
        return;
    }
    $cart[$id] = min(MAX_QUANTITY, $quantity);
}

function cart_remove(array &$cart, string $id): void
{
    unset($cart[$id]);
}

/** The cart's lines with product details and line totals (in cents). */
function cart_lines(array $cart): array
{
    $lines = [];
    foreach ($cart as $id => $quantity) {
        $product = find_product((string) $id);
        if ($product === null) {
            continue; // product was removed from the shop
        }
        $lines[] = [
            'product' => $product,
            'quantity' => $quantity,
            'total' => $product['price'] * $quantity,
        ];
    }
    return $lines;
}

function cart_total(array $cart): int
{
    return array_sum(array_column(cart_lines($cart), 'total'));
}

function cart_count(array $cart): int
{
    return array_sum(array_column(cart_lines($cart), 'quantity'));
}

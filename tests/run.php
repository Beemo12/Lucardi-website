<?php
/**
 * Unit tests for the cart and product logic. No test framework needed:
 *   php tests/run.php
 */

declare(strict_types=1);

require __DIR__ . '/../includes/cart.php';

$failures = 0;
function check(string $name, bool $passed): void
{
    global $failures;
    echo ($passed ? '  ok   ' : '  FAIL ') . $name . PHP_EOL;
    if (!$passed) {
        $failures++;
    }
}

// Prices
check('prices use Dutch notation', format_price(2449) === '€24,49');
check('large prices get a thousands separator', format_price(123456) === '€1.234,56');
check('discount is calculated from the prices', discount_percent(find_product('ferrari')) === 30);
check('unknown products are not found', find_product('does-not-exist') === null);

// Adding
$cart = [];
check('adding a real product works', cart_add($cart, 'ferrari') === true);
check('adding a fake product is refused', cart_add($cart, 'fake') === false);
check('adding zero is refused', cart_add($cart, 'seen', 0) === false);
cart_add($cart, 'ferrari', 2);
check('adding the same product again increases the quantity', $cart['ferrari'] === 3);
cart_add($cart, 'ferrari', 50);
check('quantity is capped at the maximum', $cart['ferrari'] === MAX_QUANTITY);

// Totals always use the shop's prices
$cart = ['ferrari' => 2, 'seen' => 1];
check('total uses prices from products.php', cart_total($cart) === 2 * 2449 + 1749);
check('count adds up all quantities', cart_count($cart) === 3);

// Changing and removing
cart_set_quantity($cart, 'seen', 4);
check('quantity can be changed', $cart['seen'] === 4);
cart_set_quantity($cart, 'seen', 0);
check('quantity 0 removes the product', !isset($cart['seen']));
cart_remove($cart, 'ferrari');
check('remove empties the cart', $cart === []);

// Products that no longer exist are skipped
$cart = ['ferrari' => 1, 'old-product' => 3];
check('removed products are left out of the cart', count(cart_lines($cart)) === 1 && cart_total($cart) === 2449);

// Filters are built from the product data
$filters = product_filters();
check('filters list every brand once', $filters['Merk'] === ['Burberry', 'Ferrari', 'Oakley', 'Seen']);

echo PHP_EOL . ($failures === 0 ? 'All tests passed.' : "$failures test(s) failed.") . PHP_EOL;
exit($failures === 0 ? 0 : 1);

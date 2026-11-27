<?php
/**
 * All products in one place. Every page (sale grid, product page, cart) reads from here,
 * so a price or description only has to be changed once.
 *
 * Prices are stored in cents to avoid rounding errors with decimals.
 */

const PRODUCTS = [
    'seen' => [
        'brand' => 'Seen',
        'name' => 'Seen SNOK0007',
        'price' => 1749,
        'old_price' => 2499,
        'member_price' => 1549,
        'offer' => '1+1 gratis',
        'for' => 'Kinderen',
        'material' => 'Metaal',
        'description' => 'Deze Seen-bril is ontworpen voor kinderen. Hij is donkerblauw en gemaakt van metaal. Het vierkante montuur past goed bij een ronde, langwerpige, ovale of hartvormige gezichtsvorm.',
    ],
    'oakley' => [
        'brand' => 'Oakley',
        'name' => 'Oakley Bril 3',
        'price' => 2099,
        'old_price' => 2999,
        'member_price' => 1849,
        'offer' => '1+1 gratis',
        'for' => 'Heren',
        'material' => 'Nylon & propionaat',
        'description' => 'Deze Oakley-bril is ontworpen voor heren. Hij is zwart en gemaakt van nylon en propionaat. Het rechthoekige montuur past goed bij een ovale of ronde gezichtsvorm.',
    ],
    'burberry' => [
        'brand' => 'Burberry',
        'name' => 'Burberry Model 3',
        'price' => 4499,
        'old_price' => 6999,
        'member_price' => 4049,
        'offer' => '2+1 gratis',
        'for' => 'Heren',
        'material' => 'Nylon & propionaat',
        'description' => 'Deze Burberry-bril is ontworpen voor heren. Hij is zwart en gemaakt van nylon en propionaat. Het rechthoekige montuur past goed bij een ovale of ronde gezichtsvorm.',
    ],
    'ferrari' => [
        'brand' => 'Ferrari',
        'name' => 'Ferrari Scuderia FZ8004U 501',
        'price' => 2449,
        'old_price' => 3499,
        'member_price' => 2149,
        'offer' => '1+1 gratis',
        'for' => 'Heren',
        'material' => 'Nylon & propionaat',
        'description' => 'Deze Ferrari Scuderia-bril is ontworpen voor heren. Hij is zwart en gemaakt van nylon en propionaat. Het rechthoekige montuur past goed bij een ovale of ronde gezichtsvorm.',
    ],
];

/** Returns the product with this id (like "ferrari"), or null if it doesn't exist. */
function find_product(string $id): ?array
{
    if (!array_key_exists($id, PRODUCTS)) {
        return null;
    }
    return ['id' => $id] + PRODUCTS[$id];
}

/** @return array<string, array> every product, with its id included */
function all_products(): array
{
    $products = [];
    foreach (array_keys(PRODUCTS) as $id) {
        $products[$id] = find_product($id);
    }
    return $products;
}

/** 2449 -> "€24,49" (Dutch notation) */
function format_price(int $cents): string
{
    return '€' . number_format($cents / 100, 2, ',', '.');
}

/** Discount percentage, rounded down: 2449 instead of 3499 -> 30 */
function discount_percent(array $product): int
{
    return (int) floor(100 * ($product['old_price'] - $product['price']) / $product['old_price']);
}

function product_image(string $id, string $file = 'main'): string
{
    return "images/products/$id/$file.png";
}

/** The values to filter on, e.g. ['Merk' => ['Burberry', ...], ...] */
function product_filters(): array
{
    $filters = ['Merk' => [], 'Voor wie' => [], 'Materiaal' => []];
    foreach (PRODUCTS as $product) {
        $filters['Merk'][] = $product['brand'];
        $filters['Voor wie'][] = $product['for'];
        $filters['Materiaal'][] = $product['material'];
    }
    foreach ($filters as $name => $values) {
        $values = array_unique($values);
        sort($values);
        $filters[$name] = $values;
    }
    return $filters;
}

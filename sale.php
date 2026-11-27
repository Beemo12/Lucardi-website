<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Sale';
$currentPage = 'sale.php';
$products = all_products();
require __DIR__ . '/includes/header.php';
?>
<div class="sale-head">
    <h1>Zomersale</h1>
    <label class="search">
        <span class="visually-hidden">Zoek een bril</span>
        <input type="search" id="search" placeholder="Zoek op merk of model">
    </label>
</div>

<div class="shop">
    <aside class="filters" aria-label="Filters">
        <button class="button button-outline filter-toggle" id="filter-toggle" aria-expanded="false" aria-controls="filter-groups">Filters</button>
        <div id="filter-groups" class="filter-groups">
            <?php foreach (product_filters() as $group => $values): ?>
                <fieldset>
                    <legend><?= e($group) ?></legend>
                    <?php foreach ($values as $value): ?>
                        <label class="check">
                            <input type="checkbox" data-group="<?= e($group) ?>" value="<?= e($value) ?>">
                            <?= e($value) ?>
                        </label>
                    <?php endforeach; ?>
                </fieldset>
            <?php endforeach; ?>
            <button class="link-button" id="clear-filters">Filters wissen</button>
        </div>
    </aside>

    <section aria-label="Producten">
        <p class="result-count" id="result-count" aria-live="polite"><?= count($products) ?> brillen</p>
        <ul class="product-grid" id="product-grid">
            <?php foreach ($products as $product): ?>
                <li class="product-card"
                    data-merk="<?= e($product['brand']) ?>"
                    data-voor-wie="<?= e($product['for']) ?>"
                    data-materiaal="<?= e($product['material']) ?>"
                    data-search="<?= e(strtolower($product['brand'] . ' ' . $product['name'])) ?>">
                    <span class="badge"><?= discount_percent($product) ?>% korting</span>
                    <a href="product.php?id=<?= e($product['id']) ?>" class="product-link">
                        <img src="<?= e(product_image($product['id'])) ?>" alt="" loading="lazy">
                        <span class="product-brand"><?= e($product['brand']) ?></span>
                        <span class="product-name"><?= e($product['name']) ?></span>
                    </a>
                    <p class="price">
                        <span class="new-price"><?= format_price($product['price']) ?></span>
                        <del class="old-price"><?= format_price($product['old_price']) ?></del>
                    </p>
                    <p class="product-meta"><?= e($product['for']) ?>, <?= e(strtolower($product['material'])) ?></p>
                    <?php require __DIR__ . '/includes/add-to-cart.php'; ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="no-results" id="no-results" hidden>Geen brillen gevonden. Probeer een andere zoekterm of wis de filters.</p>
    </section>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>

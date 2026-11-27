<?php
require __DIR__ . '/includes/bootstrap.php';
$product = find_product((string) ($_GET['id'] ?? ''));

if ($product === null) {
    http_response_code(404);
    $pageTitle = 'Bril niet gevonden';
    $currentPage = '';
    require __DIR__ . '/includes/header.php';
    echo '<div class="notice"><h1>Deze bril bestaat niet (meer)</h1><p><a href="sale.php">Bekijk alle brillen in de sale</a></p></div>';
    require __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $product['brand'] . ' ' . $product['name'];
$currentPage = '';
$withQuantity = true;
require __DIR__ . '/includes/header.php';
?>
<p class="breadcrumb"><a href="sale.php">Sale</a> / <?= e($product['brand']) ?></p>

<article class="product-page">
    <div class="gallery">
        <img src="<?= e(product_image($product['id'])) ?>" alt="<?= e($pageTitle) ?>" class="gallery-main" id="gallery-main">
        <div class="thumbnails">
            <?php foreach (['main', '1', '2', '3', '4'] as $i => $file): ?>
                <button class="thumbnail" data-src="<?= e(product_image($product['id'], $file)) ?>" aria-label="Foto <?= $i + 1 ?>" <?= $i === 0 ? 'aria-current="true"' : '' ?>>
                    <img src="<?= e(product_image($product['id'], $file)) ?>" alt="" loading="lazy">
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="product-info">
        <p class="product-brand"><?= e($product['brand']) ?></p>
        <h1><?= e($product['name']) ?></h1>
        <p class="price price-large">
            <span class="new-price"><?= format_price($product['price']) ?></span>
            <del class="old-price"><?= format_price($product['old_price']) ?></del>
            <span class="badge badge-inline"><?= discount_percent($product) ?>% korting</span>
        </p>
        <p class="member-price">Met Lucardi-pas: <strong><?= format_price($product['member_price']) ?></strong></p>
        <p class="offer"><?= e($product['offer']) ?></p>

        <?php require __DIR__ . '/includes/add-to-cart.php'; ?>

        <p class="description"><?= e($product['description']) ?></p>
        <dl class="specs">
            <dt>Voor wie</dt><dd><?= e($product['for']) ?></dd>
            <dt>Materiaal</dt><dd><?= e($product['material']) ?></dd>
            <dt>Sterkte</dt><dd>Online te bestellen tussen -5 en +5. Hogere sterkte of multifocaal? Kom langs in een van onze winkels.</dd>
        </dl>
    </div>
</article>
<?php require __DIR__ . '/includes/footer.php'; ?>

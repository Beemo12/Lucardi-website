<?php
require __DIR__ . '/includes/bootstrap.php';
$pageTitle = 'Brillen en zonnebrillen';
$currentPage = 'index.php';

$promos = [
    ['image' => 'images/promo-discount.jpg', 'title' => '25% korting op elke bril onder €150'],
    ['image' => 'images/promo-second-free.jpg', 'title' => '2e bril gratis bij aankoop van Emporio Armani'],
    ['image' => 'images/promo-eye-test.jpg', 'title' => 'Gratis oogmeting bij aankoop van elke bril'],
];

require __DIR__ . '/includes/header.php';
?>
<section class="hero">
    <div class="hero-text">
        <h1>Een nieuwe bril, zonder gedoe</h1>
        <p>Merkmonturen met korting, gewoon online te bestellen.</p>
        <a href="sale.php" class="button button-large">Bekijk de zomersale</a>
    </div>
</section>

<section class="deal">
    <a href="sale.php"><img src="images/sale.webp" alt="Sale: tot wel 50% korting" class="deal-image"></a>
    <p>Tijdelijk: korting op je tweede bril, van elk merk.</p>
    <a href="sale.php" class="button">Bekijk de actieproducten</a>
</section>

<section class="promos" aria-label="Acties">
    <?php foreach ($promos as $promo): ?>
        <a class="promo" href="sale.php">
            <img src="<?= e($promo['image']) ?>" alt="" loading="lazy">
            <h2><?= e($promo['title']) ?></h2>
        </a>
    <?php endforeach; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>

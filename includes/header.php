<?php
/** @var string $pageTitle  @var string $currentPage */
$count = cart_count($_SESSION['cart']);
$nav = ['index.php' => 'Home', 'sale.php' => 'Sale', 'cart.php' => 'Winkelmandje'];
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Lucardi</title>
    <link rel="icon" href="images/favicon.jpg">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <a href="index.php" class="logo"><img src="images/logo.svg" alt="Lucardi, naar de homepage" width="110" height="38"></a>
        <nav aria-label="Hoofdmenu">
            <ul class="nav">
                <?php foreach ($nav as $file => $label): ?>
                    <li>
                        <a href="<?= $file ?>" <?= $currentPage === $file ? 'aria-current="page"' : '' ?>>
                            <?= $label ?><?php if ($file === 'cart.php' && $count > 0): ?>
                                <span class="cart-count" aria-label="<?= $count ?> artikelen"><?= $count ?></span><?php endif; ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </header>

    <a class="promo-bar" href="sale.php">Zomersale: tot 35% korting op geselecteerde brillen</a>

    <?php if ($message = flash()): ?>
        <p class="flash" role="status"><?= e($message) ?></p>
    <?php endif; ?>

    <main class="main">

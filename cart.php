<?php
require __DIR__ . '/includes/bootstrap.php';

// Handle the forms first, then redirect (Post/Redirect/Get), so refreshing the page
// doesn't add the same product twice.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_valid()) {
        http_response_code(400);
        exit('Ongeldig formulier. Ga terug en probeer het opnieuw.');
    }

    $id = (string) ($_POST['id'] ?? '');
    $quantity = (int) ($_POST['quantity'] ?? 1);

    switch ($_POST['action'] ?? '') {
        case 'add':
            if (cart_add($_SESSION['cart'], $id, $quantity)) {
                flash(find_product($id)['brand'] . '-bril toegevoegd aan je winkelmandje.');
            }
            break;
        case 'update':
            cart_set_quantity($_SESSION['cart'], $id, $quantity);
            break;
        case 'remove':
            cart_remove($_SESSION['cart'], $id);
            flash('Product verwijderd.');
            break;
        case 'clear':
            $_SESSION['cart'] = [];
            break;
    }

    header('Location: cart.php', true, 303);
    exit;
}

$pageTitle = 'Winkelmandje';
$currentPage = 'cart.php';
$lines = cart_lines($_SESSION['cart']);
require __DIR__ . '/includes/header.php';
?>
<h1>Winkelmandje</h1>

<?php if (!$lines): ?>
    <div class="notice">
        <p>Je winkelmandje is leeg.</p>
        <a href="sale.php" class="button">Bekijk de sale</a>
    </div>
<?php else: ?>
    <table class="cart-table">
        <thead>
            <tr><th scope="col">Product</th><th scope="col">Prijs</th><th scope="col">Aantal</th><th scope="col">Totaal</th><th scope="col"><span class="visually-hidden">Verwijderen</span></th></tr>
        </thead>
        <tbody>
            <?php foreach ($lines as $line): $p = $line['product']; ?>
                <tr>
                    <td data-label="Product">
                        <a class="cart-product" href="product.php?id=<?= e($p['id']) ?>">
                            <img src="<?= e(product_image($p['id'])) ?>" alt="" width="80">
                            <span><strong><?= e($p['brand']) ?></strong> <?= e($p['name']) ?></span>
                        </a>
                    </td>
                    <td data-label="Prijs"><?= format_price($p['price']) ?></td>
                    <td data-label="Aantal">
                        <form method="post" class="inline-form">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update">
                            <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                            <input type="number" name="quantity" value="<?= $line['quantity'] ?>" min="0" max="<?= MAX_QUANTITY ?>" aria-label="Aantal <?= e($p['brand']) ?>">
                            <button type="submit" class="link-button">Bijwerken</button>
                        </form>
                    </td>
                    <td data-label="Totaal"><?= format_price($line['total']) ?></td>
                    <td>
                        <form method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="remove">
                            <input type="hidden" name="id" value="<?= e($p['id']) ?>">
                            <button type="submit" class="link-button danger">Verwijderen</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr><th scope="row" colspan="3">Totaal</th><td colspan="2"><strong><?= format_price(cart_total($_SESSION['cart'])) ?></strong></td></tr>
        </tfoot>
    </table>

    <div class="cart-actions">
        <a href="sale.php">Verder winkelen</a>
        <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="clear">
            <button type="submit" class="link-button danger">Winkelmandje leegmaken</button>
        </form>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>

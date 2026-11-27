<?php
/** Add-to-cart form. Only the product id is sent; the price is looked up on the server. */
/** @var array $product  @var bool $withQuantity */
?>
<form action="cart.php" method="post" class="add-form">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="add">
    <input type="hidden" name="id" value="<?= e($product['id']) ?>">
    <?php if (!empty($withQuantity)): ?>
        <label class="quantity">Aantal
            <input type="number" name="quantity" value="1" min="1" max="<?= MAX_QUANTITY ?>">
        </label>
    <?php endif; ?>
    <button type="submit" class="button">In winkelmandje</button>
</form>

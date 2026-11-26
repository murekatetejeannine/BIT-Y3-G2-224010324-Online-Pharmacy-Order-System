<?php
$medicine = $data['medicine'];
$stock = (int) $medicine['stock'];
?>
<div class="grid grid-2">
    <article class="card">
        <div class="medicine-meta mb-1">
            <?php if ((int) $medicine['requires_prescription'] === 1): ?>
                <span class="badge badge-under-verification">Prescription required</span>
            <?php else: ?>
                <span class="badge badge-approved">No prescription</span>
            <?php endif; ?>
            <span class="small <?= $stock === 0 ? 'stock-out' : ($stock <= low_stock_threshold() ? 'stock-low' : 'stock-ok') ?>">
                <?= $stock === 0 ? 'Out of stock' : $stock . ' units available' ?>
            </span>
        </div>
        <h1><?= e($medicine['name']) ?></h1>
        <p class="medicine-price">RW <?= e(money($medicine['price'])) ?></p>
        <p><?= nl2br(e($medicine['description'])) ?></p>
        <dl class="detail-list mt-2">
            <dt>Medicine ID</dt><dd>#<?= (int) $medicine['medicine_id'] ?></dd>
            <dt>Added to catalogue</dt><dd><?= e($medicine['created_at']) ?></dd>
            <dt>Last updated</dt><dd><?= e($medicine['updated_at']) ?></dd>
        </dl>
    </article>

    <aside class="card">
        <div class="card-title"><h3>Add to cart</h3></div>
        <?php if ($stock === 0): ?>
            <div class="alert alert-warning">This medicine is currently out of stock.</div>
        <?php else: ?>
            <form method="post" action="<?= e(url('cart-action.php')) ?>" data-validate novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="medicine_id" value="<?= (int) $medicine['medicine_id'] ?>">
                <div class="field">
                    <label for="quantity">Quantity</label>
                    <input id="quantity" name="quantity" type="number" min="1" max="<?= $stock ?>" value="1"
                           required data-integer data-max="<?= $stock ?>" data-label="Quantity">
                    <span class="field-hint">Maximum <?= $stock ?> per order.</span>
                </div>
                <div class="form-actions mt-2">
                    <button class="btn btn-primary btn-block" type="submit">Add to cart</button>
                    <a class="btn btn-secondary btn-block" href="<?= e(url('cart.php')) ?>">Go to cart</a>
                </div>
            </form>
        <?php endif; ?>
        <?php if ((int) $medicine['requires_prescription'] === 1): ?>
            <p class="small muted mt-2">A valid prescription must be uploaded after checkout. Your order will not be dispatched until it is approved.</p>
        <?php endif; ?>
    </aside>
</div>

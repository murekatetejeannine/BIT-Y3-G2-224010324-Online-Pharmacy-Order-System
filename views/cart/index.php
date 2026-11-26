<?php $cart = $data; ?>
<div class="section-heading">
    <div>
        <h2>Your cart</h2>
        <p><?= (int) $cart['count'] ?> item(s) reserved in this session</p>
    </div>
    <a class="btn btn-secondary" href="<?= e(url('medicines.php')) ?>"><?= icon('arrow-left') ?> Continue shopping</a>
</div>

<?php if ($cart['stock_issue']): ?>
    <div class="alert alert-warning">One or more items are unavailable or exceed current stock. Please review before checkout.</div>
<?php endif; ?>

<?php if (!$cart['items']): ?>
    <div class="card empty-state">
        <h3>Your cart is empty</h3>
        <p>Browse the catalogue to add medicines.</p>
        <a class="btn btn-primary" href="<?= e(url('medicines.php')) ?>"><?= icon('pill') ?> Browse medicines</a>
    </div>
<?php else: ?>
    <div class="grid" style="grid-template-columns: minmax(0, 1fr) 320px; gap: 1.2rem;">
        <section class="card">
            <form method="post" action="<?= e(url('cart-action.php')) ?>" data-cart-update>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="update">

                <?php foreach ($cart['items'] as $line): ?>
                    <?php
                    $medicine = $line['medicine'];
                    $id = (int) $medicine['medicine_id'];
                    ?>
                    <div class="cart-item" data-cart-line data-price="<?= e($medicine['price']) ?>" data-max="<?= (int) $medicine['stock'] ?>">
                        <div>
                            <strong><?= e($medicine['name']) ?></strong><br>
                            <span class="muted small">RW <?= e(money($medicine['price'])) ?> per unit</span>
                            <?php if ((int) $medicine['requires_prescription'] === 1): ?>
                                <br><span class="badge badge-under-verification">Prescription</span>
                            <?php endif; ?>
                        </div>
                        <div class="field">
                            <label for="qty-<?= $id ?>" class="small">Quantity</label>
                            <input id="qty-<?= $id ?>" type="number" min="0" max="<?= (int) $medicine['stock'] ?>"
                                   name="quantities[<?= $id ?>]" value="<?= (int) $line['quantity'] ?>"
                                   data-quantity data-max="<?= (int) $medicine['stock'] ?>">
                        </div>
                        <div class="text-right">
                            <span class="muted small">Line total</span><br>
                            <strong data-line-total>RW <?= e(money($line['line_total'])) ?></strong>
                        </div>
                        <button class="btn btn-danger btn-small" type="submit"
                                formaction="<?= e(url('cart-action.php?action=remove')) ?>"
                                name="remove_id" value="<?= $id ?>"><?= icon('trash') ?> Remove</button>
                    </div>
                <?php endforeach; ?>

                <div class="form-actions mt-2">
                    <button class="btn btn-secondary" type="submit"><?= icon('refresh') ?> Update quantities</button>
                    <a class="btn btn-primary" href="<?= e(url('checkout.php')) ?>"><?= icon('check') ?> Proceed to checkout</a>
                </div>
            </form>
        </section>

        <aside class="card cart-summary">
            <div class="card-title"><h3>Order summary</h3></div>
            <?php if ($cart['requires_prescription']): ?>
                <div class="alert alert-info small">This order contains prescription medicines. You will upload a document after checkout.</div>
            <?php endif; ?>
            <p class="muted small">Totals are calculated from the database when you check out.</p>
            <div class="total-line"><span>Estimated total</span><span>RW <?= e(money($cart['total'])) ?></span></div>
            <form method="post" action="<?= e(url('cart-action.php')) ?>" class="mt-2" data-confirm="Empty the whole cart?">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="clear">
                <button class="btn btn-secondary btn-block" type="submit"><?= icon('trash') ?> Empty cart</button>
            </form>
        </aside>
    </div>
<?php endif; ?>

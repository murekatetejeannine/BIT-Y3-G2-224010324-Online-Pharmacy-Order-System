<?php
$cart = $data['cart'];
$addresses = $data['addresses'];
$errors = AuthController::takeErrors();
?>
<div class="section-heading">
    <div>
        <h2>Checkout</h2>
        <p>Confirm delivery details and place your order.</p>
    </div>
    <a class="btn btn-secondary" href="<?= e(url('cart.php')) ?>">Back to cart</a>
</div>

<?php if (!$cart['items']): ?>
    <div class="card empty-state">
        <h3>Nothing to check out</h3>
        <a class="btn btn-primary" href="<?= e(url('medicines.php')) ?>">Browse medicines</a>
    </div>
<?php else: ?>
    <form method="post" action="<?= e(url('order-action.php')) ?>" data-validate novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="checkout">

        <div class="grid" style="grid-template-columns: minmax(0, 1fr) 330px; gap: 1.2rem;">
            <div>
                <section class="card">
                    <div class="card-title"><h3>Delivery address</h3></div>

                    <?php if ($addresses): ?>
                        <div class="field">
                            <label for="address_id">Saved addresses</label>
                            <select id="address_id" name="address_id">
                                <option value="0">-- Enter a new address --</option>
                                <?php foreach ($addresses as $address): ?>
                                    <option value="<?= (int) $address['address_id'] ?>"
                                        <?= old_value('address_id') === (string) $address['address_id'] ? 'selected' : '' ?>>
                                        <?= e(CustomerAddress::format($address)) ?>
                                        <?= (int) $address['is_default'] === 1 ? '(default)' : '' ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-hint">Choose a saved address or leave "Enter a new address" selected to use the fields below.</span>
                        </div>
                        <div class="divider"></div>
                    <?php else: ?>
                        <input type="hidden" name="address_id" value="0">
                    <?php endif; ?>

                    <div class="form-row">
                        <?php
                        $addressFields = [
                            'recipient_name' => 'Recipient name',
                            'phone' => 'Phone',
                            'province' => 'Province',
                            'district' => 'District',
                            'sector' => 'Sector',
                            'street_or_address' => 'Street / address',
                        ];
                        foreach ($addressFields as $key => $label):
                        ?>
                            <div class="field <?= isset($errors[$key]) ? 'has-error' : '' ?>">
                                <label for="<?= e($key) ?>"><?= e($label) ?></label>
                                <input id="<?= e($key) ?>" name="<?= e($key) ?>" type="text"
                                       value="<?= old_value($key) ?>" data-label="<?= e($label) ?>">
                                <?php if (isset($errors[$key])): ?>
                                    <span class="field-error"><?= e($errors[$key]) ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <label class="checkbox-field mt-1">
                        <input type="checkbox" name="is_default" value="1"> Save as my default address
                    </label>
                </section>

                <section class="card mt-2">
                    <div class="card-title"><h3>Items in this order</h3></div>
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Medicine</th><th>Qty</th><th>Unit price</th><th class="text-right">Line total</th></tr></thead>
                            <tbody>
                                <?php foreach ($cart['items'] as $line): ?>
                                    <tr>
                                        <td><?= e($line['medicine']['name']) ?>
                                            <?php if ((int) $line['medicine']['requires_prescription'] === 1): ?>
                                                <span class="badge badge-under-verification">Rx</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= (int) $line['quantity'] ?></td>
                                        <td>RW <?= e(money($line['medicine']['price'])) ?></td>
                                        <td class="text-right">RW <?= e(money($line['line_total'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>

            <aside class="card cart-summary">
                <div class="card-title"><h3>Confirm order</h3></div>
                <?php if ($cart['requires_prescription']): ?>
                    <div class="alert alert-info small">After placing this order, upload your prescription from the order details page.</div>
                <?php endif; ?>
                <p class="muted small">The final total is recalculated from the database in a single transaction.</p>
                <div class="total-line"><span>Total</span><span>RW <?= e(money($cart['total'])) ?></span></div>
                <button class="btn btn-primary btn-block mt-2" type="submit">Place order</button>
                <p class="small muted mt-1">By placing the order you confirm the delivery details above.</p>
            </aside>
        </div>
    </form>
<?php endif; ?>

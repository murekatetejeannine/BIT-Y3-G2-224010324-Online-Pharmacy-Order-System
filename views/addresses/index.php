<?php
$addresses = $data['addresses'];
$errors = AuthController::takeErrors();
$editingId = (int) old_value('address_id', '0');
?>
<div class="section-heading">
    <div>
        <h2>Delivery addresses</h2>
        <p>Saved addresses are used at checkout.</p>
    </div>
</div>

<div class="grid grid-2">
    <section class="card">
        <div class="card-title"><h3><?= $editingId > 0 ? 'Edit address' : 'Add an address' ?></h3></div>
        <form method="post" action="<?= e(url('address-action.php')) ?>" data-validate novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="save">
            <input type="hidden" name="address_id" value="<?= $editingId ?>">

            <div class="form-row">
                <?php
                $fields = [
                    'recipient_name' => 'Recipient name',
                    'phone' => 'Phone',
                    'province' => 'Province',
                    'district' => 'District',
                    'sector' => 'Sector',
                    'street_or_address' => 'Street / address',
                ];
                foreach ($fields as $key => $label):
                ?>
                    <div class="field <?= isset($errors[$key]) ? 'has-error' : '' ?>">
                        <label for="address_<?= e($key) ?>"><?= e($label) ?></label>
                        <input id="address_<?= e($key) ?>" name="<?= e($key) ?>" type="text"
                               value="<?= old_value($key) ?>" data-label="<?= e($label) ?>">
                        <?php if (isset($errors[$key])): ?><span class="field-error"><?= e($errors[$key]) ?></span><?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <label class="checkbox-field mt-1">
                <input type="checkbox" name="is_default" value="1"> Set as default address
            </label>

            <div class="form-actions mt-2">
                <button class="btn btn-primary" type="submit">Save address</button>
                <?php if ($editingId > 0): ?>
                    <a class="btn btn-secondary" href="<?= e(url('addresses.php')) ?>">Cancel edit</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <section class="card">
        <div class="card-title"><h3>Saved addresses</h3></div>
        <?php if (!$addresses): ?>
            <div class="empty-state">No saved addresses yet.</div>
        <?php else: ?>
            <?php foreach ($addresses as $address): ?>
                <article class="card" style="box-shadow:none;">
                    <div class="card-title">
                        <h4><?= e($address['recipient_name']) ?>
                            <?php if ((int) $address['is_default'] === 1): ?>
                                <span class="badge badge-approved">Default</span>
                            <?php endif; ?>
                        </h4>
                    </div>
                    <p class="small"><?= nl2br(e(CustomerAddress::format($address))) ?></p>
                    <div class="btn-row">
                        <button class="btn btn-secondary btn-small" type="button"
                                data-modal-open="edit-address-<?= (int) $address['address_id'] ?>">Edit</button>
                        <form method="post" action="<?= e(url('address-action.php')) ?>" data-confirm="Delete this address?">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="delete">
                            <input type="hidden" name="address_id" value="<?= (int) $address['address_id'] ?>">
                            <button class="btn btn-danger btn-small" type="submit">Delete</button>
                        </form>
                    </div>
                </article>

                <div class="modal-backdrop" id="edit-address-<?= (int) $address['address_id'] ?>">
                    <div class="modal">
                        <div class="modal-header">
                            <h3>Edit address</h3>
                            <button class="btn btn-secondary btn-small" type="button" data-modal-close aria-label="Close dialog"><?= icon('x') ?></button>
                        </div>
                        <form method="post" action="<?= e(url('address-action.php')) ?>" data-validate novalidate>
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="save">
                            <input type="hidden" name="address_id" value="<?= (int) $address['address_id'] ?>">
                            <div class="form-row">
                                <?php foreach ($fields as $key => $label): ?>
                                    <div class="field">
                                        <label for="edit_<?= e($key) ?>_<?= (int) $address['address_id'] ?>"><?= e($label) ?></label>
                                        <input id="edit_<?= e($key) ?>_<?= (int) $address['address_id'] ?>"
                                               name="<?= e($key) ?>" type="text"
                                               value="<?= e($address[$key]) ?>" data-label="<?= e($label) ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <label class="checkbox-field mt-1">
                                <input type="checkbox" name="is_default" value="1"
                                       <?= (int) $address['is_default'] === 1 ? 'checked' : '' ?>> Default address
                            </label>
                            <div class="form-actions mt-2">
                                <button class="btn btn-primary" type="submit">Update</button>
                                <button class="btn btn-secondary" type="button" data-modal-close>Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>
</div>

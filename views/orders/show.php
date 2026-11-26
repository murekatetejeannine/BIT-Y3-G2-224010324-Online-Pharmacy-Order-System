<?php
$order = $data['order'];
$items = $data['items'];
$history = $data['history'];
$prescriptions = $data['prescriptions'];
$status = $order['status'];
$canCancel = in_array($status, ['pending', 'awaiting_prescription', 'under_verification', 'approved'], true);
$canUpload = (int) $order['prescription_required'] === 1
    && in_array($status, ['awaiting_prescription', 'under_verification'], true);
?>
<div class="section-heading">
    <div>
        <h2>Order #<?= (int) $order['order_id'] ?></h2>
        <p>Placed on <?= e($order['order_date']) ?></p>
    </div>
    <div class="btn-row">
        <span class="<?= e(status_class($status)) ?>"><?= e(status_label($status)) ?></span>
        <a class="btn btn-secondary" href="<?= e(url('orders.php')) ?>">Back to orders</a>
    </div>
</div>

<div class="grid grid-2">
    <div>
        <section class="card">
            <div class="card-title"><h3>Order details</h3></div>
            <dl class="detail-list">
                <dt>Total</dt><dd><strong>RW <?= e(money($order['total'])) ?></strong></dd>
                <dt>Prescription</dt><dd><?= (int) $order['prescription_required'] === 1 ? 'Required' : 'Not required' ?></dd>
                <dt>Delivery address</dt><dd><?= nl2br(e($order['delivery_address'] ?? 'Not recorded')) ?></dd>
                <?php if ($order['cancel_reason']): ?>
                    <dt>Cancellation reason</dt><dd><?= nl2br(e($order['cancel_reason'])) ?></dd>
                <?php endif; ?>
            </dl>
        </section>

        <section class="card mt-2">
            <div class="card-title"><h3>Medicines ordered</h3></div>
            <div class="table-wrap">
                <table>
                    <thead><tr><th>Medicine</th><th>Qty</th><th>Unit price</th><th class="text-right">Total</th></tr></thead>
                    <tbody>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><?= e($item['medicine_name']) ?></td>
                                <td><?= (int) $item['quantity'] ?></td>
                                <td>RW <?= e(money($item['unit_price'])) ?></td>
                                <td class="text-right">RW <?= e(money((float) $item['quantity'] * (float) $item['unit_price'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <?php if ($canUpload): ?>
            <section class="card mt-2">
                <div class="card-title"><h3>Upload prescription</h3></div>
                <form method="post" action="<?= e(url('prescription-upload.php?order_id=' . (int) $order['order_id'])) ?>"
                      enctype="multipart/form-data" data-validate novalidate>
                    <?= csrf_field() ?>
                    <div class="field">
                        <label for="prescription">PDF, JPG or PNG (max 2 MB)</label>
                        <input id="prescription" name="prescription" type="file" required
                               accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png"
                               data-label="Prescription file">
                    </div>
                    <div class="form-actions mt-1">
                        <button class="btn btn-primary" type="submit">Upload prescription</button>
                    </div>
                </form>
            </section>
        <?php endif; ?>
    </div>

    <div>
        <?php if ($prescriptions): ?>
            <section class="card">
                <div class="card-title"><h3>Prescriptions</h3></div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>File</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            <?php foreach ($prescriptions as $rx): ?>
                                <tr>
                                    <td><?= e($rx['original_name']) ?><br><small class="muted"><?= e($rx['uploaded_at']) ?></small></td>
                                    <td><span class="badge badge-<?= e(str_replace('_', '-', $rx['verification_status'])) ?>"><?= e(status_label($rx['verification_status'])) ?></span>
                                        <?php if ($rx['rejection_reason']): ?>
                                            <br><small class="muted"><?= e($rx['rejection_reason']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><a class="btn btn-secondary btn-small" href="<?= e(url('prescription-file.php?id=' . (int) $rx['prescription_id'])) ?>">Download</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>

        <section class="card mt-2">
            <div class="card-title"><h3>Status timeline</h3></div>
            <ul class="timeline">
                <?php foreach ($history as $event): ?>
                    <li>
                        <strong><?= e(status_label($event['new_status'])) ?></strong>
                        <?php if ($event['change_reason']): ?>
                            <br><span class="small"><?= e($event['change_reason']) ?></span>
                        <?php endif; ?>
                        <small><?= e($event['changed_at']) ?>
                            <?= $event['changed_by_name'] ? ' by ' . e($event['changed_by_name']) : '' ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>

        <?php if ($canCancel): ?>
            <section class="card mt-2">
                <div class="card-title"><h3>Cancel order</h3></div>
                <form method="post" action="<?= e(url('order-action.php')) ?>" data-validate
                      data-confirm="Cancel this order? Reserved stock will be restored.">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="cancel">
                    <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                    <div class="field">
                        <label for="cancel_reason">Reason</label>
                        <textarea id="cancel_reason" name="cancel_reason" required data-label="Reason"
                                  placeholder="Why are you cancelling?"></textarea>
                    </div>
                    <div class="form-actions mt-1">
                        <button class="btn btn-danger" type="submit">Cancel order</button>
                    </div>
                </form>
            </section>
        <?php endif; ?>
    </div>
</div>

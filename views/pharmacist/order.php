<?php
$order = $data['order'];
$items = $data['items'];
$history = $data['history'];
$prescriptions = $data['prescriptions'];
$transitions = allowed_transitions($order['status']);
$sidebarLinks = [
    'dashboard'     => ['label' => 'Overview', 'href' => 'pharmacist/dashboard.php'],
    'inventory'     => ['label' => 'Medicine inventory', 'href' => 'pharmacist/medicines.php'],
    'orders'        => ['label' => 'Order management', 'href' => 'pharmacist/orders.php'],
    'prescriptions' => ['label' => 'Prescription review', 'href' => 'pharmacist/prescriptions.php'],
    'customers'     => ['label' => 'Customers', 'href' => 'pharmacist/customers.php'],
    'profile'       => ['label' => 'Profile', 'href' => 'profile.php'],
];
$activeKey = 'orders';
$sidebarTitle = 'Pharmacist menu';
?>
<div class="dashboard-shell">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <div>
        <div class="section-heading">
            <div>
                <h2>Order #<?= (int) $order['order_id'] ?></h2>
                <p>Customer: <?= e($order['customer_name']) ?> (<?= e($order['customer_email']) ?>)</p>
            </div>
            <div class="btn-row">
                <span class="<?= e(status_class($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span>
                <a class="btn btn-secondary" href="<?= e(url('pharmacist/orders.php')) ?>">Back to orders</a>
            </div>
        </div>

        <div class="grid grid-2">
            <div>
                <section class="card">
                    <div class="card-title"><h3>Order details</h3></div>
                    <dl class="detail-list">
                        <dt>Placed on</dt><dd><?= e($order['order_date']) ?></dd>
                        <dt>Total</dt><dd><strong>RW <?= e(money($order['total'])) ?></strong></dd>
                        <dt>Prescription</dt><dd><?= (int) $order['prescription_required'] === 1 ? 'Required' : 'Not required' ?></dd>
                        <dt>Stock reserved</dt><dd><?= (int) $order['stock_reserved'] === 1 ? 'Yes' : 'No (restored)' ?></dd>
                        <dt>Delivery address</dt><dd><?= nl2br(e($order['delivery_address'] ?? 'Not recorded')) ?></dd>
                        <?php if ($order['cancel_reason']): ?>
                            <dt>Cancel / reject reason</dt><dd><?= nl2br(e($order['cancel_reason'])) ?></dd>
                        <?php endif; ?>
                    </dl>
                </section>

                <section class="card mt-2">
                    <div class="card-title"><h3>Change status</h3></div>
                    <?php if (!$transitions): ?>
                        <div class="alert alert-info">This order is in a final state.</div>
                    <?php else: ?>
                        <form method="post" action="<?= e(url('order-action.php')) ?>" data-validate novalidate>
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="update_status">
                            <input type="hidden" name="order_id" value="<?= (int) $order['order_id'] ?>">
                            <div class="field">
                                <label for="status">New status</label>
                                <select id="status" name="status" required data-label="New status">
                                    <?php foreach ($transitions as $next): ?>
                                        <option value="<?= e($next) ?>"><?= e(status_label($next)) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="field mt-1">
                                <label for="reason">Reason (required for cancel / reject)</label>
                                <textarea id="reason" name="reason" data-label="Reason"
                                          placeholder="Optional note for the audit trail"></textarea>
                            </div>
                            <div class="form-actions mt-1">
                                <button class="btn btn-primary" type="submit">Update status</button>
                            </div>
                        </form>
                    <?php endif; ?>
                    <p class="small muted mt-1">Dispatch is blocked until every required prescription is approved.</p>
                </section>

                <section class="card mt-2">
                    <div class="card-title"><h3>Prescriptions</h3></div>
                    <?php if (!$prescriptions): ?>
                        <p class="muted">No prescription uploaded.</p>
                    <?php else: ?>
                        <?php foreach ($prescriptions as $rx): ?>
                            <div class="card" style="box-shadow:none;">
                                <strong><?= e($rx['original_name']) ?></strong>
                                <span class="badge badge-<?= e(str_replace('_', '-', $rx['verification_status'])) ?>"><?= e(status_label($rx['verification_status'])) ?></span>
                                <p class="small muted">Uploaded <?= e($rx['uploaded_at']) ?></p>
                                <?php if ($rx['rejection_reason']): ?>
                                    <p class="small">Reason: <?= e($rx['rejection_reason']) ?></p>
                                <?php endif; ?>
                                <div class="btn-row">
                                    <a class="btn btn-secondary btn-small" href="<?= e(url('prescription-file.php?id=' . (int) $rx['prescription_id'])) ?>">Download</a>
                                    <a class="btn btn-primary btn-small" href="<?= e(url('pharmacist/prescriptions.php?order_id=' . (int) $order['order_id'])) ?>">Review</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </section>
            </div>

            <div>
                <section class="card">
                    <div class="card-title"><h3>Items</h3></div>
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Medicine</th><th>Qty</th><th>Unit</th><th class="text-right">Total</th></tr></thead>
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

                <section class="card mt-2">
                    <div class="card-title"><h3>Audit trail</h3></div>
                    <ul class="timeline">
                        <?php foreach ($history as $event): ?>
                            <li>
                                <strong><?= e(status_label($event['new_status'])) ?></strong>
                                <?php if ($event['change_reason']): ?><br><span class="small"><?= e($event['change_reason']) ?></span><?php endif; ?>
                                <small><?= e($event['changed_at']) ?>
                                    <?= $event['changed_by_name'] ? ' by ' . e($event['changed_by_name']) : '' ?></small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            </div>
        </div>
    </div>
</div>

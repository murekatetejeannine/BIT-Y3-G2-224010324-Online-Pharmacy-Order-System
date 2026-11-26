<?php
$prescriptions = $data['prescriptions'];
$orderFilter = $data['order_id'];
$sidebarLinks = [
    'dashboard'     => ['label' => 'Overview', 'href' => 'pharmacist/dashboard.php'],
    'inventory'     => ['label' => 'Medicine inventory', 'href' => 'pharmacist/medicines.php'],
    'orders'        => ['label' => 'Order management', 'href' => 'pharmacist/orders.php'],
    'prescriptions' => ['label' => 'Prescription review', 'href' => 'pharmacist/prescriptions.php'],
    'customers'     => ['label' => 'Customers', 'href' => 'pharmacist/customers.php'],
    'profile'       => ['label' => 'Profile', 'href' => 'profile.php'],
];
$activeKey = 'prescriptions';
$sidebarTitle = 'Pharmacist menu';
?>
<div class="dashboard-shell">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <div>
        <div class="section-heading">
            <div>
                <h2>Prescription review</h2>
                <p>Documents are served from private storage, never from the public folder.</p>
            </div>
        </div>

        <form class="filter-bar card" method="get" action="<?= e(url('pharmacist/prescriptions.php')) ?>">
            <div class="field">
                <label for="order_id">Order ID (optional)</label>
                <input id="order_id" name="order_id" type="number" min="1" value="<?= e((string) $orderFilter) ?>" placeholder="e.g. 2">
            </div>
            <button class="btn btn-primary" type="submit">Filter</button>
            <a class="btn btn-secondary" href="<?= e(url('pharmacist/prescriptions.php')) ?>">Show queue</a>
        </form>

        <div class="card">
            <?php if (!$prescriptions): ?>
                <div class="empty-state">No prescriptions need review.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Order</th><th>Customer</th><th>File</th><th>Uploaded</th><th>Status</th><th>Review</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($prescriptions as $rx): ?>
                                <tr>
                                    <td><a href="<?= e(url('pharmacist/order.php?id=' . (int) $rx['order_id'])) ?>">#<?= (int) $rx['order_id'] ?></a></td>
                                    <td><?= e($rx['customer_name']) ?></td>
                                    <td><?= e($rx['original_name']) ?></td>
                                    <td><?= e($rx['uploaded_at']) ?></td>
                                    <td><span class="badge badge-<?= e(str_replace('_', '-', $rx['verification_status'])) ?>"><?= e(status_label($rx['verification_status'])) ?></span></td>
                                    <td>
                                        <?php if (in_array($rx['verification_status'], ['approved', 'rejected'], true)): ?>
                                            <span class="muted small">Reviewed</span>
                                        <?php else: ?>
                                            <form method="post" action="<?= e(url('prescription-review.php')) ?>" data-validate novalidate>
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="review">
                                                <input type="hidden" name="prescription_id" value="<?= (int) $rx['prescription_id'] ?>">
                                                <input type="hidden" name="order_id" value="<?= (int) $rx['order_id'] ?>">
                                                <div class="field">
                                                    <select name="verification_status" required data-label="Decision">
                                                        <?php if ($rx['verification_status'] === 'pending'): ?>
                                                            <option value="under_verification">Start verification</option>
                                                        <?php endif; ?>
                                                        <option value="approved">Approve</option>
                                                        <option value="rejected">Reject</option>
                                                    </select>
                                                </div>
                                                <div class="field mt-1">
                                                    <input name="rejection_reason" type="text" placeholder="Reason if rejecting" data-label="Reason">
                                                </div>
                                                <div class="form-actions mt-1">
                                                    <button class="btn btn-primary btn-small" type="submit">Save decision</button>
                                                    <a class="btn btn-secondary btn-small" href="<?= e(url('prescription-file.php?id=' . (int) $rx['prescription_id'])) ?>">View file</a>
                                                </div>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

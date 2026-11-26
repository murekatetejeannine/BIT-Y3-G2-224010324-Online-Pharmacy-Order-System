<?php
$orders = $data['orders'];
$status = $data['status'];
$search = $data['search'];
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
                <h2>Order management</h2>
                <p>Review, verify and move orders through the workflow.</p>
            </div>
        </div>

        <form class="filter-bar card" method="get" action="<?= e(url('pharmacist/orders.php')) ?>">
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status">
                    <option value="">All statuses</option>
                    <?php foreach (order_statuses() as $option): ?>
                        <option value="<?= e($option) ?>" <?= $status === $option ? 'selected' : '' ?>>
                            <?= e(status_label($option)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="field">
                <label for="search">Customer / order</label>
                <input id="search" name="search" type="search" value="<?= e($search) ?>" placeholder="Name, email or order ID">
            </div>
            <button class="btn btn-primary" type="submit">Filter</button>
            <a class="btn btn-secondary" href="<?= e(url('pharmacist/orders.php')) ?>">Reset</a>
        </form>

        <div class="card">
            <?php if (!$orders): ?>
                <div class="empty-state">No orders match these filters.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Order</th><th>Customer</th><th>Date</th><th>Total</th><th>Status</th><th>Rx</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><strong>#<?= (int) $order['order_id'] ?></strong></td>
                                    <td><?= e($order['customer_name']) ?><br><small class="muted"><?= e($order['customer_email']) ?></small></td>
                                    <td><?= e($order['order_date']) ?></td>
                                    <td>RW <?= e(money($order['total'])) ?></td>
                                    <td><span class="<?= e(status_class($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span></td>
                                    <td><?= (int) $order['prescription_required'] === 1 ? 'Yes' : 'No' ?></td>
                                    <td><a class="btn btn-secondary btn-small" href="<?= e(url('pharmacist/order.php?id=' . (int) $order['order_id'])) ?>">Open</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

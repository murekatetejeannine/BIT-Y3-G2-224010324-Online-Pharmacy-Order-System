<?php
$customer = $data['customer'];
$orders = $data['orders'];
$addresses = $data['addresses'];
$stats = $data['stats'];
$sidebarLinks = [
    'dashboard'     => ['label' => 'Overview', 'href' => 'pharmacist/dashboard.php'],
    'inventory'     => ['label' => 'Medicine inventory', 'href' => 'pharmacist/medicines.php'],
    'orders'        => ['label' => 'Order management', 'href' => 'pharmacist/orders.php'],
    'prescriptions' => ['label' => 'Prescription review', 'href' => 'pharmacist/prescriptions.php'],
    'customers'     => ['label' => 'Customers', 'href' => 'pharmacist/customers.php'],
    'profile'       => ['label' => 'Profile', 'href' => 'profile.php'],
];
$activeKey = 'customers';
$sidebarTitle = 'Pharmacist menu';
?>
<div class="dashboard-shell">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <div>
        <div class="section-heading">
            <div>
                <h2><?= e($customer['username']) ?></h2>
                <p><?= e($customer['email']) ?></p>
            </div>
            <a class="btn btn-secondary" href="<?= e(url('pharmacist/customers.php')) ?>">Back to customers</a>
        </div>

        <div class="grid grid-4">
            <div class="stat-card stat-accent-primary"><div class="stat-label">Orders</div><div class="stat-value"><?= (int) $stats['total'] ?></div></div>
            <div class="stat-card stat-accent-warning"><div class="stat-label">Active</div><div class="stat-value"><?= (int) $stats['active'] ?></div></div>
            <div class="stat-card stat-accent-success"><div class="stat-label">Delivered</div><div class="stat-value"><?= (int) $stats['delivered'] ?></div></div>
            <div class="stat-card stat-accent-info"><div class="stat-label">Spent</div><div class="stat-value" style="font-size:1.5rem;">RW <?= e(money($stats['spent'])) ?></div></div>
        </div>

        <div class="grid grid-2 mt-2">
            <section class="card">
                <div class="card-title"><h3>Order history</h3></div>
                <?php if (!$orders): ?>
                    <div class="empty-state">No orders yet.</div>
                <?php else: ?>
                    <div class="table-wrap">
                        <table>
                            <thead><tr><th>Order</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>#<?= (int) $order['order_id'] ?></td>
                                        <td><?= e($order['order_date']) ?></td>
                                        <td>RW <?= e(money($order['total'])) ?></td>
                                        <td><span class="<?= e(status_class($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span></td>
                                        <td><a class="btn btn-secondary btn-small" href="<?= e(url('pharmacist/order.php?id=' . (int) $order['order_id'])) ?>">Open</a></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>

            <section class="card">
                <div class="card-title"><h3>Saved addresses</h3></div>
                <?php if (!$addresses): ?>
                    <div class="empty-state">No saved addresses.</div>
                <?php else: ?>
                    <?php foreach ($addresses as $address): ?>
                        <div class="card" style="box-shadow:none;">
                            <strong><?= e($address['recipient_name']) ?></strong>
                            <?php if ((int) $address['is_default'] === 1): ?><span class="badge badge-approved">Default</span><?php endif; ?>
                            <p class="small"><?= nl2br(e(CustomerAddress::format($address))) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>
        </div>
    </div>
</div>

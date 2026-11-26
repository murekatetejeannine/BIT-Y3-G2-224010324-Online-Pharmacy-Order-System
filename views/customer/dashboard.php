<?php
$stats = $data['stats'];
$orders = $data['orders'];
$sidebarLinks = [
    'dashboard' => ['label' => 'Overview', 'href' => 'customer/dashboard.php'],
    'orders'    => ['label' => 'My orders', 'href' => 'orders.php'],
    'medicines' => ['label' => 'Medicines', 'href' => 'medicines.php'],
    'cart'      => ['label' => 'Cart', 'href' => 'cart.php'],
    'addresses' => ['label' => 'Addresses', 'href' => 'addresses.php'],
    'profile'   => ['label' => 'Profile', 'href' => 'profile.php'],
];
$activeKey = 'dashboard';
$sidebarTitle = 'Customer menu';
?>
<div class="dashboard-shell">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <div>
        <div class="section-heading">
            <div>
                <h1>Welcome, <?= e(current_user()['username']) ?></h1>
                <p>Here is a live summary of your account.</p>
            </div>
            <a class="btn btn-primary" href="<?= e(url('medicines.php')) ?>">Order medicines</a>
        </div>

        <div class="grid grid-4">
            <div class="stat-card stat-accent-primary"><div class="stat-label">Total orders</div><div class="stat-value"><?= (int) $stats['total'] ?></div></div>
            <div class="stat-card stat-accent-warning"><div class="stat-label">Active orders</div><div class="stat-value"><?= (int) $stats['active'] ?></div></div>
            <div class="stat-card stat-accent-success"><div class="stat-label">Delivered</div><div class="stat-value"><?= (int) $stats['delivered'] ?></div></div>
            <div class="stat-card stat-accent-info"><div class="stat-label">Total spent</div><div class="stat-value" style="font-size:1.5rem;">RW <?= e(money($stats['spent'])) ?></div></div>
        </div>

        <section class="card mt-2">
            <div class="card-title">
                <h3>Recent orders</h3>
                <a class="small" href="<?= e(url('orders.php')) ?>">View all</a>
            </div>
            <?php if (!$orders): ?>
                <div class="empty-state">No orders yet.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Order</th><th>Date</th><th>Total</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            <?php foreach (array_slice($orders, 0, 5) as $order): ?>
                                <tr>
                                    <td>#<?= (int) $order['order_id'] ?></td>
                                    <td><?= e($order['order_date']) ?></td>
                                    <td>RW <?= e(money($order['total'])) ?></td>
                                    <td><span class="<?= e(status_class($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span></td>
                                    <td><a class="btn btn-secondary btn-small" href="<?= e(url('order.php?id=' . (int) $order['order_id'])) ?>">Details</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </div>
</div>

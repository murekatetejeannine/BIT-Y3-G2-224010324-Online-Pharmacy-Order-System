<?php
$customers = $data['customers'];
$search = $data['search'];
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
                <h2>Customers</h2>
                <p>View registered customers and their order history.</p>
            </div>
        </div>

        <form class="filter-bar card" method="get" action="<?= e(url('pharmacist/customers.php')) ?>">
            <div class="field">
                <label for="search">Search</label>
                <input id="search" name="search" type="search" value="<?= e($search) ?>" placeholder="Username or email">
            </div>
            <button class="btn btn-primary" type="submit">Search</button>
            <a class="btn btn-secondary" href="<?= e(url('pharmacist/customers.php')) ?>">Reset</a>
        </form>

        <div class="card">
            <?php if (!$customers): ?>
                <div class="empty-state">No customers found.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Customer</th><th>Email</th><th>Joined</th><th>Orders</th><th>Spent</th><th></th></tr></thead>
                        <tbody>
                            <?php foreach ($customers as $customer): ?>
                                <tr>
                                    <td><strong><?= e($customer['username']) ?></strong></td>
                                    <td><?= e($customer['email']) ?></td>
                                    <td><?= e($customer['created_at']) ?></td>
                                    <td><?= (int) $customer['order_count'] ?></td>
                                    <td>RW <?= e(money($customer['spent'])) ?></td>
                                    <td><a class="btn btn-secondary btn-small" href="<?= e(url('pharmacist/customer.php?id=' . (int) $customer['user_id'])) ?>">View</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
$medicines = $data['medicines'];
$search = $data['search'];
$sidebarLinks = [
    'dashboard'     => ['label' => 'Overview', 'href' => 'pharmacist/dashboard.php'],
    'inventory'     => ['label' => 'Medicine inventory', 'href' => 'pharmacist/medicines.php'],
    'orders'        => ['label' => 'Order management', 'href' => 'pharmacist/orders.php'],
    'prescriptions' => ['label' => 'Prescription review', 'href' => 'pharmacist/prescriptions.php'],
    'customers'     => ['label' => 'Customers', 'href' => 'pharmacist/customers.php'],
    'profile'       => ['label' => 'Profile', 'href' => 'profile.php'],
];
$activeKey = 'inventory';
$sidebarTitle = 'Pharmacist menu';
?>
<div class="dashboard-shell">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <div>
        <div class="section-heading">
            <div>
                <h2>Medicine inventory</h2>
                <p>Soft-deactivate items used by past orders; hard delete is allowed only when unused.</p>
            </div>
            <a class="btn btn-primary" href="<?= e(url('pharmacist/medicine-form.php')) ?>">Add medicine</a>
        </div>

        <form class="filter-bar card" method="get" action="<?= e(url('pharmacist/medicines.php')) ?>">
            <div class="field">
                <label for="search">Search catalogue</label>
                <input id="search" name="search" type="search" value="<?= e($search) ?>" placeholder="Medicine name">
            </div>
            <button class="btn btn-primary" type="submit">Search</button>
            <a class="btn btn-secondary" href="<?= e(url('pharmacist/medicines.php')) ?>">Reset</a>
        </form>

        <div class="card">
            <?php if (!$medicines): ?>
                <div class="empty-state">No medicines found.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>ID</th><th>Name</th><th>Price</th><th>Stock</th><th>Rx</th><th>Status</th><th>Actions</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($medicines as $medicine): ?>
                                <?php $stock = (int) $medicine['stock']; ?>
                                <tr>
                                    <td>#<?= (int) $medicine['medicine_id'] ?></td>
                                    <td><strong><?= e($medicine['name']) ?></strong></td>
                                    <td>RW <?= e(money($medicine['price'])) ?></td>
                                    <td class="<?= $stock === 0 ? 'stock-out' : ($stock <= low_stock_threshold() ? 'stock-low' : 'stock-ok') ?>"><?= $stock ?></td>
                                    <td><?= (int) $medicine['requires_prescription'] === 1 ? 'Yes' : 'No' ?></td>
                                    <td>
                                        <span class="badge <?= (int) $medicine['is_active'] === 1 ? 'badge-approved' : 'badge-cancelled' ?>">
                                            <?= (int) $medicine['is_active'] === 1 ? 'Active' : 'Inactive' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="table-actions">
                                            <a class="btn btn-secondary btn-small" href="<?= e(url('pharmacist/medicine-form.php?id=' . (int) $medicine['medicine_id'])) ?>">Edit</a>
                                            <form method="post" action="<?= e(url('medicine-action.php')) ?>">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="toggle">
                                                <input type="hidden" name="medicine_id" value="<?= (int) $medicine['medicine_id'] ?>">
                                                <button class="btn btn-secondary btn-small" type="submit">
                                                    <?= (int) $medicine['is_active'] === 1 ? 'Deactivate' : 'Activate' ?>
                                                </button>
                                            </form>
                                            <form method="post" action="<?= e(url('medicine-action.php')) ?>" data-confirm="Permanently delete <?= e($medicine['name']) ?> if unused; otherwise it will be deactivated.">
                                                <?= csrf_field() ?>
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="medicine_id" value="<?= (int) $medicine['medicine_id'] ?>">
                                                <button class="btn btn-danger btn-small" type="submit">Delete</button>
                                            </form>
                                        </div>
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

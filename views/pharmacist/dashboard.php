<?php
$stats = $data['orderStats'];
$inventory = $data['inventory'];
$sidebarLinks = [
    'dashboard'     => ['label' => 'Overview', 'href' => 'pharmacist/dashboard.php'],
    'inventory'     => ['label' => 'Medicine inventory', 'href' => 'pharmacist/medicines.php'],
    'orders'        => ['label' => 'Order management', 'href' => 'pharmacist/orders.php'],
    'prescriptions' => ['label' => 'Prescription review', 'href' => 'pharmacist/prescriptions.php'],
    'customers'     => ['label' => 'Customers', 'href' => 'pharmacist/customers.php'],
    'profile'       => ['label' => 'Profile', 'href' => 'profile.php'],
];
$activeKey = 'dashboard';
$sidebarTitle = 'Pharmacist menu';
?>
<div class="dashboard-shell">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <div>
        <div class="section-heading">
            <div>
                <h1>Pharmacist dashboard</h1>
                <p>Operational figures calculated directly from the database.</p>
            </div>
            <a class="btn btn-primary" href="<?= e(url('pharmacist/orders.php')) ?>">Process orders</a>
        </div>

        <div class="grid grid-4">
            <div class="stat-card stat-accent-primary"><div class="stat-label">Total orders</div><div class="stat-value"><?= (int) $stats['total'] ?></div></div>
            <div class="stat-card stat-accent-warning"><div class="stat-label">Awaiting prescription</div><div class="stat-value"><?= (int) $stats['awaiting_prescription'] ?></div></div>
            <div class="stat-card stat-accent-info"><div class="stat-label">Under verification</div><div class="stat-value"><?= (int) $stats['under_verification'] ?></div></div>
            <div class="stat-card stat-accent-success"><div class="stat-label">Revenue</div><div class="stat-value" style="font-size:1.5rem;">RW <?= e(money($stats['revenue'])) ?></div></div>
        </div>

        <div class="grid grid-3 mt-2">
            <div class="stat-card stat-accent-primary"><div class="stat-label">Medicines in catalogue</div><div class="stat-value"><?= (int) $inventory['total'] ?></div></div>
            <div class="stat-card stat-accent-warning"><div class="stat-label">Low stock items</div><div class="stat-value"><?= (int) $inventory['low'] ?></div></div>
            <div class="stat-card stat-accent-danger"><div class="stat-label">Out of stock</div><div class="stat-value"><?= (int) $inventory['out'] ?></div></div>
        </div>

        <div class="grid grid-2 mt-2">
            <section class="card">
                <div class="card-title"><h3>Work queue</h3></div>
                <dl class="detail-list">
                    <dt>Pending orders</dt><dd><?= (int) $stats['pending'] ?></dd>
                    <dt>Dispatched</dt><dd><?= (int) $stats['dispatched'] ?></dd>
                    <dt>Delivered</dt><dd><?= (int) $stats['delivered'] ?></dd>
                    <dt>Cancelled / rejected</dt><dd><?= (int) $stats['cancelled'] ?></dd>
                    <dt>Orders today</dt><dd><?= (int) $stats['today'] ?></dd>
                    <dt>Prescriptions to review</dt><dd><?= (int) $data['pendingPrescriptions'] ?></dd>
                    <dt>Registered customers</dt><dd><?= (int) $data['customers'] ?></dd>
                </dl>
            </section>

            <section class="card">
                <div class="card-title"><h3>Quick actions</h3></div>
                <div class="btn-row">
                    <a class="btn btn-primary" href="<?= e(url('pharmacist/medicines.php')) ?>">Manage inventory</a>
                    <a class="btn btn-secondary" href="<?= e(url('pharmacist/prescriptions.php')) ?>">Verify prescriptions</a>
                    <a class="btn btn-secondary" href="<?= e(url('pharmacist/customers.php')) ?>">View customers</a>
                    <a class="btn btn-secondary" href="<?= e(url('pharmacist/medicine-form.php')) ?>">Add medicine</a>
                </div>
            </section>
        </div>
    </div>
</div>

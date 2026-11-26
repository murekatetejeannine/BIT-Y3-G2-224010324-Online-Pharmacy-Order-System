<?php
$status = $data['status'];
$orders = $data['orders'];
?>
<div class="section-heading">
    <div>
        <h2>My orders</h2>
        <p>All orders are loaded from the database.</p>
    </div>
    <a class="btn btn-primary" href="<?= e(url('medicines.php')) ?>">Order again</a>
</div>

<form class="filter-bar card" method="get" action="<?= e(url('orders.php')) ?>">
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
    <button class="btn btn-primary" type="submit">Filter</button>
    <a class="btn btn-secondary" href="<?= e(url('orders.php')) ?>">Reset</a>
</form>

<div class="card">
    <?php if (!$orders): ?>
        <div class="empty-state">No orders found for this filter.</div>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Order</th><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><strong>#<?= (int) $order['order_id'] ?></strong></td>
                            <td><?= e($order['order_date']) ?></td>
                            <td><?= count(Order::items((int) $order['order_id'])) ?></td>
                            <td>RW <?= e(money($order['total'])) ?></td>
                            <td><span class="<?= e(status_class($order['status'])) ?>"><?= e(status_label($order['status'])) ?></span></td>
                            <td><a class="btn btn-secondary btn-small" href="<?= e(url('order.php?id=' . (int) $order['order_id'])) ?>">Details</a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

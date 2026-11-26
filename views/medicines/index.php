<?php
/** Catalogue with server-side filters plus live client-side suggestions. */
$filters = $data;
?>
<div class="section-heading">
    <div>
        <h2>Medicine catalogue</h2>
        <p><?= count($filters['medicines']) ?> medicine(s) found</p>
    </div>
</div>

<form class="filter-bar card" method="get" action="<?= e(url('medicines.php')) ?>">
    <div class="field">
        <label for="search">Search</label>
        <input id="search" name="search" type="search" value="<?= e($filters['search']) ?>"
               placeholder="Name or description">
    </div>
    <div class="field">
        <label for="requires_prescription">Prescription</label>
        <select id="requires_prescription" name="requires_prescription">
            <option value="">All</option>
            <option value="1" <?= $filters['rx'] === '1' ? 'selected' : '' ?>>Required</option>
            <option value="0" <?= $filters['rx'] === '0' ? 'selected' : '' ?>>Not required</option>
        </select>
    </div>
    <div class="field">
        <label for="availability">Availability</label>
        <select id="availability" name="availability">
            <option value="">All</option>
            <option value="in_stock" <?= $filters['availability'] === 'in_stock' ? 'selected' : '' ?>>In stock</option>
            <option value="low_stock" <?= $filters['availability'] === 'low_stock' ? 'selected' : '' ?>>Low stock</option>
            <option value="out_of_stock" <?= $filters['availability'] === 'out_of_stock' ? 'selected' : '' ?>>Out of stock</option>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">Apply filters</button>
    <a class="btn btn-secondary" href="<?= e(url('medicines.php')) ?>">Reset</a>
</form>

<?php if (!$filters['medicines']): ?>
    <div class="card empty-state">No medicines match your search.</div>
<?php else: ?>
    <div class="grid grid-3">
        <?php foreach ($filters['medicines'] as $medicine): ?>
            <?php $stock = (int) $medicine['stock']; ?>
            <article class="medicine-card">
                <div class="medicine-meta">
                    <?php if ((int) $medicine['requires_prescription'] === 1): ?>
                        <span class="badge badge-under-verification">Prescription required</span>
                    <?php else: ?>
                        <span class="badge badge-approved">No prescription</span>
                    <?php endif; ?>
                    <span class="small <?= $stock === 0 ? 'stock-out' : ($stock <= low_stock_threshold() ? 'stock-low' : 'stock-ok') ?>">
                        <?= $stock === 0 ? 'Out of stock' : $stock . ' in stock' ?>
                    </span>
                </div>
                <h3><?= e($medicine['name']) ?></h3>
                <p><?= e(mb_substr($medicine['description'], 0, 110)) ?><?= mb_strlen($medicine['description']) > 110 ? '...' : '' ?></p>
                <span class="medicine-price">RW <?= e(money($medicine['price'])) ?></span>
                <a class="btn btn-primary btn-small" href="<?= e(url('medicine.php?id=' . (int) $medicine['medicine_id'])) ?>">View details</a>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

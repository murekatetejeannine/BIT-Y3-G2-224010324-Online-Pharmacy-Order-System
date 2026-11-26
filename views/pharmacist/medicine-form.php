<?php
$medicine = $data['medicine'];
$errors = AuthController::takeErrors();
$isEdit = $medicine !== null;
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

function form_value(string $key, ?array $medicine): string
{
    $old = $_SESSION['old'] ?? [];
    if (array_key_exists($key, $old)) {
        return e((string) $old[$key]);
    }
    return e($medicine[$key] ?? '');
}
?>
<div class="dashboard-shell">
    <?php require __DIR__ . '/../layouts/sidebar.php'; ?>

    <div>
        <div class="section-heading">
            <div>
                <h2><?= $isEdit ? 'Edit medicine' : 'Add medicine' ?></h2>
                <p>All fields are validated again on the server.</p>
            </div>
            <a class="btn btn-secondary" href="<?= e(url('pharmacist/medicines.php')) ?>">Back to inventory</a>
        </div>

        <section class="card" style="max-width:760px;">
            <form method="post" action="<?= e(url('medicine-action.php')) ?>" data-validate novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="medicine_id" value="<?= $isEdit ? (int) $medicine['medicine_id'] : 0 ?>">

                <div class="form-grid">
                    <div class="field <?= isset($errors['name']) ? 'has-error' : '' ?>">
                        <label for="name">Medicine name</label>
                        <input id="name" name="name" type="text" required minlength="3"
                               data-label="Medicine name" value="<?= form_value('name', $medicine) ?>">
                        <?php if (isset($errors['name'])): ?><span class="field-error"><?= e($errors['name']) ?></span><?php endif; ?>
                    </div>

                    <div class="field <?= isset($errors['description']) ? 'has-error' : '' ?>">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" required minlength="10"
                                  data-label="Description"><?= form_value('description', $medicine) ?></textarea>
                        <?php if (isset($errors['description'])): ?><span class="field-error"><?= e($errors['description']) ?></span><?php endif; ?>
                    </div>

                    <div class="form-row">
                        <div class="field <?= isset($errors['price']) ? 'has-error' : '' ?>">
                            <label for="price">Price (RW)</label>
                            <input id="price" name="price" type="number" step="0.01" min="0" required
                                   data-label="Price" value="<?= form_value('price', $medicine) ?>">
                            <?php if (isset($errors['price'])): ?><span class="field-error"><?= e($errors['price']) ?></span><?php endif; ?>
                        </div>
                        <div class="field <?= isset($errors['stock']) ? 'has-error' : '' ?>">
                            <label for="stock">Stock</label>
                            <input id="stock" name="stock" type="number" min="0" required data-integer
                                   data-label="Stock" value="<?= form_value('stock', $medicine) ?>">
                            <?php if (isset($errors['stock'])): ?><span class="field-error"><?= e($errors['stock']) ?></span><?php endif; ?>
                        </div>
                    </div>

                    <label class="checkbox-field">
                        <input type="checkbox" name="requires_prescription" value="1"
                               <?= (($_SESSION['old']['requires_prescription'] ?? null) ?? ($medicine['requires_prescription'] ?? 0)) ? 'checked' : '' ?>>
                        Requires a prescription
                    </label>
                </div>

                <div class="form-actions mt-2">
                    <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Update medicine' : 'Add medicine' ?></button>
                    <a class="btn btn-secondary" href="<?= e(url('pharmacist/medicines.php')) ?>">Cancel</a>
                </div>
            </form>
        </section>
    </div>
</div>
<?php unset($_SESSION['old']); ?>

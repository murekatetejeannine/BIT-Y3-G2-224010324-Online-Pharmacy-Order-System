<?php
$account = $data['account'];
$errors = AuthController::takeErrors();
?>
<div class="section-heading">
    <div>
        <h2>My profile</h2>
        <p>Update your account details and password.</p>
    </div>
</div>

<div class="grid grid-2">
    <section class="card">
        <div class="card-title"><h3>Account details</h3></div>
        <form method="post" action="<?= e(url('profile-action.php')) ?>" data-validate novalidate>
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="update">

            <div class="form-grid">
                <div class="field <?= isset($errors['username']) ? 'has-error' : '' ?>">
                    <label for="username">Username</label>
                    <input id="username" name="username" type="text" required minlength="3"
                           data-label="Username" value="<?= old_value('username', $account['username']) ?>">
                    <?php if (isset($errors['username'])): ?><span class="field-error"><?= e($errors['username']) ?></span><?php endif; ?>
                </div>
                <div class="field <?= isset($errors['email']) ? 'has-error' : '' ?>">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" required data-label="Email"
                           value="<?= old_value('email', $account['email']) ?>">
                    <?php if (isset($errors['email'])): ?><span class="field-error"><?= e($errors['email']) ?></span><?php endif; ?>
                </div>
            </div>

            <div class="divider"></div>
            <p class="small muted">Leave password fields blank to keep your current password.</p>
            <div class="form-grid">
                <div class="field <?= isset($errors['current_password']) ? 'has-error' : '' ?>">
                    <label for="current_password">Current password</label>
                    <input id="current_password" name="current_password" type="password" data-label="Current password">
                    <?php if (isset($errors['current_password'])): ?><span class="field-error"><?= e($errors['current_password']) ?></span><?php endif; ?>
                </div>
                <div class="field <?= isset($errors['new_password']) ? 'has-error' : '' ?>">
                    <label for="new_password">New password</label>
                    <input id="new_password" name="new_password" type="password" minlength="8" data-label="New password">
                    <?php if (isset($errors['new_password'])): ?><span class="field-error"><?= e($errors['new_password']) ?></span><?php endif; ?>
                </div>
                <div class="field <?= isset($errors['confirm_password']) ? 'has-error' : '' ?>">
                    <label for="confirm_password">Confirm new password</label>
                    <input id="confirm_password" name="confirm_password" type="password"
                           data-label="Confirm new password" data-match="new_password">
                    <?php if (isset($errors['confirm_password'])): ?><span class="field-error"><?= e($errors['confirm_password']) ?></span><?php endif; ?>
                </div>
            </div>

            <div class="form-actions mt-2">
                <button class="btn btn-primary" type="submit">Save changes</button>
            </div>
        </form>
    </section>

    <aside>
        <section class="card">
            <div class="card-title"><h3>Account summary</h3></div>
            <dl class="detail-list">
                <dt>Role</dt><dd><?= e(status_label($account['role'])) ?></dd>
                <dt>Member since</dt><dd><?= e($account['created_at']) ?></dd>
                <dt>Saved addresses</dt><dd><?= count($data['addresses']) ?></dd>
            </dl>
            <?php if (current_role() === 'customer'): ?>
                <div class="divider"></div>
                <dl class="detail-list">
                    <dt>Total orders</dt><dd><?= (int) $data['orders']['total'] ?></dd>
                    <dt>Active</dt><dd><?= (int) $data['orders']['active'] ?></dd>
                    <dt>Delivered</dt><dd><?= (int) $data['orders']['delivered'] ?></dd>
                    <dt>Total spent</dt><dd>RW <?= e(money($data['orders']['spent'])) ?></dd>
                </dl>
                <div class="form-actions mt-2">
                    <a class="btn btn-secondary" href="<?= e(url('addresses.php')) ?>">Manage addresses</a>
                </div>
            <?php endif; ?>
        </section>
    </aside>
</div>

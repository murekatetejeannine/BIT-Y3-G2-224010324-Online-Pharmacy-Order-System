<?php $errors = AuthController::takeErrors(); ?>
<div class="auth-card card">
    <div class="card-title">
        <h2>Create account</h2>
        <a class="small" href="<?= e(url('login.php')) ?>">Already registered?</a>
    </div>

    <form method="post" action="<?= e(url('auth-action.php')) ?>" data-validate novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="register">

        <div class="form-grid">
            <div class="field <?= isset($errors['username']) ? 'has-error' : '' ?>">
                <label for="username">Username</label>
                <input id="username" name="username" type="text" required minlength="3"
                       data-label="Username" value="<?= old_value('username') ?>">
                <?php if (isset($errors['username'])): ?>
                    <span class="field-error"><?= e($errors['username']) ?></span>
                <?php endif; ?>
            </div>

            <div class="field <?= isset($errors['email']) ? 'has-error' : '' ?>">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" required
                       data-label="Email" value="<?= old_value('email') ?>">
                <?php if (isset($errors['email'])): ?>
                    <span class="field-error"><?= e($errors['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="field <?= isset($errors['password']) ? 'has-error' : '' ?>">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required minlength="8"
                       data-label="Password" autocomplete="new-password">
                <span class="field-hint">At least 8 characters.</span>
                <?php if (isset($errors['password'])): ?>
                    <span class="field-error"><?= e($errors['password']) ?></span>
                <?php endif; ?>
            </div>

            <div class="field <?= isset($errors['confirm_password']) ? 'has-error' : '' ?>">
                <label for="confirm_password">Confirm password</label>
                <input id="confirm_password" name="confirm_password" type="password" required
                       data-label="Confirm password" data-match="password" autocomplete="new-password">
                <?php if (isset($errors['confirm_password'])): ?>
                    <span class="field-error"><?= e($errors['confirm_password']) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <div class="form-actions mt-2">
            <button class="btn btn-primary btn-block" type="submit">Register</button>
        </div>
    </form>
    <p class="small muted mt-2">Public registration creates customer accounts only.</p>
</div>

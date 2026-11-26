<?php $errors = AuthController::takeErrors(); ?>
<div class="auth-card card">
    <div class="card-title">
        <h2>Log in</h2>
        <a class="small" href="<?= e(url('register.php')) ?>">Need an account?</a>
    </div>

    <form method="post" action="<?= e(url('auth-action.php')) ?>" data-validate novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="login">

        <div class="form-grid">
            <div class="field <?= isset($errors['email']) ? 'has-error' : '' ?>">
                <label for="email">Email address</label>
                <input id="email" name="email" type="email" required
                       data-label="Email" value="<?= old_value('email') ?>"
                       autocomplete="username">
                <?php if (isset($errors['email'])): ?>
                    <span class="field-error"><?= e($errors['email']) ?></span>
                <?php endif; ?>
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required
                       data-label="Password" minlength="8" autocomplete="current-password">
            </div>
        </div>

        <div class="form-actions mt-2">
            <button class="btn btn-primary btn-block" type="submit">Log in</button>
        </div>
    </form>

    <div class="divider"></div>
    <p class="small muted"><strong>Demo accounts:</strong><br>
        Pharmacist: pharmacist@medicare.rw / pharm123<br>
        Customer: john@example.com / cust123</p>
</div>

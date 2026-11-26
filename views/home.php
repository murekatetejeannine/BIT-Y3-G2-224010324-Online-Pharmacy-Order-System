<section class="hero">
    <div class="container">
        <h1>Your health, delivered with care.</h1>
        <p>Browse quality medicines, place an order in minutes and follow it from verification to delivery. Prescription items are checked by a licensed pharmacist before dispatch.</p>
        <div class="btn-row mt-2">
            <a class="btn btn-secondary" href="<?= e(url('medicines.php')) ?>"><?= icon('pill') ?> Browse medicines</a>
            <?php if (!is_logged_in()): ?>
                <a class="btn btn-primary" href="<?= e(url('register.php')) ?>"><?= icon('user-plus') ?> Create an account</a>
            <?php endif; ?>
        </div>
    </div>
</section>

<section class="container" style="padding-bottom: 2rem;">
    <div class="card">
        <div class="card-title">
            <h2>Find a medicine</h2>
            <span class="muted small">Type at least two letters</span>
        </div>
        <div class="filter-bar" style="margin-bottom:0;">
            <div class="search-box">
                <input id="live-search" class="form-control" type="search" name="q"
                       placeholder="Search by medicine name..." autocomplete="off"
                       aria-label="Search medicines">
                <div id="search-suggestions" class="suggestions" aria-live="polite"></div>
            </div>
            <a class="btn btn-primary" href="<?= e(url('medicines.php')) ?>"><?= icon('arrow-right') ?> View catalogue</a>
        </div>
    </div>
</section>

<section class="container">
    <div class="section-heading">
        <div>
            <h2>Why order with us</h2>
            <p>Simple, transparent and secure from start to finish.</p>
        </div>
    </div>
    <div class="grid grid-3">
        <article class="card">
            <div class="feature-icon"><?= icon('shield-check') ?></div>
            <h3>Verified inventory</h3>
            <p class="muted">Every item is stored in a normalized catalogue with live stock levels and current pricing.</p>
        </article>
        <article class="card">
            <div class="feature-icon"><?= icon('clipboard-check') ?></div>
            <h3>Prescription checks</h3>
            <p class="muted">Upload a document, then track its review. Prescription orders cannot be dispatched early.</p>
        </article>
        <article class="card">
            <div class="feature-icon"><?= icon('truck') ?></div>
            <h3>Full order tracking</h3>
            <p class="muted">See your order history, line items and a complete status timeline in one place.</p>
        </article>
    </div>
</section>

<section class="container" style="padding-top: 2rem;">
    <div class="section-heading">
        <div>
            <h2>Popular medicines</h2>
            <p>Prices shown are current and confirmed again at checkout.</p>
        </div>
        <a class="btn btn-secondary" href="<?= e(url('medicines.php')) ?>"><?= icon('arrow-right') ?> See all</a>
    </div>
    <div class="grid grid-3">
        <?php foreach ($featured as $medicine): ?>
            <article class="medicine-card">
                <h3><?= e($medicine['name']) ?></h3>
                <p><?= e(mb_substr($medicine['description'], 0, 90)) ?><?= mb_strlen($medicine['description']) > 90 ? '...' : '' ?></p>
                <div class="medicine-meta">
                    <span class="medicine-price">RW <?= e(money($medicine['price'])) ?></span>
                    <?php if ((int) $medicine['requires_prescription'] === 1): ?>
                        <span class="badge badge-under-verification">Prescription</span>
                    <?php endif; ?>
                </div>
                <a class="btn btn-primary btn-small" href="<?= e(url('medicine.php?id=' . (int) $medicine['medicine_id'])) ?>"><?= icon('chevron-right') ?> View details</a>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php
/** views/layouts/footer.php - shared footer and JavaScript includes. */
unset($_SESSION['old']); // Old form input is one-shot.
?>
    </div>
</main>

<footer class="site-footer">
    <div class="container footer-inner">
        <div>
            <strong>Medicare Online Pharmacy</strong><br>
            <span class="small">Order medicines safely and track every step of your order.</span>
        </div>
        <div class="small">
            <a href="<?= e(url('index.php')) ?>">Home</a> &middot;
            <a href="<?= e(url('medicines.php')) ?>">Medicines</a> &middot;
            <a href="<?= e(url('profile.php')) ?>">Account</a>
        </div>
    </div>
</footer>

<script src="<?= e(url('assets/js/main.js')) ?>"></script>
<script src="<?= e(url('assets/js/validation.js')) ?>"></script>
<script src="<?= e(url('assets/js/search.js')) ?>"></script>
<script src="<?= e(url('assets/js/cart.js')) ?>"></script>
</body>
</html>

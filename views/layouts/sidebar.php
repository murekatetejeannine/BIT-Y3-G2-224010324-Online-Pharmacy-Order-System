<?php
/** views/layouts/sidebar.php - reusable dashboard navigation. */
$sidebarTitle = $sidebarTitle ?? 'Menu';
$activeKey = $activeKey ?? '';
$sidebarIcons = [
    'dashboard'     => 'dashboard',
    'inventory'     => 'box',
    'orders'        => 'clipboard-check',
    'medicines'     => 'pill',
    'cart'          => 'cart',
    'addresses'     => 'map-pin',
    'profile'       => 'user',
    'prescriptions' => 'file-text',
    'customers'     => 'users',
];
?>
<aside class="sidebar" aria-label="<?= e($sidebarTitle) ?> navigation">
    <h3><?= e($sidebarTitle) ?></h3>
    <?php foreach ($sidebarLinks as $key => $link): ?>
        <a class="<?= $key === $activeKey ? 'active' : '' ?>"
           href="<?= e(url($link['href'])) ?>"><?= icon($sidebarIcons[$key] ?? 'chevron-right') ?> <?= e($link['label']) ?></a>
    <?php endforeach; ?>
</aside>

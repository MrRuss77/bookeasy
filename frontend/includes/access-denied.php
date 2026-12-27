<?php
/** "403 Access denied" page, shown by requireAdmin() to logged-in customers. */
require_once __DIR__ . '/functions.php';

$pageTitle = 'Access denied – Book Easy';
require __DIR__ . '/header.php';
?>
<main id="main" class="container">
    <div class="empty-state">
        <span class="icon-box"><?= icon('lock') ?></span>
        <h1 class="empty-state__title">Access denied</h1>
        <p>This page is only for Book Easy administrators.</p>
        <a class="btn btn--primary" href="<?= e(url('pages/dashboard.php')) ?>">Go to My Dashboard</a>
    </div>
</main>
<?php require __DIR__ . '/footer.php'; ?>

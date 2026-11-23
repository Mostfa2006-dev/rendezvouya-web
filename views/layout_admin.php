<?php
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/sidebar.php';
require __DIR__ . '/partials/header.php';
?>
<main class="admin-content">
    <?= $content ?? '' ?>
</main>
<?php
require __DIR__ . '/partials/footer.php';
require __DIR__ . '/partials/scripts.php';

<?php
require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/partials/sidebar.php';
require_once __DIR__ . '/partials/header.php';
?>
<main class="admin-content">
    <?= $content ?? '' ?>
</main>
<?php
require_once __DIR__ . '/partials/footer.php';
require_once __DIR__ . '/partials/scripts.php';

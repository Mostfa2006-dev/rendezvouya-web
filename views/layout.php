<?php
require_once __DIR__ . '/includes/head.php';
require_once __DIR__ . '/includes/spinner.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main id="top" class="main-content">
    <div class="container">
        <?= $content ?? '' ?>
    </div>
</main>
<?php
require_once __DIR__ . '/includes/footer.php';
require_once __DIR__ . '/includes/scripts.php';

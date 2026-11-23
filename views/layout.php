<?php
require __DIR__ . '/includes/head.php';
require __DIR__ . '/includes/spinner.php';
require __DIR__ . '/includes/navbar.php';
?>
<main id="top" class="fo-main">
    <div class="container">
        <?= $content ?? '' ?>
    </div>
</main>
<?php
require __DIR__ . '/includes/footer.php';
require __DIR__ . '/includes/scripts.php';

<?php
$adminName = htmlspecialchars((string) ($_SESSION['full_name'] ?? ($_SESSION['username'] ?? 'Admin')), ENT_QUOTES, 'UTF-8');
?>
<header class="admin-topbar">
    <div class="topbar-left">
        <span class="env-tag">BACKOFFICE</span>
        <h1 class="topbar-title"><?= htmlspecialchars((string) ($pageHeading ?? 'Console d\'Administration'), ENT_QUOTES, 'UTF-8') ?></h1>
    </div>
    <div class="topbar-right">
        <span class="admin-pill">
            <i class="fa-solid fa-user-shield"></i> <?= $adminName ?> (ADMIN)
        </span>
        <form method="POST" action="index.php?action=logout" class="inline-form">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>">
            <button type="submit" class="btn-admin-logout">
                <i class="fa-solid fa-power-off"></i> Déconnexion
            </button>
        </form>
    </div>
</header>

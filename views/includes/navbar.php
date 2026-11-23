<?php
if (!function_exists('navActive')) {
    function navActive(string $page, string $currentPage): string
    {
        return $page === $currentPage ? 'active' : '';
    }
}

$isLogged = isset($_SESSION['user_id'], $_SESSION['role']);
$currentPage = (string) ($currentPage ?? 'login');
$displayName = htmlspecialchars((string) ($_SESSION['full_name'] ?? ($_SESSION['username'] ?? '')), ENT_QUOTES, 'UTF-8');
$displayRole = htmlspecialchars((string) ($_SESSION['role'] ?? 'user'), ENT_QUOTES, 'UTF-8');
$cartCount = (int) ($cartCount ?? 0);
?>
<header class="fo-navbar">
    <div class="container nav-inner">
        <a href="index.php?action=<?= $isLogged ? 'directory' : 'login' ?>" class="brand-logo">
            <span class="brand-icon"><img src="assets/img/brand-icon.png" alt="Rendezvouya"></span>
            <span>Rendezvouya <small class="env-pill">Votre espace santé</small></span>
        </a>

        <nav class="nav-links" aria-label="Navigation principale">
            <?php if ($isLogged): ?>
                <a href="index.php?action=directory" class="nav-link <?= navActive('directory', $currentPage) ?>">
                    <i class="fa-solid fa-user-doctor"></i> Médecins & RDV
                </a>
                <a href="index.php?action=assistant" class="nav-link <?= navActive('assistant', $currentPage) ?>">
                    <i class="fa-solid fa-robot"></i> Assistant IA
                </a>
                <a href="index.php?action=user_space" class="nav-link <?= navActive('user_space', $currentPage) ?>">
                    <i class="fa-solid fa-file-medical"></i> Ma Fiche
                </a>
                <a href="index.php?action=offers" class="nav-link <?= navActive('offers', $currentPage) ?>">
                    <i class="fa-solid fa-hospital"></i> Cliniques & Offres
                </a>
                <a href="index.php?action=store" class="nav-link <?= navActive('store', $currentPage) ?>">
                    <i class="fa-solid fa-cart-shopping"></i> Parapharmacie
                    <?php if ($cartCount > 0): ?>
                        <span class="cart-badge"><?= $cartCount ?></span>
                    <?php endif; ?>
                </a>
                <?php if ($displayRole === 'admin'): ?>
                    <a href="index.php?action=admin_space" class="nav-link nav-admin-btn">
                        <i class="fa-solid fa-shield-halved"></i> Back Office
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <a href="index.php?action=login" class="nav-link <?= navActive('login', $currentPage) ?>">
                    <i class="fa-solid fa-right-to-bracket"></i> Connexion
                </a>
                <a href="index.php?action=register" class="nav-link <?= navActive('register', $currentPage) ?>">
                    <i class="fa-solid fa-user-plus"></i> Inscription
                </a>
            <?php endif; ?>
        </nav>

        <?php if ($isLogged): ?>
            <div class="nav-user-actions">
                <div class="user-badge">
                    <span class="user-name"><?= $displayName ?></span>
                    <span class="role-badge role-<?= $displayRole ?>"><?= strtoupper($displayRole) ?></span>
                </div>
                <form method="POST" action="index.php?action=logout" class="inline-form">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars((string) ($csrfToken ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="fa-solid fa-power-off"></i> Déconnexion
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</header>

<?php
if (!function_exists('isActive')) {
    function isActive(string $tab, string $currentTab): string
    {
        return $tab === $currentTab ? 'active' : '';
    }
}

$activeTab = (string) ($activeTab ?? 'users');
?>
<aside class="admin-sidebar">
    <div class="sidebar-brand">
        <img src="assets/img/brand-icon.png" alt="Rendezvouya" style="width:36px;height:36px;border-radius:10px;">
        <div>
            <strong>Rendezvouya</strong>
            <small>Administration MVC</small>
        </div>
    </div>

    <div class="sidebar-section">GESTION UTILISATEURS</div>
    <nav class="sidebar-nav">
        <a href="index.php?action=admin_space&tab=users" class="sidebar-link <?= isActive('users', $activeTab) ?>">
            <i class="fa-solid fa-users-gear"></i> Utilisateurs &amp; Rôles (CRUD)
        </a>

        <div class="sidebar-section">MODULES MÉTIERS</div>
        <a href="index.php?action=admin_space&tab=rdv" class="sidebar-link <?= isActive('rdv', $activeTab) ?>">
            <i class="fa-solid fa-calendar-check"></i> Rendez-vous &amp; CNAM
        </a>
        <a href="index.php?action=admin_space&tab=clinics" class="sidebar-link <?= isActive('clinics', $activeTab) ?>">
            <i class="fa-solid fa-hospital"></i> Offres &amp; Candidatures
        </a>
        <a href="index.php?action=admin_space&tab=store" class="sidebar-link <?= isActive('store', $activeTab) ?>">
            <i class="fa-solid fa-boxes-stacked"></i> Produits &amp; Commandes
        </a>

        <div class="sidebar-section">PORTAIL PATIENT</div>
        <a href="index.php?action=directory" class="sidebar-link">
            <i class="fa-solid fa-arrow-up-right-from-square"></i> Aller au Front Office
        </a>
    </nav>
</aside>
<div class="admin-main-col">

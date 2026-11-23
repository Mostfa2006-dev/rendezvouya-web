<?php
$e = static fn (?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
$errors = $errors ?? [];
$old = $old ?? [];
$registered = isset($_GET['registered']);
$timeout = isset($_GET['timeout']);
$loggedOut = isset($_GET['logout']);
?>
<section class="auth-section">
    <div class="auth-split">
        <div class="auth-hero-panel">
            <div>
                <img src="assets/img/brand-icon.png" alt="Rendezvouya" class="auth-hero-logo">
                <h1>Votre santé, en toute simplicité.</h1>
                <p>Prenez rendez-vous avec vos médecins en Tunisie, simulez votre remboursement CNAM en 1 clic, consultez notre Assistant Symptômes IA et gérez votre fiche médicale sécurisée.</p>
            </div>
            <div class="auth-hero-pills">
                <span>🩺 Profils Med.tn 1-2-3</span>
                <span>🟨 Simulateur CNAM</span>
                <span>🤖 Triage Symptômes IA</span>
                <span>🏥 Offres Cliniques</span>
                <span>🛒 Parapharmacie</span>
            </div>
        </div>
        <div class="auth-card">
        <div class="auth-header">
            <span class="auth-badge"><i class="fa-solid fa-lock"></i> Sécurité Sessions &amp; CSRF</span>
            <h2>Connexion à Rendezvouya</h2>
            <p>Accédez à votre espace patient, annuaire médical Med.tn ou console Back Office.</p>
        </div>

        <?php if ($registered): ?>
            <div class="alert alert-success">Compte créé avec succès ! Vous pouvez maintenant vous connecter.</div>
        <?php endif; ?>
        <?php if ($timeout): ?>
            <div class="alert alert-warning">Votre session a expiré après 30 minutes d'inactivité. Veuillez vous reconnecter.</div>
        <?php endif; ?>
        <?php if ($loggedOut): ?>
            <div class="alert alert-info">Vous avez été déconnecté(e) en toute sécurité.</div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach ($errors as $err): ?>
                    <div><i class="fa-solid fa-circle-exclamation"></i> <?= $e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?action=login" class="form-stack" data-validate="true" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">

            <div class="form-group">
                <label for="login_email">Adresse Email *</label>
                <input
                    type="email"
                    id="login_email"
                    name="email"
                    value="<?= $e($old['email'] ?? '') ?>"
                    placeholder="exemple@rendezvouya.tn"
                    required
                    data-validate-type="email"
                >
                <small class="field-error" aria-live="polite"></small>
            </div>

            <div class="form-group">
                <label for="login_password">Mot de passe *</label>
                <input
                    type="password"
                    id="login_password"
                    name="password"
                    placeholder="Votre mot de passe"
                    required
                    data-validate-minlen="1"
                >
                <small class="field-error" aria-live="polite"></small>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <i class="fa-solid fa-right-to-bracket"></i> Se connecter
            </button>
        </form>

        <div class="auth-footer">
            Pas encore inscrit ? <a href="index.php?action=register">Créer un compte patient</a>
        </div>

        <div class="demo-box">
            <strong><i class="fa-solid fa-key"></i> Comptes de démonstration ESPRIT (mot de passe : <code>password</code>)</strong>
            <ul>
                <li><strong>Admin Back Office :</strong> <code>admin@rendezvouya.tn</code></li>
                <li><strong>Patient Front Office :</strong> <code>patient@rendezvouya.tn</code></li>
                <li><strong>Médecin Cardiologue :</strong> <code>amira.khelifi@rendezvouya.tn</code></li>
                <li><strong>Clinique :</strong> <code>clinique@rendezvouya.tn</code></li>
            </ul>
        </div>
    </div>
    </div>
</section>

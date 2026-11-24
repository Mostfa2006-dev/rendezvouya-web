<?php
$e = static fn (?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
$errors = $errors ?? [];
$old = $old ?? [];
$registered = isset($_GET['registered']);
$timeout = isset($_GET['timeout']);
$loggedOut = isset($_GET['logout']);
?>
<section class="auth-wrapper">
    <div class="card">
        <div class="auth-header">
            <img src="assets/img/brand-icon.png" alt="Rendezvouya" style="width:44px;height:44px;border-radius:10px;">
            <h1>Connexion</h1>
            <p>Accédez à votre espace santé Rendezvouya.</p>
        </div>

        <?php if ($registered): ?>
            <div class="alert alert-success">Compte créé avec succès. Vous pouvez vous connecter.</div>
        <?php endif; ?>
        <?php if ($timeout): ?>
            <div class="alert alert-warning">Votre session a expiré après 30 minutes d'inactivité.</div>
        <?php endif; ?>
        <?php if ($loggedOut): ?>
            <div class="alert alert-info">Vous avez été déconnecté(e).</div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach ($errors as $err): ?>
                    <div><?= $e($err) ?></div>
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
                    autocomplete="email"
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
                    autocomplete="current-password"
                    required
                    data-validate-minlen="1"
                >
                <small class="field-error" aria-live="polite"></small>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Se connecter</button>
        </form>

        <div class="auth-footer">
            Pas encore de compte ? <a href="index.php?action=register">Créer un compte patient</a>
        </div>

        <div class="demo-box">
            <strong>Comptes de démonstration (mot de passe : <code>password</code>)</strong>
            <ul>
                <li><strong>Admin :</strong> <code>admin@rendezvouya.tn</code></li>
                <li><strong>Patient :</strong> <code>patient@rendezvouya.tn</code></li>
                <li><strong>Médecin :</strong> <code>amira.khelifi@rendezvouya.tn</code></li>
                <li><strong>Clinique :</strong> <code>clinique@rendezvouya.tn</code></li>
            </ul>
        </div>
    </div>
</section>

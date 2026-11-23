<?php
$e = static fn (?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
$errors = $errors ?? [];
$old = $old ?? [];
$govs = $governorates ?? ['Tunis', 'Ariana', 'Ben Arous', 'Sousse', 'Monastir', 'Sfax', 'Nabeul', 'Bizerte'];
?>
<section class="auth-section">
    <div class="auth-card auth-card-wide">
        <div class="auth-header">
            <span class="auth-badge"><i class="fa-solid fa-user-shield"></i> Inscription Sécurisée (Rôle Patient imposé côté serveur)</span>
            <h2>Créer un compte Rendezvouya</h2>
            <p>Votre mot de passe est haché avec <code>password_hash()</code> et chaque champ est validé en PHP &amp; JS.</p>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach ($errors as $err): ?>
                    <div><i class="fa-solid fa-circle-exclamation"></i> <?= $e($err) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?action=register" class="form-grid-2" data-validate="true" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">

            <div class="form-group">
                <label for="reg_username">Nom d'utilisateur * <small>(3-50 car. sans espaces)</small></label>
                <input
                    type="text"
                    id="reg_username"
                    name="username"
                    value="<?= $e($old['username'] ?? '') ?>"
                    placeholder="ex: sarra_ben_amor"
                    required
                    data-validate-type="username"
                >
                <small class="field-error"></small>
            </div>

            <div class="form-group">
                <label for="reg_fullname">Nom et Prénom *</label>
                <input
                    type="text"
                    id="reg_fullname"
                    name="full_name"
                    value="<?= $e($old['fullName'] ?? '') ?>"
                    placeholder="Sarra Ben Amor"
                    required
                    data-validate-minlen="3"
                >
                <small class="field-error"></small>
            </div>

            <div class="form-group">
                <label for="reg_email">Adresse Email *</label>
                <input
                    type="email"
                    id="reg_email"
                    name="email"
                    value="<?= $e($old['email'] ?? '') ?>"
                    placeholder="sarra@exemple.tn"
                    required
                    data-validate-type="email"
                >
                <small class="field-error"></small>
            </div>

            <div class="form-group">
                <label for="reg_phone">Téléphone Tunisie (8 chiffres)</label>
                <input
                    type="text"
                    id="reg_phone"
                    name="phone"
                    value="<?= $e($old['phone'] ?? '') ?>"
                    placeholder="22123456"
                    data-validate-type="phone_optional"
                >
                <small class="field-error"></small>
            </div>

            <div class="form-group">
                <label for="reg_gov">Gouvernorat</label>
                <select id="reg_gov" name="governorate">
                    <?php foreach ($govs as $gov): ?>
                        <option value="<?= $e($gov) ?>" <?= (($old['governorate'] ?? 'Tunis') === $gov) ? 'selected' : '' ?>>
                            <?= $e($gov) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Type de compte</label>
                <input type="text" value="Patient / Utilisateur (user)" disabled>
            </div>

            <div class="form-group">
                <label for="reg_password">Mot de passe * <small>(min 8 caractères)</small></label>
                <input
                    type="password"
                    id="reg_password"
                    name="password"
                    required
                    data-validate-minlen="8"
                >
                <small class="field-error"></small>
            </div>

            <div class="form-group">
                <label for="reg_password_confirm">Confirmer le mot de passe *</label>
                <input
                    type="password"
                    id="reg_password_confirm"
                    name="password_confirm"
                    required
                    data-validate-match="reg_password"
                >
                <small class="field-error"></small>
            </div>

            <div class="form-full">
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="fa-solid fa-user-plus"></i> Créer mon compte sécurisé
                </button>
            </div>
        </form>

        <div class="auth-footer">
            Déjà un compte ? <a href="index.php?action=login">Se connecter</a>
        </div>
    </div>
</section>

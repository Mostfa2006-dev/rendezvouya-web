<?php
$e = static fn (?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
$errors = $errors ?? [];
$aiResult = $aiResult ?? null;
$recentConsultations = $recentConsultations ?? [];
?>
<div class="page-banner">
    <div>
        <span class="module-pill">Module 6 &bull; Chat IA Orientation Symptômes &amp; Secrétaire IA</span>
        <h1>Quel Médecin Dois-Je Consulter ?</h1>
        <p>Décrivez simplement ce que vous ressentez (en français ou en darija). Notre assistant oriente vers le bon spécialiste et vous aide à réserver en 1 clic.</p>
    </div>
</div>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $err): ?>
            <div><i class="fa-solid fa-circle-exclamation"></i> <?= $e($err) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="grid-2-uneven">
    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-stethoscope"></i> Décrire mes Symptômes à l'IA</h2>
        </div>

        <div class="quick-symptom-chips">
            <span class="muted">Exemples rapides :</span>
            <button type="button" class="act-chip js-fill-symptom" data-text="J'ai des palpitations cardiaques et une tension élevée">💓 Cœur / Tension</button>
            <button type="button" class="act-chip js-fill-symptom" data-text="Mon bébé a de la fièvre et tousse depuis hier">👶 Fièvre enfant</button>
            <button type="button" class="act-chip js-fill-symptom" data-text="J'ai des boutons et démangeaisons sur la peau">🧴 Peau / Allergie</button>
            <button type="button" class="act-chip js-fill-symptom" data-text="Ma vision est floue et j'ai mal aux yeux">👁️ Yeux / Vue</button>
            <button type="button" class="act-chip js-fill-symptom" data-text="J'ai mal à l'oreille droite et des vertiges">👂 Oreille / ORL</button>
        </div>

        <form method="POST" action="index.php?action=assistant" class="form-stack mt-16" data-validate="true" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">

            <div class="form-group">
                <label for="ai_age">Pour qui demandez-vous conseil ?</label>
                <select id="ai_age" name="age_group">
                    <option value="adult">Adulte</option>
                    <option value="child">Bébé / Enfant</option>
                    <option value="senior">Senior (+65 ans)</option>
                </select>
            </div>

            <div class="form-group">
                <label for="ai_symptoms">Vos symptômes * <small>(min 4 caractères)</small></label>
                <textarea
                    id="ai_symptoms"
                    name="symptoms"
                    rows="4"
                    placeholder="Ex : J'ai des palpitations et un essoufflement depuis 2 jours..."
                    required
                    data-validate-minlen="4"
                ></textarea>
                <small class="field-error"></small>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Identifier le Spécialiste Recommandé
            </button>
        </form>

        <?php if (is_array($aiResult) && !empty($aiResult['success'])): ?>
            <div class="ai-result-panel <?= !empty($aiResult['is_emergency']) ? 'ai-emergency' : '' ?>">
                <div class="ai-result-top">
                    <span class="module-pill"><?= $e($aiResult['urgency_badge']) ?></span>
                    <h3>Spécialiste conseillé : <?= $e($aiResult['recommended_specialty']) ?></h3>
                </div>
                <p><?= $e($aiResult['guidance']) ?></p>

                <?php if (!empty($aiResult['matching_doctors'])): ?>
                    <h4>Médecins disponibles sur Rendezvouya :</h4>
                    <div class="ai-doctor-cards">
                        <?php foreach ($aiResult['matching_doctors'] as $doc): ?>
                            <?php /** @var UserModel $doc */ ?>
                            <div class="ai-doc-mini">
                                <div>
                                    <strong><?= $e($doc->getFullName()) ?></strong>
                                    <small><?= $e($doc->getSpecialty()) ?> &bull; <?= $e($doc->getGovernorate()) ?> &bull; <?= number_format($doc->getConsultationFee(), 0) ?> TND</small>
                                </div>
                                <a href="index.php?action=directory&specialty=<?= urlencode($doc->getSpecialty()) ?>#booking-panel" class="btn btn-primary btn-sm">
                                    Prendre RDV
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-headset"></i> Historique Secrétaire &amp; Orientations IA</h2>
        </div>
        <?php if (empty($recentConsultations)): ?>
            <p class="muted">Aucune orientation enregistrée. Posez votre première question à gauche.</p>
        <?php else: ?>
            <ul class="timeline-list">
                <?php foreach ($recentConsultations as $item): ?>
                    <li>
                        <span class="timeline-tag"><?= $e($item['recommended_specialty']) ?></span>
                        <div class="timeline-desc"><strong>Symptômes :</strong> <?= $e($item['symptoms']) ?></div>
                        <div class="timeline-desc"><strong>Médecin suggéré :</strong> <?= $e($item['recommended_doctor']) ?></div>
                        <small class="timeline-date"><?= $e($item['urgency_badge']) ?> &bull; <?= $e($item['created_at']) ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

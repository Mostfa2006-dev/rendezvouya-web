<?php
$e = static fn (?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
/** @var UserModel[] $doctors */
$doctors = $doctors ?? [];
$catalog = $catalog ?? [];
$filterSpec = $filterSpec ?? '';
$filterGov = $filterGov ?? '';
$filterQuery = $filterQuery ?? '';
$govs = $governorates ?? [];
$errors = $errors ?? [];
$flashSuccess = $flashSuccess ?? '';
?>
<div class="page-banner">
    <div>
        <span class="module-pill">Module 2 &bull; Profils Med.tn « 1-2-3 Ultra-Simple » &amp; Calendrier RDV</span>
        <h1>Trouver un Médecin en 3 Étapes Simples</h1>
        <p><strong>1.</strong> Choisissez votre besoin avec des mots simples &bull; <strong>2.</strong> Calculez votre reste à payer CNAM &bull; <strong>3.</strong> Confirmez votre rendez-vous.</p>
    </div>
    <div class="banner-actions">
        <a href="index.php?action=assistant" class="btn btn-primary"><i class="fa-solid fa-robot"></i> Pas sûr du médecin ? Parler à l'IA</a>
    </div>
</div>

<?php if ($flashSuccess !== ''): ?>
    <div class="alert alert-success"><i class="fa-solid fa-circle-check"></i> <?= $e($flashSuccess) ?></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <?php foreach ($errors as $err): ?>
            <div><i class="fa-solid fa-circle-exclamation"></i> <?= $e($err) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- ÉTAPE 1 : RECHERCHE ULTRA-SIMPLE PAR BESOIN -->
<div class="card mb-24">
    <h2 class="step-heading"><span class="step-num">1</span> Choisissez ce qui vous dérange ou filtrez</h2>
    <div class="quick-filter-pills">
        <a href="index.php?action=directory" class="quick-pill <?= $filterSpec === '' ? 'active' : '' ?>">Tous les médecins</a>
        <?php foreach ($catalog as $specName => $info): ?>
            <a href="index.php?action=directory&specialty=<?= urlencode($specName) ?>" class="quick-pill <?= $filterSpec === $specName ? 'active' : '' ?>">
                <i class="fa-solid <?= $e($info['icon']) ?>"></i> <?= $e($specName) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <form method="GET" action="index.php" class="search-bar-grid">
        <input type="hidden" name="action" value="directory">
        <input type="text" name="q" value="<?= $e($filterQuery) ?>" placeholder="Nom du médecin ou spécialité...">
        <select name="specialty">
            <option value="">Toutes spécialités</option>
            <?php foreach (array_keys($catalog) as $specName): ?>
                <option value="<?= $e($specName) ?>" <?= $filterSpec === $specName ? 'selected' : '' ?>><?= $e($specName) ?></option>
            <?php endforeach; ?>
        </select>
        <select name="governorate">
            <option value="">Tous gouvernorats</option>
            <?php foreach ($govs as $gov): ?>
                <option value="<?= $e($gov) ?>" <?= $filterGov === $gov ? 'selected' : '' ?>><?= $e($gov) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Filtrer</button>
    </form>
</div>

<!-- ÉTAPE 2 : PROFILS MED.TN SIMPLIFIÉS + SIMULATEUR CNAM INTERACTIF -->
<div class="doctors-grid">
    <?php if (empty($doctors)): ?>
        <div class="card"><p class="muted">Aucun médecin trouvé avec ces critères.</p></div>
    <?php else: ?>
        <?php foreach ($doctors as $doc): ?>
            <?php
            $spec = $doc->getSpecialty() ?: 'Médecine Générale';
            $meta = $catalog[$spec] ?? $catalog['Médecine Générale'];
            $fee = $doc->getConsultationFee();
            ?>
            <article class="doctor-profile-card">
                <div class="doc-top">
                    <div class="doc-avatar"><i class="fa-solid <?= $e($meta['icon']) ?>"></i></div>
                    <div class="doc-identity">
                        <h3><?= $e($doc->getFullName()) ?></h3>
                        <div class="doc-spec-row">
                            <span class="spec-badge"><?= $e($spec) ?></span>
                            <span class="gov-badge"><i class="fa-solid fa-location-dot"></i> <?= $e($doc->getGovernorate()) ?></span>
                        </div>
                        <small class="muted"><?= $e($meta['cnam_code']) ?> &bull; Tél : <?= $e($doc->getPhone()) ?></small>
                    </div>
                    <div class="doc-fee-box">
                        <small>Tarif de base</small>
                        <strong><?= number_format($fee, 0) ?> TND</strong>
                    </div>
                </div>

                <div class="simple-explain-box">
                    <strong><i class="fa-solid fa-lightbulb"></i> En mots simples :</strong>
                    <p><?= $e($meta['simple_fr']) ?></p>
                    <div class="easy-steps-row">
                        <?php foreach ($meta['easy_steps'] as $step): ?>
                            <span><?= $e($step) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="acts-block">
                    <div class="acts-title">Actes fréquents (cliquez pour choisir le motif) :</div>
                    <div class="acts-list">
                        <?php foreach ($meta['acts'] as $act): ?>
                            <button
                                type="button"
                                class="act-chip js-select-act"
                                data-doctor-id="<?= $doc->getId() ?>"
                                data-doctor-name="<?= $e($doc->getFullName()) ?>"
                                data-act-label="<?= $e($act['label']) ?>"
                                data-act-fee="<?= $e((string) $act['price']) ?>"
                            >
                                <?= $e($act['label']) ?> &mdash; <strong><?= $e((string) $act['price']) ?> TND</strong>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Simulateur 4 Boutons Couleur CNAM -->
                <div class="cnam-sim-box" data-base-fee="<?= $e((string) $fee) ?>">
                    <div class="acts-title">Combien je paie avec ma carte CNAM ?</div>
                    <div class="cnam-buttons">
                        <button type="button" class="cnam-btn cnam-yellow active js-cnam-btn" data-card="jaune" data-rate="0.70">🟨 Carnet Jaune (70%)</button>
                        <button type="button" class="cnam-btn cnam-red js-cnam-btn" data-card="rouge" data-rate="0.90">🟥 Carnet Rouge (90%)</button>
                        <button type="button" class="cnam-btn cnam-green js-cnam-btn" data-card="apci" data-rate="1.00">🟩 APCI 100%</button>
                        <button type="button" class="cnam-btn cnam-gray js-cnam-btn" data-card="none" data-rate="0">⬜ Sans CNAM</button>
                    </div>
                    <div class="cnam-result-line">
                        <span>Remboursé : <strong class="js-cnam-reimb"><?= number_format($fee * 0.70, 2) ?></strong> TND</span>
                        <span>Vous payez : <strong class="pay-highlight js-cnam-pay"><?= number_format($fee * 0.30, 2) ?> TND</strong></span>
                    </div>
                </div>

                <div class="doc-meta-footer">
                    <small><i class="fa-regular fa-clock"></i> <?= $e($meta['hours']) ?> &bull; <i class="fa-solid fa-language"></i> <?= $e($meta['languages']) ?></small>
                    <small><i class="fa-solid fa-circle-info"></i> Conseil : <?= $e($meta['faq']) ?></small>
                </div>

                <div class="doc-cta-row">
                    <button
                        type="button"
                        class="btn btn-primary btn-block js-open-booking"
                        data-doctor-id="<?= $doc->getId() ?>"
                        data-doctor-name="<?= $e($doc->getFullName()) ?> (<?= $e($spec) ?>)"
                    >
                        <i class="fa-solid fa-calendar-check"></i> Étape 3 : Choisir date &amp; heure avec <?= $e($doc->getFullName()) ?>
                    </button>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- ÉTAPE 3 : FORMULAIRE PRISE DE RENDEZ-VOUS (VALIDATION PHP + JS) -->
<section id="booking-panel" class="card mt-24">
    <div class="card-header">
        <h2><span class="step-num">3</span> Confirmer votre Rendez-vous Médical</h2>
    </div>
    <form method="POST" action="index.php?action=book_rdv" class="form-grid-2" data-validate="true" novalidate>
        <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">

        <div class="form-group">
            <label for="rdv_doctor_id">Médecin choisi *</label>
            <select id="rdv_doctor_id" name="doctor_id" required>
                <option value="">-- Sélectionnez un médecin --</option>
                <?php foreach ($doctors as $doc): ?>
                    <option value="<?= $doc->getId() ?>">
                        <?= $e($doc->getFullName()) ?> &mdash; <?= $e($doc->getSpecialty()) ?> (<?= $e($doc->getGovernorate()) ?> &bull; <?= number_format($doc->getConsultationFee(), 0) ?> TND)
                    </option>
                <?php endforeach; ?>
            </select>
            <small class="field-error"></small>
        </div>

        <div class="form-group">
            <label for="rdv_cnam_card">Ma carte CNAM</label>
            <select id="rdv_cnam_card" name="cnam_card_type">
                <option value="jaune">🟨 Carnet Jaune (Filière privée — 70%)</option>
                <option value="rouge">🟥 Carnet Rouge (Filière publique — 90%)</option>
                <option value="apci">🟩 Carte APCI (Maladie chronique — 100%)</option>
                <option value="none">⬜ Sans CNAM (0%)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="rdv_date">Date souhaitée *</label>
            <input
                type="date"
                id="rdv_date"
                name="appointment_date"
                min="<?= date('Y-m-d') ?>"
                value="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                required
                data-validate-type="future_date"
            >
            <small class="field-error"></small>
        </div>

        <div class="form-group">
            <label for="rdv_time">Créneau horaire *</label>
            <select id="rdv_time" name="appointment_time" required>
                <?php foreach (['08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '11:30', '14:00', '14:30', '15:00', '15:30', '16:00', '16:30'] as $slot): ?>
                    <option value="<?= $slot ?>"><?= $slot ?></option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group form-full">
            <label for="rdv_reason">Motif de consultation * <small>(ou cliquez un acte ci-dessus)</small></label>
            <input
                type="text"
                id="rdv_reason"
                name="visit_reason"
                placeholder="Ex : Consultation Cardiologie + ECG, Douleur oreille..."
                required
                data-validate-minlen="3"
            >
            <small class="field-error"></small>
        </div>

        <div class="form-group form-full">
            <label for="rdv_notes">Précisions pour le médecin (optionnel)</label>
            <textarea id="rdv_notes" name="notes" rows="2" placeholder="Ex : Douleurs depuis 3 jours, allergies..."></textarea>
        </div>

        <div class="form-full">
            <button type="submit" class="btn btn-primary btn-block">
                <i class="fa-solid fa-calendar-check"></i> Confirmer mon Rendez-vous
            </button>
        </div>
    </form>
</section>

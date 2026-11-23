<?php
$e = static fn (?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
/** @var ClinicOfferModel[] $offers */
/** @var CandidatureModel[] $candidatures */
$offers = $offers ?? [];
$candidatures = $candidatures ?? [];
$filterGov = $filterGov ?? '';
$govs = $governorates ?? [];
$errors = $errors ?? [];
$flashSuccess = $flashSuccess ?? '';
?>
<div class="page-banner">
    <div>
        <span class="module-pill">Module 3 &bull; Gestion Clinique / Offre / Candidature</span>
        <h1>Offres de Cliniques &amp; Candidatures Médicales</h1>
        <p>Postulez directement aux postes ouverts dans les cliniques tunisiennes partenaires et suivez le statut de vos dossiers.</p>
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

<div class="card mb-24">
    <form method="GET" action="index.php" class="inline-filter-bar">
        <input type="hidden" name="action" value="offers">
        <label for="offer_gov_filter"><strong>Filtrer par gouvernorat :</strong></label>
        <select id="offer_gov_filter" name="governorate">
            <option value="">Tous les gouvernorats</option>
            <?php foreach ($govs as $gov): ?>
                <option value="<?= $e($gov) ?>" <?= $filterGov === $gov ? 'selected' : '' ?>><?= $e($gov) ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="fa-solid fa-filter"></i> Filtrer</button>
    </form>
</div>

<div class="grid-2-uneven">
    <div class="offers-stack">
        <?php if (empty($offers)): ?>
            <div class="card"><p class="muted">Aucune offre disponible pour ce gouvernorat.</p></div>
        <?php else: ?>
            <?php foreach ($offers as $offer): ?>
                <article class="card mb-16">
                    <div class="card-header">
                        <div>
                            <span class="spec-badge"><?= $e($offer->getSpecialty()) ?></span>
                            <span class="gov-badge"><?= $e($offer->getGovernorate()) ?></span>
                            <h3><?= $e($offer->getTitle()) ?></h3>
                            <small class="muted"><i class="fa-regular fa-hospital"></i> <?= $e($offer->getClinicName()) ?> &bull; <?= $e($offer->getContractType()) ?></small>
                        </div>
                        <?php if ($offer->getSalaryRange() !== ''): ?>
                            <span class="salary-tag"><?= $e($offer->getSalaryRange()) ?></span>
                        <?php endif; ?>
                    </div>
                    <p><?= $e($offer->getDescription()) ?></p>
                    <button
                        type="button"
                        class="btn btn-primary btn-sm js-select-offer"
                        data-offer-id="<?= $offer->getId() ?>"
                        data-offer-title="<?= $e($offer->getTitle()) ?>"
                    >
                        <i class="fa-solid fa-paper-plane"></i> Postuler à cette offre
                    </button>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="card" id="candidature-form-card">
        <div class="card-header">
            <h2><i class="fa-solid fa-file-signature"></i> Déposer ma Candidature</h2>
        </div>
        <form method="POST" action="index.php?action=apply_offer" class="form-stack" data-validate="true" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">

            <div class="form-group">
                <label for="cand_offer_id">Offre ciblée *</label>
                <select id="cand_offer_id" name="offer_id" required>
                    <option value="">-- Choisissez une offre --</option>
                    <?php foreach ($offers as $offer): ?>
                        <option value="<?= $offer->getId() ?>"><?= $e($offer->getTitle()) ?> (<?= $e($offer->getClinicName()) ?>)</option>
                    <?php endforeach; ?>
                </select>
                <small class="field-error"></small>
            </div>

            <div class="form-group">
                <label for="cand_name">Nom &amp; Prénom *</label>
                <input type="text" id="cand_name" name="applicant_name" value="<?= $e($_SESSION['full_name'] ?? '') ?>" required data-validate-minlen="3">
                <small class="field-error"></small>
            </div>

            <div class="form-group">
                <label for="cand_email">Email de contact *</label>
                <input type="email" id="cand_email" name="applicant_email" required data-validate-type="email">
                <small class="field-error"></small>
            </div>

            <div class="form-group">
                <label for="cand_phone">Téléphone Tunisie (8 chiffres) *</label>
                <input type="text" id="cand_phone" name="applicant_phone" placeholder="22445566" required data-validate-type="phone">
                <small class="field-error"></small>
            </div>

            <div class="form-group">
                <label for="cand_spec">Spécialité / Profil *</label>
                <input type="text" id="cand_spec" name="specialty" placeholder="Ex : Cardiologie, Soins Infirmiers" required data-validate-minlen="2">
                <small class="field-error"></small>
            </div>

            <div class="form-group">
                <label for="cand_exp">Années d'expérience *</label>
                <input type="number" id="cand_exp" name="experience_years" min="0" max="50" value="2" required>
            </div>

            <div class="form-group">
                <label for="cand_motivation">Motivation &amp; parcours * <small>(min 15 car.)</small></label>
                <textarea id="cand_motivation" name="motivation" rows="4" placeholder="Décrivez votre expérience clinique et disponibilité..." required data-validate-minlen="15"></textarea>
                <small class="field-error"></small>
            </div>

            <button type="submit" class="btn btn-primary btn-block">
                <i class="fa-solid fa-paper-plane"></i> Envoyer ma candidature
            </button>
        </form>
    </div>
</div>

<div class="card mt-24">
    <div class="card-header">
        <h2><i class="fa-solid fa-list-check"></i> Mes Candidatures Envoyées</h2>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Offre</th>
                    <th>Clinique</th>
                    <th>Spécialité</th>
                    <th>Expérience</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($candidatures)): ?>
                    <tr><td colspan="5" class="muted">Vous n'avez envoyé aucune candidature pour le moment.</td></tr>
                <?php else: ?>
                    <?php foreach ($candidatures as $cand): ?>
                        <tr>
                            <td><strong><?= $e($cand->getOfferTitle()) ?></strong></td>
                            <td><?= $e($cand->getClinicName()) ?></td>
                            <td><?= $e($cand->getSpecialty()) ?></td>
                            <td><?= $cand->getExperienceYears() ?> ans</td>
                            <td><span class="status-pill status-<?= $e($cand->getStatus()) ?>"><?= $e($cand->getStatus()) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

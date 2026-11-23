<?php
$e = static fn (?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
/** @var UserModel $user */
$errors = $errors ?? [];
$flashSuccess = $flashSuccess ?? '';
$history = $history ?? [];
$appointments = $appointments ?? [];
$orders = $orders ?? [];
$bloodGroups = $bloodGroups ?? ['', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
$govs = $governorates ?? [];
?>
<div class="page-banner">
    <div>
        <span class="module-pill">Module 1 &bull; Gestion User &mdash; Fiche &amp; Historique</span>
        <h1>Espace Santé de <?= $e($user->getFullName() ?: $user->getUsername()) ?></h1>
        <p>Mettez à jour votre fiche médicale personnelle et consultez l'historique sécurisé de vos actions.</p>
    </div>
    <div class="banner-actions">
        <a href="index.php?action=directory" class="btn btn-primary"><i class="fa-solid fa-calendar-plus"></i> Prendre RDV</a>
        <a href="index.php?action=assistant" class="btn btn-secondary"><i class="fa-solid fa-robot"></i> Guide Symptômes IA</a>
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

<div class="grid-2-uneven">
    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-id-card-clip"></i> Ma Fiche Médicale &amp; Coordonnées</h2>
            <span class="role-badge role-<?= $e($user->getRole()) ?>"><?= strtoupper($e($user->getRole())) ?></span>
        </div>

        <form method="POST" action="index.php?action=update_fiche" class="form-grid-2" data-validate="true" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">

            <div class="form-group">
                <label for="fiche_fullname">Nom complet *</label>
                <input type="text" id="fiche_fullname" name="full_name" value="<?= $e($user->getFullName()) ?>" required data-validate-minlen="3">
                <small class="field-error"></small>
            </div>

            <div class="form-group">
                <label>Email (identifiant)</label>
                <input type="text" value="<?= $e($user->getEmail()) ?>" disabled>
            </div>

            <div class="form-group">
                <label for="fiche_phone">Téléphone (8 chiffres)</label>
                <input type="text" id="fiche_phone" name="phone" value="<?= $e($user->getPhone()) ?>" placeholder="22345678" data-validate-type="phone_optional">
                <small class="field-error"></small>
            </div>

            <div class="form-group">
                <label for="fiche_gov">Gouvernorat</label>
                <select id="fiche_gov" name="governorate">
                    <?php foreach ($govs as $gov): ?>
                        <option value="<?= $e($gov) ?>" <?= $user->getGovernorate() === $gov ? 'selected' : '' ?>><?= $e($gov) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="fiche_blood">Groupe sanguin</label>
                <select id="fiche_blood" name="blood_group">
                    <?php foreach ($bloodGroups as $bg): ?>
                        <option value="<?= $e($bg) ?>" <?= $user->getBloodGroup() === $bg ? 'selected' : '' ?>>
                            <?= $bg === '' ? 'Non renseigné' : $e($bg) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label>Membre depuis</label>
                <input type="text" value="<?= $e(substr($user->getCreatedAt(), 0, 10)) ?>" disabled>
            </div>

            <div class="form-group form-full">
                <label for="fiche_allergies">Allergies connues</label>
                <input type="text" id="fiche_allergies" name="allergies" value="<?= $e($user->getAllergies()) ?>" placeholder="Ex : Pénicilline, Arachides...">
            </div>

            <div class="form-group form-full">
                <label for="fiche_chronic">Antécédents / Maladies chroniques (APCI)</label>
                <textarea id="fiche_chronic" name="chronic_conditions" rows="3" placeholder="Ex : Asthme, Diabète, Hypertension..."><?= $e($user->getChronicConditions()) ?></textarea>
            </div>

            <div class="form-full">
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Enregistrer ma Fiche Santé
                </button>
            </div>
        </form>
    </div>

    <div class="card">
        <div class="card-header">
            <h2><i class="fa-solid fa-clock-rotate-left"></i> Historique d'Activité</h2>
        </div>
        <?php if (empty($history)): ?>
            <p class="muted">Aucune activité enregistrée pour le moment.</p>
        <?php else: ?>
            <ul class="timeline-list">
                <?php foreach ($history as $item): ?>
                    <li>
                        <span class="timeline-tag"><?= $e($item['action_type']) ?></span>
                        <div class="timeline-desc"><?= $e($item['description']) ?></div>
                        <small class="timeline-date"><?= $e($item['created_at']) ?></small>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</div>

<div class="card mt-24">
    <div class="card-header">
        <h2><i class="fa-solid fa-calendar-check"></i> Mes Rendez-vous Médicaux &amp; Commandes Récentes</h2>
    </div>
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date &amp; Heure</th>
                    <th>Praticien</th>
                    <th>Motif</th>
                    <th>CNAM &amp; Reste à payer</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($appointments)): ?>
                    <tr><td colspan="6" class="muted">Aucun rendez-vous enregistré. <a href="index.php?action=directory">Réserver un créneau</a>.</td></tr>
                <?php else: ?>
                    <?php foreach ($appointments as $rdv): ?>
                        <tr>
                            <td><strong><?= $e($rdv->getAppointmentDate()) ?></strong> à <?= $e($rdv->getAppointmentTime()) ?></td>
                            <td><?= $e($rdv->getDoctorName()) ?> <br><small class="muted"><?= $e($rdv->getDoctorSpecialty()) ?> &bull; <?= $e($rdv->getDoctorGovernorate()) ?></small></td>
                            <td><?= $e($rdv->getVisitReason()) ?></td>
                            <td>
                                <span class="badge-cnam"><?= strtoupper($e($rdv->getCnamCardType())) ?></span>
                                <small>Reste : <strong><?= number_format($rdv->getPatientPayRest(), 2) ?> TND</strong></small>
                            </td>
                            <td><span class="status-pill status-<?= $e($rdv->getStatus()) ?>"><?= $e($rdv->getStatus()) ?></span></td>
                            <td>
                                <?php if ($rdv->getStatus() !== 'cancelled'): ?>
                                    <form method="POST" action="index.php?action=reschedule_rdv" class="inline-form" data-validate="true">
                                        <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
                                        <input type="hidden" name="appointment_id" value="<?= $rdv->getId() ?>">
                                        <input type="hidden" name="visit_reason" value="<?= $e($rdv->getVisitReason()) ?>">
                                        <input type="date" name="appointment_date" value="<?= $e($rdv->getAppointmentDate()) ?>" min="<?= date('Y-m-d') ?>" required>
                                        <select name="appointment_time">
                                            <?php foreach (['08:30', '09:00', '09:30', '10:00', '10:30', '11:00', '14:00', '14:30', '15:00', '16:00'] as $sl): ?>
                                                <option value="<?= $sl ?>" <?= $rdv->getAppointmentTime() === $sl ? 'selected' : '' ?>><?= $sl ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-secondary">Modifier</button>
                                    </form>
                                    <form method="POST" action="index.php?action=cancel_rdv" class="inline-form">
                                        <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
                                        <input type="hidden" name="appointment_id" value="<?= $rdv->getId() ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Annuler</button>
                                    </form>
                                <?php else: ?>
                                    <span class="muted">—</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

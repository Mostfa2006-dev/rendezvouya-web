<?php
$e = static fn (?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
/** @var UserModel $user */
/** @var AppointmentModel[] $appointments */
/** @var OrderModel[] $orders */
$history = $history ?? [];
$appointments = $appointments ?? [];
$orders = $orders ?? [];
$bloodGroups = $bloodGroups ?? [''];
$govs = $governorates ?? [];
$errors = $errors ?? [];
$flashSuccess = $flashSuccess ?? '';
?>
<div class="page-header">
    <div>
        <h1>Ma Fiche Santé &amp; Historique</h1>
        <p>Gérez vos informations médicales, vos rendez-vous et votre historique d'activité.</p>
    </div>
</div>

<?php if ($flashSuccess !== ''): ?>
    <div class="alert alert-success"><?= $e($flashSuccess) ?></div>
<?php endif; ?>
<?php if (!empty($errors)): ?>
    <div class="alert alert-danger" role="alert">
        <?php foreach ($errors as $err): ?>
            <div><?= $e($err) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="grid-2 mb-24">
    <section class="card">
        <h2>Ma Fiche Médicale</h2>
        <form method="POST" action="index.php?action=update_fiche" class="form-stack" data-validate="true" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">

            <div class="form-row-2">
                <div class="form-group">
                    <label for="f_name">Nom complet *</label>
                    <input type="text" id="f_name" name="full_name" value="<?= $e($user->getFullName()) ?>" required data-validate-minlen="3">
                    <small class="field-error" aria-live="polite"></small>
                </div>
                <div class="form-group">
                    <label for="f_phone">Téléphone *</label>
                    <input type="tel" id="f_phone" name="phone" value="<?= $e($user->getPhone()) ?>" required data-validate-type="phone">
                    <small class="field-error" aria-live="polite"></small>
                </div>
            </div>

            <div class="form-row-2">
                <div class="form-group">
                    <label for="f_gov">Gouvernorat</label>
                    <select id="f_gov" name="governorate">
                        <?php foreach ($govs as $gov): ?>
                            <option value="<?= $e($gov) ?>" <?= $user->getGovernorate() === $gov ? 'selected' : '' ?>><?= $e($gov) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="f_blood">Groupe sanguin</label>
                    <select id="f_blood" name="blood_group">
                        <?php foreach ($bloodGroups as $bg): ?>
                            <option value="<?= $e($bg) ?>" <?= $user->getBloodGroup() === $bg ? 'selected' : '' ?>>
                                <?= $bg === '' ? 'Non renseigné' : $e($bg) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="f_allergies">Allergies connues</label>
                <textarea id="f_allergies" name="allergies" rows="2" placeholder="Ex: Pénicilline, pollen..."><?= $e($user->getAllergies()) ?></textarea>
            </div>

            <div class="form-group">
                <label for="f_chronic">Antécédents / Maladies chroniques</label>
                <textarea id="f_chronic" name="chronic_conditions" rows="2" placeholder="Ex: Diabète, asthme..."><?= $e($user->getChronicConditions()) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Enregistrer ma fiche</button>
        </form>
    </section>

    <section class="card">
        <h2>Historique d'activité</h2>
        <?php if (empty($history)): ?>
            <p class="muted">Aucune activité enregistrée pour le moment.</p>
        <?php else: ?>
            <ul class="history-list">
                <?php foreach ($history as $item): ?>
                    <li class="history-item">
                        <div style="display:flex;justify-content:space-between;gap:0.5rem;margin-bottom:0.25rem;">
                            <span class="badge badge-info"><?= $e($item['action_type'] ?? '') ?></span>
                            <small class="muted"><?= $e($item['created_at'] ?? '') ?></small>
                        </div>
                        <div><?= $e($item['description'] ?? '') ?></div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>
</div>

<?php
$calendarAction = 'user_space';
$calendarRole = 'patient';
require __DIR__ . '/includes/calendar.php';
?>

<section class="card">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1rem;flex-wrap:wrap;gap:0.5rem;">
        <h2 style="margin:0;">Mes Rendez-vous Médicaux</h2>
        <a href="index.php?action=directory" class="btn btn-outline btn-sm">Nouveau rendez-vous</a>
    </div>

    <?php if (empty($appointments)): ?>
        <p class="muted">Vous n'avez aucun rendez-vous enregistré.</p>
    <?php else: ?>
        <div tabindex="0" role="region" aria-label="Liste de mes rendez-vous" class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Médecin</th>
                        <th scope="col">Date &amp; Heure</th>
                        <th scope="col">Motif</th>
                        <th scope="col">CNAM</th>
                        <th scope="col">Statut</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $rdv): ?>
                        <tr>
                            <th scope="row">
                                <?= $e($rdv->getDoctorName()) ?><br>
                                <small class="muted"><?= $e($rdv->getDoctorSpecialty()) ?></small>
                            </th>
                            <td data-label="Date & Heure"><?= $e($rdv->getAppointmentDate()) ?> à <?= $e($rdv->getAppointmentTime()) ?></td>
                            <td data-label="Motif"><?= $e($rdv->getVisitReason()) ?></td>
                            <td data-label="CNAM"><?= strtoupper($e($rdv->getCnamCardType())) ?> (<?= number_format($rdv->getPatientPayRest(), 0) ?> TND)</td>
                            <td data-label="Statut"><span class="badge"><?= $e($rdv->getStatus()) ?></span></td>
                            <td data-label="Actions">
                                <?php if ($rdv->getStatus() !== 'cancelled'): ?>
                                    <form method="POST" action="index.php?action=cancel_rdv" class="inline-form" data-confirm="Annuler ce rendez-vous ?">
                                        <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
                                        <input type="hidden" name="appointment_id" value="<?= $rdv->getId() ?>">
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Annuler</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php
$e = static fn (?string $val): string => htmlspecialchars((string) $val, ENT_QUOTES, 'UTF-8');
$stats = $stats ?? ['total_users' => 0, 'admins' => 0, 'doctors' => 0, 'patients' => 0, 'clinics' => 0, 'appointments' => 0, 'orders' => 0];
/** @var UserModel[] $users */
$users = $users ?? [];
/** @var AppointmentModel[] $appointments */
$appointments = $appointments ?? [];
/** @var ClinicOfferModel[] $offers */
$offers = $offers ?? [];
/** @var CandidatureModel[] $candidatures */
$candidatures = $candidatures ?? [];
/** @var ProductModel[] $products */
$products = $products ?? [];
/** @var OrderModel[] $orders */
$orders = $orders ?? [];
$categories = $categories ?? [];
$govs = $governorates ?? ['Tunis', 'Sfax', 'Sousse', 'Monastir', 'Ariana'];
$activeTab = $activeTab ?? 'users';
$search = $search ?? '';
$roleFilter = $roleFilter ?? '';
$errors = $errors ?? [];
$flashSuccess = $flashSuccess ?? '';
?>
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

<!-- KPI STATISTIQUES BACK OFFICE (Workshop 1 + Workshop 2) -->
<section class="kpi-grid">
    <div class="kpi-card">
        <span class="kpi-label">Total Utilisateurs</span>
        <strong class="kpi-value"><?= (int) $stats['total_users'] ?></strong>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Administrateurs</span>
        <strong class="kpi-value kpi-purple"><?= (int) $stats['admins'] ?></strong>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Médecins Med.tn</span>
        <strong class="kpi-value kpi-blue"><?= (int) $stats['doctors'] ?></strong>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Patients &amp; Cliniques</span>
        <strong class="kpi-value kpi-green"><?= (int) $stats['patients'] + (int) $stats['clinics'] ?></strong>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">RDV / Commandes</span>
        <strong class="kpi-value kpi-orange"><?= (int) $stats['appointments'] ?> / <?= (int) $stats['orders'] ?></strong>
    </div>
</section>

<!-- ONGLETS DE NAVIGATION ADMIN -->
<div class="admin-tabs">
    <a href="index.php?action=admin_space&tab=users" class="admin-tab <?= $activeTab === 'users' ? 'active' : '' ?>">1. Utilisateurs &amp; Rôles (CRUD)</a>
    <a href="index.php?action=admin_space&tab=rdv" class="admin-tab <?= $activeTab === 'rdv' ? 'active' : '' ?>">2. Rendez-vous (<?= count($appointments) ?>)</a>
    <a href="index.php?action=admin_space&tab=clinics" class="admin-tab <?= $activeTab === 'clinics' ? 'active' : '' ?>">3. Offres &amp; Candidatures (<?= count($candidatures) ?>)</a>
    <a href="index.php?action=admin_space&tab=store" class="admin-tab <?= $activeTab === 'store' ? 'active' : '' ?>">4. Produits &amp; Commandes (<?= count($orders) ?>)</a>
</div>

<?php if ($activeTab === 'users'): ?>
    <!-- CREATION D'UTILISATEUR (C du CRUD) -->
    <div class="admin-card mb-20">
        <div class="admin-card-header">
            <h2><i class="fa-solid fa-user-plus"></i> Ajouter un Utilisateur / Praticien</h2>
        </div>
        <form method="POST" action="index.php?action=admin_user_create" class="admin-form-grid" data-validate="true" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">

            <div class="form-group">
                <label>Nom d'utilisateur *</label>
                <input type="text" name="username" placeholder="ex: dr_sami" required data-validate-type="username">
                <small class="field-error"></small>
            </div>
            <div class="form-group">
                <label>Nom complet *</label>
                <input type="text" name="full_name" placeholder="Dr. Sami Gharbi" required data-validate-minlen="3">
                <small class="field-error"></small>
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" name="email" placeholder="sami@rendezvouya.tn" required data-validate-type="email">
                <small class="field-error"></small>
            </div>
            <div class="form-group">
                <label>Mot de passe (min 8 car.) *</label>
                <input type="password" name="password" required data-validate-minlen="8">
                <small class="field-error"></small>
            </div>
            <div class="form-group">
                <label>Rôle *</label>
                <select name="role">
                    <option value="user">user (Patient)</option>
                    <option value="doctor">doctor (Médecin)</option>
                    <option value="clinic">clinic (Clinique)</option>
                    <option value="admin">admin (Administrateur)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Spécialité (si Médecin)</label>
                <input type="text" name="specialty" placeholder="Cardiologie, Pédiatrie...">
            </div>
            <div class="form-group">
                <label>Gouvernorat</label>
                <select name="governorate">
                    <?php foreach ($govs as $gov): ?>
                        <option value="<?= $e($gov) ?>"><?= $e($gov) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tarif Consultation (TND)</label>
                <input type="number" name="consultation_fee" step="0.5" min="0" value="70">
            </div>
            <div class="form-full">
                <button type="submit" class="btn-admin-primary"><i class="fa-solid fa-plus"></i> Créer l'utilisateur</button>
            </div>
        </form>
    </div>

    <!-- LISTE & RECHERCHE UTILISATEURS (R / U / D du CRUD) -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h2><i class="fa-solid fa-users"></i> Gestion Complète des Utilisateurs</h2>
            <form method="GET" action="index.php" class="inline-search-form">
                <input type="hidden" name="action" value="admin_space">
                <input type="hidden" name="tab" value="users">
                <input type="text" name="q" value="<?= $e($search) ?>" placeholder="Rechercher nom, email...">
                <select name="role_filter">
                    <option value="">Tous rôles</option>
                    <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>admin</option>
                    <option value="doctor" <?= $roleFilter === 'doctor' ? 'selected' : '' ?>>doctor</option>
                    <option value="clinic" <?= $roleFilter === 'clinic' ? 'selected' : '' ?>>clinic</option>
                    <option value="user" <?= $roleFilter === 'user' ? 'selected' : '' ?>>user</option>
                </select>
                <button type="submit" class="btn-admin-secondary">Filtrer</button>
            </form>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Utilisateur</th>
                        <th>Email &amp; Tél</th>
                        <th>Rôle</th>
                        <th>Spécialité / Ville</th>
                        <th>Création</th>
                        <th>Actions CRUD</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td>#<?= $u->getId() ?></td>
                            <td>
                                <strong><?= $e($u->getFullName() ?: $u->getUsername()) ?></strong><br>
                                <small class="muted">@<?= $e($u->getUsername()) ?></small>
                            </td>
                            <td><?= $e($u->getEmail()) ?><br><small class="muted"><?= $e($u->getPhone() ?: '—') ?></small></td>
                            <td><span class="role-pill role-<?= $e($u->getRole()) ?>"><?= strtoupper($e($u->getRole())) ?></span></td>
                            <td>
                                <?= $e($u->getSpecialty() ?: '—') ?><br>
                                <small class="muted"><?= $e($u->getGovernorate()) ?> &bull; <?= number_format($u->getConsultationFee(), 0) ?> TND</small>
                            </td>
                            <td><small><?= $e(substr($u->getCreatedAt(), 0, 10)) ?></small></td>
                            <td class="actions-cell">
                                <button
                                    type="button"
                                    class="btn-admin-edit js-edit-user"
                                    data-id="<?= $u->getId() ?>"
                                    data-username="<?= $e($u->getUsername()) ?>"
                                    data-fullname="<?= $e($u->getFullName()) ?>"
                                    data-email="<?= $e($u->getEmail()) ?>"
                                    data-role="<?= $e($u->getRole()) ?>"
                                    data-phone="<?= $e($u->getPhone()) ?>"
                                    data-governorate="<?= $e($u->getGovernorate()) ?>"
                                    data-specialty="<?= $e($u->getSpecialty()) ?>"
                                    data-fee="<?= $e((string) $u->getConsultationFee()) ?>"
                                >
                                    <i class="fa-solid fa-pen"></i> Modifier
                                </button>

                                <?php if ($u->getId() !== (int) ($_SESSION['user_id'] ?? 0)): ?>
                                    <form method="POST" action="index.php?action=admin_user_delete" class="inline-form js-confirm-delete" data-confirm="Supprimer définitivement cet utilisateur ?">
                                        <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
                                        <input type="hidden" name="user_id" value="<?= $u->getId() ?>">
                                        <button type="submit" class="btn-admin-delete"><i class="fa-solid fa-trash"></i> Supprimer</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- PANNEAU MODIFICATION UTILISATEUR (U du CRUD) -->
    <div id="edit-user-panel" class="admin-card mt-20 is-hidden">
        <div class="admin-card-header">
            <h2><i class="fa-solid fa-user-pen"></i> Modifier l'utilisateur <span id="edit-user-badge"></span></h2>
            <button type="button" id="close-edit-panel" class="btn-admin-secondary">Fermer</button>
        </div>
        <form method="POST" action="index.php?action=admin_user_update" class="admin-form-grid" data-validate="true" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
            <input type="hidden" name="user_id" id="edit_user_id">

            <div class="form-group">
                <label>Nom d'utilisateur *</label>
                <input type="text" id="edit_username" name="username" required data-validate-type="username">
                <small class="field-error"></small>
            </div>
            <div class="form-group">
                <label>Nom complet *</label>
                <input type="text" id="edit_full_name" name="full_name" required data-validate-minlen="3">
                <small class="field-error"></small>
            </div>
            <div class="form-group">
                <label>Email *</label>
                <input type="email" id="edit_email" name="email" required data-validate-type="email">
                <small class="field-error"></small>
            </div>
            <div class="form-group">
                <label>Rôle *</label>
                <select id="edit_role" name="role">
                    <option value="user">user (Patient)</option>
                    <option value="doctor">doctor (Médecin)</option>
                    <option value="clinic">clinic (Clinique)</option>
                    <option value="admin">admin (Administrateur)</option>
                </select>
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" id="edit_phone" name="phone">
            </div>
            <div class="form-group">
                <label>Gouvernorat</label>
                <select id="edit_governorate" name="governorate">
                    <?php foreach ($govs as $gov): ?>
                        <option value="<?= $e($gov) ?>"><?= $e($gov) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Spécialité</label>
                <input type="text" id="edit_specialty" name="specialty">
            </div>
            <div class="form-group">
                <label>Tarif (TND)</label>
                <input type="number" id="edit_fee" name="consultation_fee" step="0.5" min="0">
            </div>
            <div class="form-group form-full">
                <label>Nouveau mot de passe (laisser vide pour conserver l'actuel)</label>
                <input type="password" name="new_password" placeholder="Min 8 caractères si modification">
            </div>
            <div class="form-full">
                <button type="submit" class="btn-admin-primary"><i class="fa-solid fa-floppy-disk"></i> Enregistrer les modifications</button>
            </div>
        </form>
    </div>

<?php elseif ($activeTab === 'rdv'): ?>
    <div class="admin-card">
        <div class="admin-card-header">
            <h2><i class="fa-solid fa-calendar-check"></i> Supervision des Rendez-vous Médicaux</h2>
        </div>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Patient</th>
                        <th>Médecin</th>
                        <th>Date / Heure</th>
                        <th>CNAM &amp; Reste</th>
                        <th>Statut</th>
                        <th>Changer Statut</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($appointments as $rdv): ?>
                        <tr>
                            <td>#<?= $rdv->getId() ?></td>
                            <td><?= $e($rdv->getPatientName()) ?></td>
                            <td><?= $e($rdv->getDoctorName()) ?> (<?= $e($rdv->getDoctorSpecialty()) ?>)</td>
                            <td><?= $e($rdv->getAppointmentDate()) ?> à <?= $e($rdv->getAppointmentTime()) ?></td>
                            <td><?= strtoupper($e($rdv->getCnamCardType())) ?> &mdash; <?= number_format($rdv->getPatientPayRest(), 2) ?> TND</td>
                            <td><span class="status-pill status-<?= $e($rdv->getStatus()) ?>"><?= $e($rdv->getStatus()) ?></span></td>
                            <td>
                                <form method="POST" action="index.php?action=admin_rdv_status" class="inline-form">
                                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
                                    <input type="hidden" name="appointment_id" value="<?= $rdv->getId() ?>">
                                    <select name="status">
                                        <option value="confirmed" <?= $rdv->getStatus() === 'confirmed' ? 'selected' : '' ?>>confirmed</option>
                                        <option value="pending" <?= $rdv->getStatus() === 'pending' ? 'selected' : '' ?>>pending</option>
                                        <option value="completed" <?= $rdv->getStatus() === 'completed' ? 'selected' : '' ?>>completed</option>
                                        <option value="cancelled" <?= $rdv->getStatus() === 'cancelled' ? 'selected' : '' ?>>cancelled</option>
                                    </select>
                                    <button type="submit" class="btn-admin-secondary">OK</button>
                                </form>
                                <form method="POST" action="index.php?action=admin_rdv_delete" class="inline-form js-confirm-delete" data-confirm="Supprimer ce rendez-vous ?">
                                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
                                    <input type="hidden" name="appointment_id" value="<?= $rdv->getId() ?>">
                                    <button type="submit" class="btn-admin-delete">Suppr.</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($activeTab === 'clinics'): ?>
    <div class="admin-card mb-20">
        <div class="admin-card-header">
            <h2><i class="fa-solid fa-hospital"></i> Publier une Offre Clinique</h2>
        </div>
        <form method="POST" action="index.php?action=admin_offer_create" class="admin-form-grid" data-validate="true" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
            <div class="form-group">
                <label>Nom Clinique *</label>
                <input type="text" name="clinic_name" required data-validate-minlen="3">
                <small class="field-error"></small>
            </div>
            <div class="form-group">
                <label>Titre du Poste *</label>
                <input type="text" name="title" required data-validate-minlen="4">
                <small class="field-error"></small>
            </div>
            <div class="form-group">
                <label>Spécialité *</label>
                <input type="text" name="specialty" required data-validate-minlen="2">
                <small class="field-error"></small>
            </div>
            <div class="form-group">
                <label>Gouvernorat</label>
                <select name="governorate">
                    <?php foreach ($govs as $gov): ?>
                        <option value="<?= $e($gov) ?>"><?= $e($gov) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Contrat</label>
                <input type="text" name="contract_type" value="CDI">
            </div>
            <div class="form-group">
                <label>Rémunération</label>
                <input type="text" name="salary_range" placeholder="4 000 - 5 500 TND">
            </div>
            <div class="form-group form-full">
                <label>Description *</label>
                <textarea name="description" rows="2" required data-validate-minlen="10"></textarea>
                <small class="field-error"></small>
            </div>
            <div class="form-full">
                <button type="submit" class="btn-admin-primary">Publier l'offre</button>
            </div>
        </form>
    </div>

    <div class="admin-card">
        <div class="admin-card-header">
            <h2><i class="fa-solid fa-file-signature"></i> Candidatures Reçues</h2>
        </div>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Candidat</th>
                        <th>Offre &amp; Clinique</th>
                        <th>Expérience</th>
                        <th>Statut</th>
                        <th>Décision</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($candidatures as $cand): ?>
                        <tr>
                            <td><strong><?= $e($cand->getApplicantName()) ?></strong><br><small><?= $e($cand->getApplicantEmail()) ?> &bull; <?= $e($cand->getApplicantPhone()) ?></small></td>
                            <td><?= $e($cand->getOfferTitle()) ?><br><small class="muted"><?= $e($cand->getClinicName()) ?></small></td>
                            <td><?= $cand->getExperienceYears() ?> ans (<?= $e($cand->getSpecialty()) ?>)</td>
                            <td><span class="status-pill status-<?= $e($cand->getStatus()) ?>"><?= $e($cand->getStatus()) ?></span></td>
                            <td>
                                <form method="POST" action="index.php?action=admin_candidature_status" class="inline-form">
                                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
                                    <input type="hidden" name="candidature_id" value="<?= $cand->getId() ?>">
                                    <select name="status">
                                        <option value="pending" <?= $cand->getStatus() === 'pending' ? 'selected' : '' ?>>pending</option>
                                        <option value="accepted" <?= $cand->getStatus() === 'accepted' ? 'selected' : '' ?>>accepted</option>
                                        <option value="rejected" <?= $cand->getStatus() === 'rejected' ? 'selected' : '' ?>>rejected</option>
                                    </select>
                                    <button type="submit" class="btn-admin-secondary">Valider</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($activeTab === 'store'): ?>
    <div class="admin-card mb-20">
        <div class="admin-card-header">
            <h2><i class="fa-solid fa-box-open"></i> Ajouter un Produit Médical</h2>
        </div>
        <form method="POST" action="index.php?action=admin_product_create" class="admin-form-grid" data-validate="true" novalidate>
            <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
            <div class="form-group">
                <label>Catégorie *</label>
                <select name="category_id">
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>"><?= $e($cat['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Nom du produit *</label>
                <input type="text" name="name" required data-validate-minlen="3">
                <small class="field-error"></small>
            </div>
            <div class="form-group">
                <label>SKU (ex: RDV-NEW-05) *</label>
                <input type="text" name="sku" required data-validate-minlen="3">
                <small class="field-error"></small>
            </div>
            <div class="form-group">
                <label>Prix TND *</label>
                <input type="number" name="price_tnd" step="0.5" min="1" required>
            </div>
            <div class="form-group">
                <label>Stock *</label>
                <input type="number" name="stock" min="0" value="10" required>
            </div>
            <div class="form-group">
                <label><input type="checkbox" name="cnam_reimbursable" value="1"> Remboursable CNAM</label>
            </div>
            <div class="form-group form-full">
                <label>Description</label>
                <input type="text" name="description" placeholder="Détails médicaux...">
            </div>
            <div class="form-full">
                <button type="submit" class="btn-admin-primary">Ajouter le produit</button>
            </div>
        </form>
    </div>

    <div class="admin-card mb-20">
        <div class="admin-card-header"><h2>Catalogue Produits (<?= count($products) ?>)</h2></div>
        <div class="table-responsive">
            <table class="admin-table">
                <thead><tr><th>SKU</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th>Action</th></tr></thead>
                <tbody>
                    <?php foreach ($products as $prod): ?>
                        <tr>
                            <td><code><?= $e($prod->getSku()) ?></code></td>
                            <td><?= $e($prod->getName()) ?></td>
                            <td><?= $e($prod->getCategoryName()) ?></td>
                            <td><?= number_format($prod->getPriceTnd(), 2) ?> TND</td>
                            <td><?= $prod->getStock() ?></td>
                            <td>
                                <form method="POST" action="index.php?action=admin_product_update" class="inline-form">
                                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
                                    <input type="hidden" name="product_id" value="<?= $prod->getId() ?>">
                                    <input type="number" name="price_tnd" step="0.5" min="1" value="<?= $e((string) $prod->getPriceTnd()) ?>" style="width:72px;" aria-label="Prix TND">
                                    <input type="number" name="stock" min="0" value="<?= $prod->getStock() ?>" style="width:60px;" aria-label="Stock">
                                    <button type="submit" class="btn-admin-edit">Maj</button>
                                </form>
                                <form method="POST" action="index.php?action=admin_product_delete" class="inline-form js-confirm-delete" data-confirm="Supprimer ce produit ?">
                                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
                                    <input type="hidden" name="product_id" value="<?= $prod->getId() ?>">
                                    <button type="submit" class="btn-admin-delete">Supprimer</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="admin-card">
        <div class="admin-card-header"><h2>Commandes Clients</h2></div>
        <div class="table-responsive">
            <table class="admin-table">
                <thead><tr><th>#</th><th>Client</th><th>Articles</th><th>Paiement</th><th>Total</th><th>Statut</th></tr></thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>#<?= $order->getId() ?></td>
                            <td><?= $e($order->getCustomerName()) ?> (<?= $e($order->getGovernorate()) ?>)</td>
                            <td><?= $e($order->getItemsSummary()) ?></td>
                            <td><?= strtoupper($e($order->getPaymentMethod())) ?></td>
                            <td><strong><?= number_format($order->getTotalTnd(), 2) ?> TND</strong></td>
                            <td>
                                <form method="POST" action="index.php?action=admin_order_status" class="inline-form">
                                    <input type="hidden" name="csrf_token" value="<?= $e($csrfToken ?? '') ?>">
                                    <input type="hidden" name="order_id" value="<?= $order->getId() ?>">
                                    <select name="status">
                                        <option value="paid" <?= $order->getStatus() === 'paid' ? 'selected' : '' ?>>paid</option>
                                        <option value="pending" <?= $order->getStatus() === 'pending' ? 'selected' : '' ?>>pending</option>
                                        <option value="shipped" <?= $order->getStatus() === 'shipped' ? 'selected' : '' ?>>shipped</option>
                                        <option value="cancelled" <?= $order->getStatus() === 'cancelled' ? 'selected' : '' ?>>cancelled</option>
                                    </select>
                                    <button type="submit" class="btn-admin-secondary">OK</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

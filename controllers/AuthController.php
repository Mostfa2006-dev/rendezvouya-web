<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/Controller.php';

/**
 * AuthController — Authentification, Sécurité Sessions/CSRF, RBAC & CRUD Complet Utilisateurs (Workshop 1 + Module 1)
 */
class AuthController extends Controller
{
    private PDO $db;

    public const ALLOWED_ROLES = ['user', 'doctor', 'clinic', 'admin'];
    public const ALLOWED_BLOOD_GROUPS = ['', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    public const ALLOWED_GOVERNORATES = [
        'Tunis', 'Ariana', 'Ben Arous', 'Manouba', 'Nabeul', 'Zaghouan',
        'Bizerte', 'Béja', 'Jendouba', 'Kef', 'Siliana', 'Sousse',
        'Monastir', 'Mahdia', 'Sfax', 'Kairouan', 'Kasserine', 'Sidi Bouzid',
        'Gabès', 'Médenine', 'Tataouine', 'Gafsa', 'Tozeur', 'Kébili',
    ];

    public function __construct()
    {
        $this->db = Database::getConnexion();
    }

    // ------------------------------------------------------------------------
    // CONTRÔLE D'ACCÈS & SÉCURITÉ CSRF (Workshop 1)
    // ------------------------------------------------------------------------

    public function isAuthenticated(): bool
    {
        return isset($_SESSION['user_id'], $_SESSION['role']) && (int) $_SESSION['user_id'] > 0;
    }

    public function requireAuth(): void
    {
        if (!$this->isAuthenticated()) {
            header('Location: index.php?action=login');
            exit;
        }
    }

    public function hasRole(string $role): bool
    {
        return $this->isAuthenticated() && ($_SESSION['role'] ?? '') === $role;
    }

    public function hasAnyRole(array $roles): bool
    {
        return $this->isAuthenticated() && in_array($_SESSION['role'] ?? '', $roles, true);
    }

    public function requireRole(string $role): void
    {
        $this->requireAuth();
        if (!$this->hasRole($role)) {
            http_response_code(403);
            exit('Accès refusé (403) : vous ne disposez pas des permissions requises pour cet espace.');
        }
    }

    public function getCsrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return (string) $_SESSION['csrf_token'];
    }

    public function verifyCsrfToken(?string $token): bool
    {
        $sessionToken = $_SESSION['csrf_token'] ?? '';
        if (!is_string($token) || $sessionToken === '') {
            return false;
        }
        return hash_equals($sessionToken, $token);
    }

    // ------------------------------------------------------------------------
    // INSCRIPTION, CONNEXION & DÉCONNEXION
    // ------------------------------------------------------------------------

    public function register(array $post): array
    {
        $errors = [];
        $username = trim((string) ($post['username'] ?? ''));
        $fullName = trim((string) ($post['full_name'] ?? ''));
        $email = trim((string) ($post['email'] ?? ''));
        $phone = trim((string) ($post['phone'] ?? ''));
        $governorate = trim((string) ($post['governorate'] ?? 'Tunis'));
        $password = (string) ($post['password'] ?? '');
        $confirm = (string) ($post['password_confirm'] ?? '');

        if (!preg_match('/^[a-zA-Z0-9_\-]{3,50}$/', $username)) {
            $errors[] = 'Le nom d\'utilisateur doit contenir entre 3 et 50 caractères (lettres, chiffres, _ ou -).';
        }
        if (mb_strlen($fullName) < 3 || mb_strlen($fullName) > 120) {
            $errors[] = 'Le nom complet est obligatoire (minimum 3 caractères).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Adresse email invalide.';
        }
        if ($phone !== '' && !preg_match('/^[0-9\s\+\-]{8,20}$/', $phone)) {
            $errors[] = 'Numéro de téléphone invalide (minimum 8 chiffres).';
        }
        if (!in_array($governorate, self::ALLOWED_GOVERNORATES, true)) {
            $governorate = 'Tunis';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Le mot de passe doit contenir au moins 8 caractères.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Les deux mots de passe ne correspondent pas.';
        }

        if (empty($errors) && $this->existsByEmailOrUsername($email, $username)) {
            $errors[] = 'Un compte utilise déjà cet email ou ce nom d\'utilisateur.';
        }

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors'  => $errors,
                'old'     => compact('username', 'fullName', 'email', 'phone', 'governorate'),
            ];
        }

        // SÉCURITÉ : Rôle 'user' imposé côté serveur (aucune auto-promotion possible).
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password, role, full_name, phone, governorate)
             VALUES (:username, :email, :password, :role, :full_name, :phone, :governorate)'
        );
        $stmt->execute([
            ':username'    => $username,
            ':email'       => $email,
            ':password'    => $hashedPassword,
            ':role'        => 'user',
            ':full_name'   => $fullName,
            ':phone'       => $phone,
            ':governorate' => $governorate,
        ]);

        $newId = (int) $this->db->lastInsertId();
        $this->logHistory($newId, 'AUTH_REGISTER', 'Inscription réussie sur la plateforme Rendezvouya');

        return ['success' => true, 'user_id' => $newId];
    }

    public function login(array $post): array
    {
        $email = trim((string) ($post['email'] ?? ''));
        $password = (string) ($post['password'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            return [
                'success' => false,
                'errors'  => ['Veuillez saisir une adresse email valide et un mot de passe.'],
                'old'     => ['email' => $email],
            ];
        }

        $user = $this->findByEmail($email);
        if ($user === null || !password_verify($password, $user->getPassword())) {
            // SÉCURITÉ : Message volontairement générique pour éviter l'énumération d'emails.
            return [
                'success' => false,
                'errors'  => ['Email ou mot de passe incorrect.'],
                'old'     => ['email' => $email],
            ];
        }

        // Rehash automatique si l'algorithme par défaut évolue
        if (password_needs_rehash($user->getPassword(), PASSWORD_DEFAULT)) {
            $rehashStmt = $this->db->prepare('UPDATE users SET password = :pw WHERE id = :id');
            $rehashStmt->execute([':pw' => password_hash($password, PASSWORD_DEFAULT), ':id' => $user->getId()]);
        }

        // SÉCURITÉ : Prévention du détournement / fixation de session
        session_regenerate_id(true);

        $_SESSION['user_id'] = $user->getId();
        $_SESSION['username'] = $user->getUsername();
        $_SESSION['full_name'] = $user->getFullName() !== '' ? $user->getFullName() : $user->getUsername();
        $_SESSION['role'] = $user->getRole();
        $_SESSION['last_activity'] = time();
        unset($_SESSION['csrf_token']);

        $this->logHistory($user->getId(), 'AUTH_LOGIN', 'Connexion sécurisée (' . $user->getRole() . ')');

        return ['success' => true, 'role' => $user->getRole()];
    }

    public function logout(): void
    {
        if ($this->isAuthenticated()) {
            $this->logHistory((int) $_SESSION['user_id'], 'AUTH_LOGOUT', 'Déconnexion explicite');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires'  => time() - 42000,
                    'path'     => $params['path'],
                    'domain'   => $params['domain'],
                    'secure'   => (bool) $params['secure'],
                    'httponly' => (bool) $params['httponly'],
                    'samesite' => $params['samesite'] ?? 'Lax',
                ]
            );
        }

        session_destroy();
    }

    // ------------------------------------------------------------------------
    // REQUETES READ UTILISATEURS & STATISTIQUES
    // ------------------------------------------------------------------------

    public function findByEmail(string $email): ?UserModel
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch();
        return $row ? UserModel::fromArray($row) : null;
    }

    public function findById(int $id): ?UserModel
    {
        $stmt = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        return $row ? UserModel::fromArray($row) : null;
    }

    public function existsByEmailOrUsername(string $email, string $username, int $excludeId = 0): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM users WHERE (email = :email OR username = :username) AND id != :exclude_id'
        );
        $stmt->execute([
            ':email'      => $email,
            ':username'   => $username,
            ':exclude_id' => $excludeId,
        ]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * @return UserModel[]
     */
    public function getAllUsers(string $search = '', string $roleFilter = ''): array
    {
        $sql = 'SELECT * FROM users WHERE 1=1';
        $params = [];

        if ($search !== '') {
            $sql .= ' AND (username LIKE :q1 OR email LIKE :q2 OR full_name LIKE :q3 OR specialty LIKE :q4)';
            $like = '%' . $search . '%';
            $params[':q1'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
            $params[':q4'] = $like;
        }

        if ($roleFilter !== '' && in_array($roleFilter, self::ALLOWED_ROLES, true)) {
            $sql .= ' AND role = :role';
            $params[':role'] = $roleFilter;
        }

        $sql .= ' ORDER BY id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $users = [];
        foreach ($rows as $row) {
            $users[] = UserModel::fromArray($row);
        }
        return $users;
    }

    public function countByRole(string $role): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM users WHERE role = :role');
        $stmt->execute([':role' => $role]);
        return (int) $stmt->fetchColumn();
    }

    public function countAllUsers(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) FROM users');
        return (int) $stmt->fetchColumn();
    }

    // ------------------------------------------------------------------------
    // CRUD COMPLET ADMIN : CREATE / UPDATE / DELETE UTILISATEURS & ROLES
    // ------------------------------------------------------------------------

    public function createUserByAdmin(array $post): array
    {
        $errors = [];
        $username = trim((string) ($post['username'] ?? ''));
        $fullName = trim((string) ($post['full_name'] ?? ''));
        $email = trim((string) ($post['email'] ?? ''));
        $password = (string) ($post['password'] ?? '');
        $role = trim((string) ($post['role'] ?? 'user'));
        $phone = trim((string) ($post['phone'] ?? ''));
        $governorate = trim((string) ($post['governorate'] ?? 'Tunis'));
        $specialty = trim((string) ($post['specialty'] ?? ''));
        $cnamMode = trim((string) ($post['cnam_mode'] ?? 'Conventionné CNAM'));
        $fee = (float) ($post['consultation_fee'] ?? 60.0);

        if (!preg_match('/^[a-zA-Z0-9_\-]{3,50}$/', $username)) {
            $errors[] = 'Nom d\'utilisateur invalide (3-50 caractères alphanumériques, _ ou -).';
        }
        if (mb_strlen($fullName) < 3) {
            $errors[] = 'Le nom complet est requis (min 3 caractères).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email invalide.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Le mot de passe initial doit contenir au moins 8 caractères.';
        }
        if (!in_array($role, self::ALLOWED_ROLES, true)) {
            $errors[] = 'Rôle utilisateur non autorisé.';
        }
        if ($role === 'doctor' && $specialty === '') {
            $errors[] = 'La spécialité est obligatoire pour un compte médecin.';
        }
        if (!in_array($governorate, self::ALLOWED_GOVERNORATES, true)) {
            $governorate = 'Tunis';
        }
        if ($fee < 0 || $fee > 500) {
            $errors[] = 'Le tarif de consultation doit être compris entre 0 et 500 TND.';
        }

        if (empty($errors) && $this->existsByEmailOrUsername($email, $username)) {
            $errors[] = 'Email ou nom d\'utilisateur déjà utilisé.';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $stmt = $this->db->prepare(
            'INSERT INTO users (username, email, password, role, full_name, phone, governorate, specialty, cnam_mode, consultation_fee)
             VALUES (:username, :email, :password, :role, :full_name, :phone, :governorate, :specialty, :cnam_mode, :fee)'
        );
        $stmt->execute([
            ':username'    => $username,
            ':email'       => $email,
            ':password'    => password_hash($password, PASSWORD_DEFAULT),
            ':role'        => $role,
            ':full_name'   => $fullName,
            ':phone'       => $phone,
            ':governorate' => $governorate,
            ':specialty'   => $specialty,
            ':cnam_mode'   => $cnamMode,
            ':fee'         => $fee,
        ]);

        return ['success' => true, 'message' => "Utilisateur « {$username} » créé avec le rôle {$role}."];
    }

    public function updateUserByAdmin(array $post): array
    {
        $id = (int) ($post['user_id'] ?? 0);
        $existing = $this->findById($id);
        if ($existing === null) {
            return ['success' => false, 'errors' => ['Utilisateur introuvable.']];
        }

        $errors = [];
        $username = trim((string) ($post['username'] ?? $existing->getUsername()));
        $fullName = trim((string) ($post['full_name'] ?? $existing->getFullName()));
        $email = trim((string) ($post['email'] ?? $existing->getEmail()));
        $role = trim((string) ($post['role'] ?? $existing->getRole()));
        $phone = trim((string) ($post['phone'] ?? ''));
        $governorate = trim((string) ($post['governorate'] ?? 'Tunis'));
        $specialty = trim((string) ($post['specialty'] ?? ''));
        $fee = (float) ($post['consultation_fee'] ?? 60.0);
        $newPassword = (string) ($post['new_password'] ?? '');

        if (!preg_match('/^[a-zA-Z0-9_\-]{3,50}$/', $username)) {
            $errors[] = 'Nom d\'utilisateur invalide.';
        }
        if (mb_strlen($fullName) < 3) {
            $errors[] = 'Nom complet invalide.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email invalide.';
        }
        if (!in_array($role, self::ALLOWED_ROLES, true)) {
            $errors[] = 'Rôle invalide.';
        }
        if ($existing->getRole() === 'admin' && $role !== 'admin' && $this->countByRole('admin') <= 1) {
            $errors[] = 'Impossible de rétrograder le dernier administrateur du système.';
        }
        if ($newPassword !== '' && strlen($newPassword) < 8) {
            $errors[] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
        }
        if (empty($errors) && $this->existsByEmailOrUsername($email, $username, $id)) {
            $errors[] = 'Un autre compte utilise déjà cet email ou ce nom d\'utilisateur.';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        if (!in_array($governorate, self::ALLOWED_GOVERNORATES, true)) {
            $governorate = 'Tunis';
        }

        $sql = 'UPDATE users
                SET username = :username,
                    full_name = :full_name,
                    email = :email,
                    role = :role,
                    phone = :phone,
                    governorate = :governorate,
                    specialty = :specialty,
                    consultation_fee = :fee';
        $params = [
            ':username'    => $username,
            ':full_name'   => $fullName,
            ':email'       => $email,
            ':role'        => $role,
            ':phone'       => $phone,
            ':governorate' => $governorate,
            ':specialty'   => $specialty,
            ':fee'         => $fee,
            ':id'          => $id,
        ];

        if ($newPassword !== '') {
            $sql .= ', password = :password';
            $params[':password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $sql .= ' WHERE id = :id';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        $this->logHistory($id, 'ADMIN_USER_UPDATE', "Profil mis à jour par l'administrateur (Rôle : {$role})");

        return ['success' => true, 'message' => "Utilisateur #{$id} (« {$username} ») mis à jour avec succès."];
    }

    public function deleteUserByAdmin(int $targetUserId, int $currentAdminId): array
    {
        if ($targetUserId <= 0) {
            return ['success' => false, 'errors' => ['Identifiant utilisateur invalide.']];
        }
        if ($targetUserId === $currentAdminId) {
            return ['success' => false, 'errors' => ['Sécurité : vous ne pouvez pas supprimer votre propre compte administrateur connecté.']];
        }

        $user = $this->findById($targetUserId);
        if ($user === null) {
            return ['success' => false, 'errors' => ['Utilisateur introuvable.']];
        }
        if ($user->getRole() === 'admin' && $this->countByRole('admin') <= 1) {
            return ['success' => false, 'errors' => ['Impossible de supprimer le dernier administrateur actif.']];
        }

        $stmt = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $stmt->execute([':id' => $targetUserId]);

        return ['success' => true, 'message' => 'Utilisateur « ' . $user->getUsername() . ' » supprimé définitivement.'];
    }

    // ------------------------------------------------------------------------
    // MODULE 1 FRONT OFFICE : FICHE MEDICALE & HISTORIQUE PATIENT
    // ------------------------------------------------------------------------

    public function updatePatientFiche(int $userId, array $post): array
    {
        $errors = [];
        $fullName = trim((string) ($post['full_name'] ?? ''));
        $phone = trim((string) ($post['phone'] ?? ''));
        $governorate = trim((string) ($post['governorate'] ?? 'Tunis'));
        $bloodGroup = trim((string) ($post['blood_group'] ?? ''));
        $allergies = trim((string) ($post['allergies'] ?? ''));
        $chronicConditions = trim((string) ($post['chronic_conditions'] ?? ''));

        if (mb_strlen($fullName) < 3) {
            $errors[] = 'Le nom complet doit comporter au moins 3 caractères.';
        }
        if ($phone !== '' && !preg_match('/^[0-9]{8}$/', preg_replace('/\s+/', '', $phone))) {
            $errors[] = 'Le numéro de téléphone tunisien doit comporter exactement 8 chiffres.';
        }
        if (!in_array($bloodGroup, self::ALLOWED_BLOOD_GROUPS, true)) {
            $errors[] = 'Groupe sanguin invalide.';
        }
        if (!in_array($governorate, self::ALLOWED_GOVERNORATES, true)) {
            $governorate = 'Tunis';
        }

        if (!empty($errors)) {
            return ['success' => false, 'errors' => $errors];
        }

        $stmt = $this->db->prepare(
            'UPDATE users
             SET full_name = :full_name,
                 phone = :phone,
                 governorate = :governorate,
                 blood_group = :blood_group,
                 allergies = :allergies,
                 chronic_conditions = :chronic
             WHERE id = :id'
        );
        $stmt->execute([
            ':full_name'   => $fullName,
            ':phone'       => preg_replace('/\s+/', '', $phone),
            ':governorate' => $governorate,
            ':blood_group' => $bloodGroup,
            ':allergies'   => $allergies,
            ':chronic'     => $chronicConditions,
            ':id'          => $userId,
        ]);

        $_SESSION['full_name'] = $fullName;
        $this->logHistory($userId, 'FICHE_UPDATE', 'Mise à jour de la fiche santé (Groupe: ' . ($bloodGroup ?: 'Non renseigné') . ')');

        return ['success' => true, 'message' => 'Votre fiche médicale et vos coordonnées ont été enregistrées.'];
    }

    public function getUserHistory(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT action_type, description, created_at
             FROM user_history
             WHERE user_id = :user_id
             ORDER BY id DESC
             LIMIT 15'
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function logHistory(int $userId, string $actionType, string $description): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO user_history (user_id, action_type, description)
             VALUES (:user_id, :action_type, :description)'
        );
        $stmt->execute([
            ':user_id'     => $userId,
            ':action_type' => mb_substr($actionType, 0, 60),
            ':description' => mb_substr($description, 0, 255),
        ]);
    }
}

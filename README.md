# Rendezvouya — Plateforme Médicale PHP MVC (ESPRIT 2A Technologies Web)

Copie complète et conforme de la plateforme **Rendezvouya** réalisée selon l'architecture **MVC 3 couches en PHP 8+ / PDO MySQL**, en stricte application des consignes de validation ESPRIT et des deux ateliers officiels :
- **Workshop 1 : Sessions & Sécurité PHP** (Authentification, `password_hash`, régénération de session, timeout 30 min, CSRF `hash_equals`, en-têtes HTTP de sécurité, contrôle d'accès par rôle, requêtes préparées PDO, échappement XSS).
- **Workshop 2 : Intégration de Templates Front Office & Back Office** (Découpage modulaire `views/includes/` et `views/partials/`, capture `ob_start()` / `ob_get_clean()`, séparation visuelle claire Front / Back Office).

---

## 1. Architecture & Modules Métiers Implémentés

| Module | Espace | Fonctionnalités principales |
| :--- | :--- | :--- |
| **Module 1 : Gestion Utilisateurs & Fiche** | Front + Back Office | Inscription, Connexion, Profil patient (Groupe sanguin, allergies, APCI), Historique d'activité, **CRUD Complet Utilisateurs & Rôles** (`user`, `doctor`, `clinic`, `admin`) côté Admin. |
| **Module 2 : Gestion RDV & Profils Med.tn « 1-2-3 »** | Front + Back Office | Profils simplifiés « en mots simples », actes cliquables, **Simulateur 4 cartes CNAM** (Carnet Jaune 70%, Rouge 90%, APCI 100%, Sans CNAM), calendrier de réservation anti-doublon et gestion statuts RDV. |
| **Module 3 : Clinique / Offre / Candidature** | Front + Back Office | Publication d'offres par les cliniques/admins, filtrage par gouvernorat, formulaire de candidature validé PHP + JS, suivi et validation des candidatures. |
| **Modules 4 & 5 : Produit / Catégorie & Panier / Paiement** | Front + Back Office | Catalogue parapharmacie filtré par catégorie, gestion de stock, panier en session, validation commande avec paiement **Carte Bancaire / e-Dinar / Espèces à la livraison**. |
| **Module 6 : Chat IA & Secrétaire IA** | Front Office | Orientation symptômes vers le bon spécialiste médical (Cardiologie, Pédiatrie, Dermatologie, Ophtalmologie, ORL, Médecine Générale), alerte urgence **SAMU 190**, réservation en 1 clic. |

---

## 2. Arborescence MVC Stricte

```text
rendezvouya-esprit-mvc/
├── index.php                     # Front Controller (?action=...), cookies sécurisés, timeout 1800s, CSP & CSRF
├── database.sql                  # Schéma MySQL InnoDB complet + comptes & données de démonstration
├── README.md                     # Documentation projet, installation & workflow GitHub
├── UML_DIAGRAMS.md               # Diagramme de Cas d'Utilisation corrigé + Diagramme de Classes MVC
├── config/
│   └── database.php              # Singleton PDO (Database::getConnexion())
├── models/                       # Entités pures (attributs privés + getters/setters + fromArray uniquement)
│   ├── UserModel.php
│   ├── AppointmentModel.php
│   ├── ClinicOfferModel.php
│   ├── CandidatureModel.php
│   ├── ProductModel.php
│   └── OrderModel.php
├── controllers/                  # Logique métier, requêtes PDO préparées, validation PHP, CSRF & RBAC
│   ├── Controller.php            # Base Controller (capture() + render())
│   ├── AuthController.php        # Auth, Sessions, CSRF, Fiche Patient & CRUD complet Utilisateurs
│   ├── FrontController.php       # Logique des 6 modules Front Office
│   └── AdminController.php       # Supervision Back Office (requireRole('admin'))
├── views/
│   ├── layout.php                # Layout maître Front Office
│   ├── layout_admin.php          # Layout maître Back Office (Sidebar sombre + badge BACKOFFICE)
│   ├── includes/                 # Partiels Front Office (head, spinner, navbar + navActive, footer, scripts)
│   ├── partials/                 # Partiels Back Office (head, sidebar + isActive, header, footer, scripts)
│   ├── login.php                 # Connexion + flash messages + validation PHP/JS
│   ├── register.php              # Inscription sécurisée (rôle 'user' forcé côté serveur)
│   ├── user_space.php            # Module 1 : Fiche médicale & historique + RDV
│   ├── directory.php             # Module 2 : Annuaire Med.tn simplifié « 1-2-3 », simulateur CNAM & RDV
│   ├── offers.php                # Module 3 : Offres cliniques & candidatures
│   ├── store.php                 # Modules 4 & 5 : Produits, panier & paiement carte/e-Dinar
│   ├── assistant.php             # Module 6 : Chat IA orientation symptômes -> médecin
│   └── admin_space.php           # Console Back Office : KPIs + CRUD Utilisateurs + Supervision modules
└── assets/
    ├── css/style.css             # Feuille de style Front Office
    ├── css/admin.css             # Feuille de style Back Office distincte
    └── js/validation.js          # Validation client JS sur tous les formulaires + interactions DOM sans JS inline
```

---

## 3. Matrice de Sécurité & Validation (10 Couches Workshop 1)

1. **Hachage des mots de passe** : `password_hash($pw, PASSWORD_DEFAULT)` (Bcrypt) et `password_verify()`.
2. **Cookies de session durcis** : `session.use_strict_mode = 1`, `cookie_httponly = 1`, `cookie_samesite = Lax` avant `session_start()`.
3. **Anti-fixation de session** : `session_regenerate_id(true)` systématique à chaque connexion.
4. **Expiration d'inactivité** : Déconnexion automatique après `1800` secondes (30 minutes).
5. **Déconnexion complète** : Suppression `$_SESSION`, expiration cookie `setcookie()`, et `session_destroy()` déclenchée uniquement par `POST` protégé par CSRF.
6. **Protection CSRF** : Jeton `bin2hex(random_bytes(32))` vérifié avec `hash_equals()` sur tous les formulaires `POST`.
7. **Contrôle d'accès RBAC** : `requireAuth()` sur le Front Office, `requireRole('admin')` (HTTP 403) sur tout le Back Office ; rôle `'user'` imposé à l'inscription ; protection contre la suppression ou rétrogradation du dernier administrateur.
8. **Requêtes SQL préparées** : 100 % des requêtes passent par `PDO::prepare()` + `execute()` avec `ATTR_EMULATE_PREPARES => false`.
9. **Protection XSS & En-têtes HTTP** : Échappement systématique `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')`, `X-Frame-Options: DENY`, `X-Content-Type-Options: nosniff`, `Content-Security-Policy`.
10. **Double validation des saisies (PHP + JavaScript)** : Contrôle serveur dans les contrôleurs (`$errors` + champs pré-remplis `$old`) doublé d'une validation client temps réel dans `assets/js/validation.js`.

---

## 4. Installation & Exécution (XAMPP / WAMP / Laragon)

1. **Copier le dossier du projet** dans le répertoire web de votre serveur local :
   - XAMPP : `C:\xampp\htdocs\rendezvouya-esprit-mvc`
   - WAMP : `C:\wamp64\www\rendezvouya-esprit-mvc`
2. **Démarrer Apache et MySQL** depuis le panneau de contrôle XAMPP/WAMP.
3. **Importer la base de données** dans phpMyAdmin (`http://localhost/phpmyadmin`) :
   - Importer le fichier `database.sql` (crée automatiquement la base `rendezvouya_db`, toutes les tables et le jeu de données de démonstration).
4. **Configuration PDO (optionnelle)** :
   - `config/database.php` utilise par défaut `host=localhost`, `dbname=rendezvouya_db`, `user=root`, mot de passe vide `''`. Surchargeable via variables d'environnement `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
5. **Lancer l'application** dans le navigateur :
   - URL : `http://localhost/rendezvouya-esprit-mvc/index.php`

### Comptes de Démonstration (mot de passe commun : `password`)

| Rôle | Email | Accès principal |
| :--- | :--- | :--- |
| **Admin (Back Office)** | `admin@rendezvouya.tn` | Console Back Office (CRUD complet Utilisateurs + Supervision) |
| **Patient (Front Office)** | `patient@rendezvouya.tn` | Fiche santé, Prise de RDV Med.tn, Parapharmacie, Assistant IA |
| **Médecin (Cardiologie)** | `amira.khelifi@rendezvouya.tn` | Profil Med.tn & gestion des rendez-vous patients |
| **Clinique** | `clinique@rendezvouya.tn` | Offres cliniques & candidatures |

---

## 5. Organisation Git & GitHub Project Board (Consignes Équipe ESPRIT)

### Structure recommandée des branches Git
- `main` : version stable prête pour la validation sur machine unique.
- `develop` : branche d'intégration continue des modules.
- `feature/module-1-users-crud` : Membre 1 — Gestion Utilisateurs, Rôles, Fiche & Sécurité Sessions.
- `feature/module-2-rdv-medtn` : Membre 2 — Annuaire Med.tn, Simulateur CNAM & Calendrier RDV.
- `feature/module-3-cliniques-offres` : Membre 3 — Offres Cliniques & Candidatures.
- `feature/module-4-5-store-paiement` : Membre 4 — Produits, Catégories, Panier & Paiement.
- `feature/module-6-assistant-ia` : Membre 5 — Chat IA Symptômes & Secrétaire IA.

### Commandes types d'intégration
```bash
git checkout develop
git pull origin develop
git checkout -b feature/module-X-description
git add .
git commit -m "feat(module-X): implémentation MVC et validation PHP/JS"
git push -u origin feature/module-X-description
```
Chaque membre ouvre ensuite une **Pull Request** vers `develop`, liée à sa carte dans le **GitHub Project Board** (`Todo` → `In Progress` → `Review` → `Done`).

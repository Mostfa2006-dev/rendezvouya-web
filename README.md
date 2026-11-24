# Rendezvouya — Plateforme Médicale PHP MVC (ESPRIT 2A)

Application web de gestion médicale en Tunisie développée en **PHP 8+**, architecture **MVC 3 couches**, **POO** et **PDO (MySQL)**, compatible **XAMPP** (Suivi 2 — Technologies Web 2A).

---

## 1. Modules implémentés

| Module | Front Office | Back Office |
| :--- | :--- | :--- |
| **1. Gestion Utilisateurs (Fiche & Historique)** | Inscription, Connexion, Fiche médicale patient (groupe sanguin, allergies, antécédents), Historique d'activité (`user_history`). | CRUD complet Utilisateurs & Rôles (`user`, `doctor`, `clinic`, `admin`), recherche et filtre par rôle. |
| **2. Gestion RDV & Calendrier** | Annuaire médecins (filtre spécialité / gouvernorat), réservation anti-doublon, **Calendrier mensuel** pour le patient (`user_space.php`) et **Agenda mensuel** pour le médecin (`doctor_space.php`). | Liste des rendez-vous, mise à jour des statuts (`confirmed`, `pending`, `completed`, `cancelled`) et suppression. |
| **3. Gestion Clinique / Offre / Candidature** | Offres d'emploi publiques (`offers.php`), dépôt de candidature, et **Espace Clinique** dédié (`clinic_space.php` : médecins du gouvernorat de la clinique, publication d'offres, acceptation/refus des candidatures). | Publication d'offres et validation des candidatures. |
| **4. Gestion Produit / Catégorie & Panier / Paiement** | Catalogue parapharmacie filtré par catégorie, gestion de stock, panier en session et paiement (**Carte Bancaire**, **e-Dinar**, **Espèces à la livraison**) + historique des commandes (`store.php`). | CRUD Catégories & Produits, suivi et mise à jour des commandes. |
| **5. Gestion Chat IA + Secrétaire IA** | Orientation des symptômes vers la spécialité adaptée, alerte urgence **SAMU 190**, recommandation de médecin et historique (`assistant.php`). | — |

---

## 2. Architecture MVC du projet

```text
Projet Web 2627/
├── index.php                     # Front Controller (?action=...), sessions, timeout 30 min, CSRF, routage par rôle
├── database.sql                  # Schéma MySQL InnoDB (9 tables + données de démonstration UTF-8)
├── README.md                     # Documentation (installation, configuration, exécution)
├── config/
│   └── database.php              # Singleton PDO (Database::getConnexion())
├── models/                       # Entités POO pures (attributs privés, getters/setters, fromArray)
│   ├── UserModel.php
│   ├── AppointmentModel.php
│   ├── ClinicOfferModel.php
│   ├── CandidatureModel.php
│   ├── ProductModel.php
│   └── OrderModel.php
├── controllers/                  # Logique métier, requêtes PDO préparées, validation PHP & RBAC
│   ├── Controller.php            # Contrôleur de base (render, capture, échappement XSS)
│   ├── AuthController.php        # Auth, Sessions, CSRF, Fiche, Historique & CRUD Utilisateurs
│   ├── FrontController.php       # Logique des modules Front Office (Patient, Médecin, Clinique)
│   └── AdminController.php       # Supervision Back Office (requireRole('admin'))
├── views/
│   ├── layout.php                # Layout Front Office + views/includes/ (head, navbar, calendar, footer, scripts)
│   ├── layout_admin.php          # Layout Back Office + views/partials/ (barre horizontale sticky, header, footer)
│   ├── login.php / register.php  # Connexion & Inscription
│   ├── directory.php             # Annuaire médecins & Prise de RDV
│   ├── user_space.php            # Fiche patient, historique & calendrier RDV
│   ├── doctor_space.php          # Agenda mensuel médecin & gestion des RDV patients
│   ├── clinic_space.php          # Espace clinique (médecins du gouvernorat, offres, candidatures)
│   ├── offers.php                # Offres cliniques publiques & candidatures
│   ├── store.php                 # Produits, catégories, panier & paiement
│   ├── assistant.php             # Chat IA & orientation symptômes
│   └── admin_space.php           # Console Back Office (4 onglets CRUD)
└── assets/
    ├── css/style.css             # Styles Front Office & Calendrier
    ├── css/admin.css             # Styles Back Office (navigation horizontale sticky)
    └── js/validation.js          # Validation client JS des formulaires & interactions UI
```

---

## 3. Sécurité & Validation

- **Authentification & Sessions** : Mots de passe hachés (`password_hash` / `password_verify`), régénération d'ID de session à la connexion (`session_regenerate_id(true)`), cookies `HttpOnly` + `SameSite=Lax`, expiration automatique après 30 minutes d'inactivité.
- **Protection CSRF & XSS** : Jeton CSRF vérifié via `hash_equals()` sur toutes les requêtes `POST`, échappement `htmlspecialchars(..., ENT_QUOTES, 'UTF-8')` sur tous les affichages.
- **Contrôle d'accès par rôle (RBAC)** : `requireAuth()` sur les espaces protégés, `requireRole('admin')`, `requireRole('doctor')`, `requireRole('clinic')` (HTTP 403 en cas d'accès non autorisé).
- **Base de données (PDO)** : 100 % des requêtes utilisent `PDO::prepare()` + `execute()` avec `ATTR_EMULATE_PREPARES => false`.
- **Double validation** : Validation côté client en JavaScript (`assets/js/validation.js`) doublée d'une validation côté serveur en PHP dans les contrôleurs.

---

## 4. Installation, Configuration & Exécution (XAMPP)

1. **Placer le projet dans XAMPP** :
   - Copier le dossier dans `C:\xampp\htdocs\Projet Web 2627`.
2. **Démarrer les services** :
   - Ouvrir **XAMPP Control Panel** et démarrer **Apache** (port 80) et **MySQL** (port 3306).
3. **Importer la base de données** :
   - Ouvrir phpMyAdmin (`http://localhost/phpmyadmin`), onglet **Importer**, puis sélectionner `database.sql` (encodage **UTF-8** / `utf8mb4`).
   - Ou en ligne de commande :
     ```bash
     C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 < database.sql
     ```
4. **Configuration PDO (`config/database.php`)** :
   - Par défaut : `host=localhost`, `port=3306`, `dbname=rendezvouya_db`, `user=root`, mot de passe vide `''`.
5. **Lancer l'application** :
   - Ouvrir dans le navigateur : **`http://localhost/Projet%20Web%202627/`**

---

## 5. Comptes de démonstration

Mot de passe commun pour tous les comptes : **`password`**

| Rôle | Email | Espace d'accueil |
| :--- | :--- | :--- |
| **Admin** | `admin@rendezvouya.tn` | Back Office (CRUD Utilisateurs, RDV, Offres, Store) |
| **Patient** | `patient@rendezvouya.tn` | Annuaire Médecins, Fiche & Calendrier, Store, Assistant IA |
| **Médecin** | `amira.khelifi@rendezvouya.tn` | Agenda Médecin & gestion des RDV patients |
| **Clinique** | `clinique@rendezvouya.tn` | Espace Clinique (médecins du gouvernorat, offres & candidatures) |

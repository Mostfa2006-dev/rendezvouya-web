# Diagrammes UML — Rendezvouya PHP MVC (ESPRIT 2A)

Ce document présente les diagrammes UML corrigés conformément aux remarques d'encadrement :
1. **Diagramme de Cas d'Utilisation (Use Case Diagram)** corrigé : frontière système explicite, séparation stricte **Front Office / Back Office**, relations `<<include>>` obligatoires vers `S'authentifier` et `<<extend>>` pour les actions optionnelles (simulation CNAM, alerte urgence SAMU 190, changement de mot de passe).
2. **Diagramme de Classes (Class Diagram)** aligné à 100 % sur le code PHP MVC (`Database` Singleton, 6 `Models` purs, 4 `Controllers`).

---

## 1. Diagramme de Cas d'Utilisation Corrigé (Use Case Diagram)

### Corrections intégrées suite aux remarques d'encadrement :
- **Frontière du système** explicite : `Système Web Rendezvouya (Front Office & Back Office)`.
- **Acteurs clairement hiérarchisés** :
  - `Visiteur` (non authentifié : Inscription, Connexion)
  - `Utilisateur Authentifié` (généralisation de `Patient`, `Médecin`, `Clinique`)
  - `Administrateur` (Back Office uniquement, protégé par RBAC `admin`)
  - `Système CNAM / Passerelle Paiement` (acteur secondaire)
- **Relations `<<include>>`** : Toute opération métier Front Office inclut obligatoirement `S'authentifier`, et toute soumission inclut `Valider les saisies & Jeton CSRF`.
- **Relations `<<extend>>`** : `Simuler remboursement CNAM` étend `Prendre un rendez-vous`; `Déclencher alerte SAMU 190` étend `Consulter Assistant IA Symptômes`.

```mermaid
flowchart LR
    V(["👤 Visiteur"])
    P(["🧑‍⚕️ Patient / Utilisateur"])
    M(["👨‍⚕️ Médecin / Clinique"])
    A(["🛡️ Administrateur"])
    CNAM(["🏥 Service CNAM / Paiement"])

    subgraph SYS["Système Web Rendezvouya PHP MVC"]
        UC_AUTH(("S'authentifier<br/>& Vérifier Session"))
        UC_REG(("S'inscrire<br/>(Rôle user imposé)"))
        UC_VALID(("Valider saisies PHP/JS<br/>& Jeton CSRF"))

        subgraph FO["Espace Front Office"]
            UC_FICHE(("Gérer Fiche Santé<br/>& Historique"))
            UC_DIR(("Consulter Profils Med.tn<br/>& Prendre RDV"))
            UC_CNAM(("Simuler Carte CNAM<br/>Jaune / Rouge / APCI"))
            UC_OFFER(("Postuler aux Offres<br/>Cliniques"))
            UC_STORE(("Commander Parapharmacie<br/>& Payer Carte/e-Dinar"))
            UC_AI(("Décrire Symptômes au Chat IA<br/>& Secrétaire IA"))
            UC_SAMU(("Afficher Alerte<br/>Urgence SAMU 190"))
        end

        subgraph BO["Espace Back Office (Rôle Admin)"]
            UC_CRUD_USER(("Gérer Utilisateurs & Rôles<br/>CRUD Complet"))
            UC_ADMIN_MOD(("Superviser RDV, Offres,<br/>Candidatures, Produits & Commandes"))
        end
    end

    V --> UC_REG
    V --> UC_AUTH
    UC_REG -.->|"&lt;&lt;include&gt;&gt;"| UC_VALID

    P --> UC_FICHE
    P --> UC_DIR
    P --> UC_STORE
    P --> UC_AI
    M --> UC_OFFER
    M --> UC_DIR

    UC_FICHE -.->|"&lt;&lt;include&gt;&gt;"| UC_AUTH
    UC_DIR -.->|"&lt;&lt;include&gt;&gt;"| UC_AUTH
    UC_OFFER -.->|"&lt;&lt;include&gt;&gt;"| UC_AUTH
    UC_STORE -.->|"&lt;&lt;include&gt;&gt;"| UC_AUTH
    UC_AI -.->|"&lt;&lt;include&gt;&gt;"| UC_AUTH

    UC_CNAM -.->|"&lt;&lt;extend&gt;&gt;"| UC_DIR
    UC_SAMU -.->|"&lt;&lt;extend&gt;&gt;"| UC_AI

    A --> UC_CRUD_USER
    A --> UC_ADMIN_MOD
    UC_CRUD_USER -.->|"&lt;&lt;include&gt;&gt;"| UC_AUTH
    UC_CRUD_USER -.->|"&lt;&lt;include&gt;&gt;"| UC_VALID

    UC_CNAM --- CNAM
    UC_STORE --- CNAM
```

---

## 2. Diagramme de Classes Complet (Architecture MVC Stricte)

Respect strict du **Workshop 1** :
- Les **Entités (`models/`)** contiennent uniquement les attributs privés, getters/setters et `fromArray()`.
- Les **Contrôleurs (`controllers/`)** portent toute la logique métier, les requêtes PDO préparées via `Database::getConnexion()`, la sécurité CSRF et le contrôle d'accès par rôle.

```mermaid
classDiagram
    class Database {
        -PDO $pdo$
        -__construct()
        +getConnexion()$ PDO
    }

    class Controller {
        <<abstract>>
        #capture(string $filePath, array $data) string
        +render(string $view, array $data, string $layout) void
        +e(?string $value)$ string
    }

    class AuthController {
        -PDO $db
        +ALLOWED_ROLES$ array
        +ALLOWED_BLOOD_GROUPS$ array
        +ALLOWED_GOVERNORATES$ array
        +isAuthenticated() bool
        +requireAuth() void
        +hasRole(string $role) bool
        +requireRole(string $role) void
        +getCsrfToken() string
        +verifyCsrfToken(?string $token) bool
        +register(array $post) array
        +login(array $post) array
        +logout() void
        +getAllUsers(string $search, string $roleFilter) UserModel[]
        +createUserByAdmin(array $post) array
        +updateUserByAdmin(array $post) array
        +deleteUserByAdmin(int $targetId, int $adminId) array
        +updatePatientFiche(int $userId, array $post) array
        +getUserHistory(int $userId) array
    }

    class FrontController {
        -PDO $db
        -AuthController $auth
        +getMedSpecialtyCatalog() array
        +getDoctors(string $spec, string $gov, string $search) UserModel[]
        +simulateCnam(float $fee, string $cardType) array
        +bookAppointment(int $patientId, array $post) array
        +cancelAppointment(int $appointmentId, int $userId) array
        +getClinicOffers(string $gov) ClinicOfferModel[]
        +submitCandidature(int $userId, array $post) array
        +getProducts(int $categoryId) ProductModel[]
        +addToCart(int $productId, int $qty) array
        +checkoutOrder(int $userId, array $post) array
        +analyzeSymptomsAndOrient(int $userId, array $post) array
    }

    class AdminController {
        -PDO $db
        -AuthController $auth
        +getDashboardData(string $search, string $roleFilter) array
        +updateAppointmentStatus(int $id, string $status) array
        +createClinicOffer(array $post) array
        +updateCandidatureStatus(int $id, string $status) array
        +createProduct(array $post) array
        +deleteProduct(int $id) array
        +updateOrderStatus(int $id, string $status) array
    }

    class UserModel {
        -int $id
        -string $username
        -string $email
        -string $password
        -string $role
        -string $fullName
        -string $phone
        -string $governorate
        -string $specialty
        -float $consultationFee
        -string $bloodGroup
        -string $allergies
        -string $chronicConditions
        +fromArray(array $row)$ UserModel
    }

    class AppointmentModel {
        -int $id
        -int $patientId
        -int $doctorId
        -string $appointmentDate
        -string $appointmentTime
        -string $visitReason
        -string $cnamCardType
        -float $estimatedReimbursement
        -float $patientPayRest
        -string $status
        +fromArray(array $row)$ AppointmentModel
    }

    class ClinicOfferModel {
        -int $id
        -string $clinicName
        -string $title
        -string $specialty
        -string $governorate
        -string $contractType
        -string $salaryRange
        -string $status
        +fromArray(array $row)$ ClinicOfferModel
    }

    class CandidatureModel {
        -int $id
        -int $offerId
        -int $userId
        -string $applicantName
        -string $applicantEmail
        -string $applicantPhone
        -int $experienceYears
        -string $status
        +fromArray(array $row)$ CandidatureModel
    }

    class ProductModel {
        -int $id
        -int $categoryId
        -string $name
        -string $sku
        -float $priceTnd
        -int $stock
        -bool $cnamReimbursable
        +fromArray(array $row)$ ProductModel
    }

    class OrderModel {
        -int $id
        -int $userId
        -string $customerName
        -string $paymentMethod
        -string $cardLast4
        -float $totalTnd
        -string $status
        +fromArray(array $row)$ OrderModel
    }

    Controller <|-- AuthController
    Controller <|-- FrontController
    Controller <|-- AdminController

    AuthController --> Database : utilise
    FrontController --> Database : utilise
    AdminController --> Database : utilise
    FrontController --> AuthController : vérifie session/RBAC
    AdminController --> AuthController : requireRole('admin')

    UserModel "1" -- "0..*" AppointmentModel : réserve / consulte
    UserModel "1" -- "0..*" CandidatureModel : dépose
    ClinicOfferModel "1" -- "0..*" CandidatureModel : reçoit
    UserModel "1" -- "0..*" OrderModel : passe commande
    OrderModel "1" ..> "1..*" ProductModel : contient
```

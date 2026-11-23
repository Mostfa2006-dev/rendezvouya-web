/**
 * Rendezvouya ESPRIT MVC — Contrôleur Interactif Autonome (preview.html)
 * Reproduit fidèlement les 6 modules Front Office + Back Office CRUD Utilisateurs
 * avec validation temps réel et persistance locale en mémoire de session navigateur.
 */
(() => {
    const GOVERNORATES = ['Tunis', 'Ariana', 'Ben Arous', 'Sousse', 'Monastir', 'Sfax', 'Nabeul', 'Bizerte'];
    const BLOOD_GROUPS = ['', 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

    const MED_CATALOG = {
        Cardiologie: {
            icon: 'fa-heart-pulse',
            simple: 'Pour le cœur, la tension, les palpitations ou l\'essoufflement.',
            steps: ['1. Mesure tension & ECG au cabinet', '2. Échographie cardiaque si besoin', '3. Ordonnance & suivi CNAM APCI'],
            acts: [
                { label: 'Consultation Cardiologie + ECG', price: 90 },
                { label: 'Échocardiographie Doppler', price: 140 },
                { label: 'Contrôle tension artérielle', price: 70 },
            ],
            hours: 'Lun–Ven 08:30–17:30 • Sam 08:30–13:00',
            cnamCode: 'Conventionné CNAM (Code SP-CARD)',
            faq: 'Apportez vos anciennes analyses de sang et la liste de vos médicaments.',
        },
        Dermatologie: {
            icon: 'fa-hand-dots',
            simple: 'Pour la peau, les boutons, l\'eczéma, les démangeaisons ou les allergies cutanées.',
            steps: ['1. Examen à la loupe (dermatoscope)', '2. Diagnostic rapide des taches', '3. Traitement crème ou soin adapté'],
            acts: [
                { label: 'Consultation Dermatologique', price: 70 },
                { label: 'Dermatoscopie grains de beauté', price: 95 },
                { label: 'Cryothérapie verrue', price: 85 },
            ],
            hours: 'Lun–Sam 09:00–17:00',
            cnamCode: 'Tiers Payant CNAM (Code SP-DERM)',
            faq: 'Évitez de mettre du maquillage ou des crèmes teintées avant la visite.',
        },
        Pédiatrie: {
            icon: 'fa-baby',
            simple: 'Pour les bébés et enfants : fièvre, toux, vaccins, croissance et alimentation.',
            steps: ['1. Pesée, taille et courbe de croissance', '2. Examen doux oreilles & gorge', '3. Carnet de vaccination mis à jour'],
            acts: [
                { label: 'Consultation Enfant / Bébé', price: 65 },
                { label: 'Suivi mensuel & Vaccin', price: 65 },
                { label: 'Certificat crèche / école', price: 50 },
            ],
            hours: 'Lun–Sam 08:30–18:00',
            cnamCode: 'Conventionné CNAM (Code SP-PED)',
            faq: 'N\'oubliez pas le carnet de santé bleu/rose de votre enfant.',
        },
        Ophtalmologie: {
            icon: 'fa-eye',
            simple: 'Pour les yeux, la vue floue, le changement de lunettes ou l\'œil rouge.',
            steps: ['1. Test rapide de la vue', '2. Mesure pression oculaire', '3. Ordonnance lunettes ou collyre'],
            acts: [
                { label: 'Bilan Vue + Ordonnance Lunettes', price: 80 },
                { label: 'Fond d\'œil diabétique', price: 110 },
                { label: 'Urgence œil rouge', price: 90 },
            ],
            hours: 'Lun–Ven 08:30–17:00',
            cnamCode: 'Conventionné CNAM (Code SP-OPHT)',
            faq: 'Apportez vos lunettes actuelles.',
        },
        ORL: {
            icon: 'fa-ear-listen',
            simple: 'Pour les oreilles (otite, bouchon), le nez bouché, les angines ou les vertiges.',
            steps: ['1. Examen du tympan et des sinus', '2. Nettoyage ou test auditif rapide', '3. Traitement ciblé dès le 1er jour'],
            acts: [
                { label: 'Consultation ORL complète', price: 75 },
                { label: 'Lavage oreille / bouchon', price: 85 },
                { label: 'Audiogramme tonal', price: 110 },
            ],
            hours: 'Lun–Sam 09:00–17:30',
            cnamCode: 'Conventionné CNAM (Code SP-ORL)',
            faq: 'Signalez si vous avez déjà pris des antibiotiques.',
        },
        'Médecine Générale': {
            icon: 'fa-stethoscope',
            simple: 'Votre médecin de famille pour fièvre, fatigue, bilan complet, certificat ou orientation.',
            steps: ['1. Bilan complet en 15 minutes', '2. Ordonnance simple & lisible', '3. Orientation vers spécialiste si besoin'],
            acts: [
                { label: 'Consultation Médecin de Famille', price: 50 },
                { label: 'Renouvellement ordonnance CNAM', price: 45 },
                { label: 'Certificat d\'aptitude médicale', price: 40 },
            ],
            hours: 'Lun–Sam 08:00–19:00',
            cnamCode: 'Médecin de Famille CNAM',
            faq: 'Idéal comme premier point de contact.',
        },
    };

    const state = {
        currentUser: null,
        route: 'login',
        adminTab: 'users',
        editingUserId: null,
        flash: null,
        dirFilter: { spec: '', gov: '', q: '' },
        storeCat: 0,
        offerGov: '',
        aiResult: null,
        users: [
            { id: 1, username: 'admin_esprit', email: 'admin@rendezvouya.tn', pw: 'password', role: 'admin', fullName: 'Administrateur Rendezvouya', phone: '71000100', governorate: 'Tunis', specialty: '', fee: 0, bloodGroup: 'O+', allergies: 'Aucune', chronic: 'Aucune' },
            { id: 2, username: 'patient_youssef', email: 'patient@rendezvouya.tn', pw: 'password', role: 'user', fullName: 'Youssef Ben Ali', phone: '22345678', governorate: 'Tunis', specialty: '', fee: 0, bloodGroup: 'A+', allergies: 'Pénicilline', chronic: 'Asthme léger' },
            { id: 3, username: 'clinique_carthage', email: 'clinique@rendezvouya.tn', pw: 'password', role: 'clinic', fullName: 'Clinique Internationale Carthage', phone: '71888999', governorate: 'Tunis', specialty: 'Clinique Pluridisciplinaire', fee: 0, bloodGroup: '', allergies: '', chronic: '' },
            { id: 4, username: 'dr_amira_khelifi', email: 'amira.khelifi@rendezvouya.tn', pw: 'password', role: 'doctor', fullName: 'Dr. Amira Khelifi', phone: '71234567', governorate: 'Tunis', specialty: 'Cardiologie', fee: 90, bloodGroup: 'O+', allergies: '', chronic: '' },
            { id: 5, username: 'dr_karim_trabelsi', email: 'karim.trabelsi@rendezvouya.tn', pw: 'password', role: 'doctor', fullName: 'Dr. Karim Trabelsi', phone: '74567890', governorate: 'Sfax', specialty: 'Dermatologie', fee: 70, bloodGroup: 'B+', allergies: '', chronic: '' },
            { id: 6, username: 'dr_salma_gharbi', email: 'salma.gharbi@rendezvouya.tn', pw: 'password', role: 'doctor', fullName: 'Dr. Salma Gharbi', phone: '73445566', governorate: 'Sousse', specialty: 'Pédiatrie', fee: 65, bloodGroup: 'A-', allergies: '', chronic: '' },
            { id: 7, username: 'dr_mehdi_bouazizi', email: 'mehdi.bouazizi@rendezvouya.tn', pw: 'password', role: 'doctor', fullName: 'Dr. Mehdi Bouazizi', phone: '71654321', governorate: 'Ariana', specialty: 'Ophtalmologie', fee: 80, bloodGroup: 'O+', allergies: '', chronic: '' },
            { id: 8, username: 'dr_ines_mansouri', email: 'ines.mansouri@rendezvouya.tn', pw: 'password', role: 'doctor', fullName: 'Dr. Ines Mansouri', phone: '73901234', governorate: 'Monastir', specialty: 'ORL', fee: 75, bloodGroup: 'AB+', allergies: '', chronic: '' },
            { id: 9, username: 'dr_houssem_jaziri', email: 'houssem.jaziri@rendezvouya.tn', pw: 'password', role: 'doctor', fullName: 'Dr. Houssem Jaziri', phone: '71987654', governorate: 'Tunis', specialty: 'Médecine Générale', fee: 50, bloodGroup: 'A+', allergies: '', chronic: '' },
        ],
        history: [
            { userId: 2, type: 'AUTH_REGISTER', desc: 'Création du dossier patient Rendezvouya', date: '2026-11-18 10:00' },
            { userId: 2, type: 'FICHE_UPDATE', desc: 'Mise à jour groupe sanguin (A+) & allergie Pénicilline', date: '2026-11-18 10:15' },
            { userId: 2, type: 'RDV_BOOKED', desc: 'Rendez-vous confirmé avec Dr. Amira Khelifi (Cardiologie)', date: '2026-11-18 11:05' },
        ],
        appointments: [
            { id: 1, patientId: 2, doctorId: 4, date: '2026-11-21', time: '10:00', reason: 'Bilan tension & ECG', cnam: 'jaune', payRest: 27, status: 'confirmed' },
            { id: 2, patientId: 2, doctorId: 5, date: '2026-11-24', time: '14:30', reason: 'Contrôle grain de beauté', cnam: 'jaune', payRest: 21, status: 'pending' },
        ],
        offers: [
            { id: 1, clinic: 'Clinique Internationale Carthage', title: 'Médecin Urgentiste Senior', specialty: 'Médecine Générale', gov: 'Tunis', contract: 'CDI Temps Plein', salary: '4 500 - 6 000 TND', desc: 'Garde aux urgences médico-chirurgicales avec plateau technique complet.' },
            { id: 2, clinic: 'Polyclinique El Amen Sfax', title: 'Cardiologue Interventionnel', specialty: 'Cardiologie', gov: 'Sfax', contract: 'Contrat Libéral', salary: '6 500 - 9 000 TND', desc: 'Cathétérisme, échocardiographie et consultations externes CNAM.' },
            { id: 3, clinic: 'Clinique Les Oliviers Sousse', title: 'Infirmier(ère) Bloc Opératoire', specialty: 'Soins Infirmiers', gov: 'Sousse', contract: 'CDI', salary: '1 800 - 2 400 TND', desc: 'Assistance au bloc opératoire pluridisciplinaire et stérilisation.' },
        ],
        candidatures: [
            { id: 1, offerId: 1, userId: 9, name: 'Dr. Houssem Jaziri', email: 'houssem.jaziri@rendezvouya.tn', phone: '71987654', specialty: 'Médecine Générale', exp: 6, status: 'pending' },
        ],
        categories: [
            { id: 1, name: 'Auto-Mesure & Diagnostic' },
            { id: 2, name: 'Soins Respiratoires' },
            { id: 3, name: 'Premiers Secours & Orthopédie' },
        ],
        products: [
            { id: 1, catId: 1, name: 'Tensiomètre Électronique Omron M2', sku: 'RDV-TEN-01', price: 165, stock: 18, cnam: true, desc: 'Mesure automatique précise avec détection des battements irréguliers.' },
            { id: 2, catId: 1, name: 'Oxymètre de Pouls Digital SpO2', sku: 'RDV-OXY-02', price: 68, stock: 35, cnam: false, desc: 'Mesure rapide SpO2 et fréquence cardiaque.' },
            { id: 3, catId: 2, name: 'Nébuliseur Aérosol Familial Silencieux', sku: 'RDV-NEB-03', price: 142, stock: 12, cnam: true, desc: 'Livré avec masque adulte, masque enfant et embout buccal.' },
            { id: 4, catId: 3, name: 'Trousse Premiers Secours 45 Pièces', sku: 'RDV-SEC-04', price: 49.5, stock: 40, cnam: false, desc: 'Bandages stériles, antiseptique, ciseaux et couverture de survie.' },
        ],
        cart: {},
        orders: [
            { id: 1, userId: 2, customer: 'Youssef Ben Ali', gov: 'Tunis', addr: '14 Av. Habib Bourguiba', pm: 'card', last4: '4242', total: 165, status: 'paid', items: '1x Tensiomètre Électronique Omron M2' },
        ],
        aiHistory: [],
    };

    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (m) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
    const cartCount = () => Object.values(state.cart).reduce((a, b) => a + b, 0);
    const setFlash = (type, msg) => { state.flash = { type, msg }; };

    const loginByEmail = (email, password = null) => {
        const found = state.users.find((u) => u.email.toLowerCase() === email.trim().toLowerCase());
        if (!found || (password !== null && found.pw !== password)) {
            setFlash('danger', 'Email ou mot de passe incorrect.');
            render();
            return;
        }
        state.currentUser = found;
        state.history.unshift({ userId: found.id, type: 'AUTH_LOGIN', desc: `Connexion sécurisée (${found.role})`, date: new Date().toISOString().slice(0, 16).replace('T', ' ') });
        state.route = found.role === 'admin' ? 'admin_space' : 'directory';
        setFlash('success', `Connecté(e) en tant que ${found.fullName} (${found.role.toUpperCase()}).`);
        render();
    };

    const renderFlash = () => {
        if (!state.flash) return '';
        const { type, msg } = state.flash;
        state.flash = null;
        return `<div class="alert alert-${type}">${esc(msg)}</div>`;
    };

    const renderNavbar = () => {
        const navEl = document.getElementById('fo-nav-links');
        const userEl = document.getElementById('fo-user-actions');
        const active = (r) => (state.route === r ? 'active' : '');
        if (!state.currentUser) {
            navEl.innerHTML = `
                <a href="#login" class="nav-link ${active('login')}" data-nav="login"><i class="fa-solid fa-right-to-bracket"></i> Connexion</a>
                <a href="#register" class="nav-link ${active('register')}" data-nav="register"><i class="fa-solid fa-user-plus"></i> Inscription</a>
                <a href="#uml" class="nav-link ${active('uml')}" data-nav="uml"><i class="fa-solid fa-diagram-project"></i> UML &amp; Doc</a>
            `;
            userEl.innerHTML = '';
            return;
        }

        const c = cartCount();
        navEl.innerHTML = `
            <a href="#directory" class="nav-link ${active('directory')}" data-nav="directory"><i class="fa-solid fa-user-doctor"></i> Médecins &amp; RDV</a>
            <a href="#assistant" class="nav-link ${active('assistant')}" data-nav="assistant"><i class="fa-solid fa-robot"></i> Assistant IA</a>
            <a href="#user_space" class="nav-link ${active('user_space')}" data-nav="user_space"><i class="fa-solid fa-file-medical"></i> Ma Fiche</a>
            <a href="#offers" class="nav-link ${active('offers')}" data-nav="offers"><i class="fa-solid fa-hospital"></i> Cliniques &amp; Offres</a>
            <a href="#store" class="nav-link ${active('store')}" data-nav="store"><i class="fa-solid fa-cart-shopping"></i> Parapharmacie ${c > 0 ? `<span class="cart-badge">${c}</span>` : ''}</a>
            ${state.currentUser.role === 'admin' ? `<a href="#admin" class="nav-link nav-admin-btn" data-nav="admin_space"><i class="fa-solid fa-shield-halved"></i> Back Office</a>` : ''}
        `;

        userEl.innerHTML = `
            <div class="user-badge">
                <span class="user-name">${esc(state.currentUser.fullName)}</span>
                <span class="role-badge role-${esc(state.currentUser.role)}">${esc(state.currentUser.role.toUpperCase())}</span>
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm" id="btn-fo-logout"><i class="fa-solid fa-power-off"></i> Déconnexion</button>
        `;
    };

    const renderFrontView = () => {
        const root = document.getElementById('fo-app-root');
        const flashHtml = renderFlash();

        if (state.route === 'uml') {
            root.innerHTML = `
                <div class="page-banner">
                    <div>
                        <span class="module-pill">Conformité ESPRIT 2A &bull; Workshop 1 &amp; 2</span>
                        <h1>Architecture MVC, Sécurité &amp; Livrables ESPRIT</h1>
                        <p>Tous les fichiers sources PHP, SQL et UML prêts pour XAMPP/phpMyAdmin et GitHub.</p>
                    </div>
                    <button type="button" class="btn btn-secondary" data-nav="${state.currentUser ? 'directory' : 'login'}">Retour à l'application</button>
                </div>
                <div class="grid-2-uneven">
                    <div class="card">
                        <h2><i class="fa-solid fa-folder-tree"></i> Structure MVC 3 Couches Strictes</h2>
                        <ul class="timeline-list">
                            <li><span class="timeline-tag">config/database.php</span><div class="timeline-desc">Singleton PDO MySQL (<code>Database::getConnexion()</code>)</div></li>
                            <li><span class="timeline-tag">models/*.php</span><div class="timeline-desc">6 Entités pures (attributs privés + getters/setters + <code>fromArray()</code> uniquement)</div></li>
                            <li><span class="timeline-tag">controllers/*.php</span><div class="timeline-desc">AuthController (RBAC, CSRF, CRUD Utilisateurs), FrontController (6 modules), AdminController</div></li>
                            <li><span class="timeline-tag">views/includes &amp; views/partials</span><div class="timeline-desc">Layouts séparés Front Office (<code>layout.php</code>) et Back Office (<code>layout_admin.php</code>)</div></li>
                            <li><span class="timeline-tag">database.sql &amp; UML_DIAGRAMS.md</span><div class="timeline-desc">Script phpMyAdmin + Use Case corrigé + Class Diagram Mermaid + README.md</div></li>
                        </ul>
                    </div>
                    <div class="card">
                        <h2><i class="fa-solid fa-shield-halved"></i> Sécurité &amp; Validation (10 couches)</h2>
                        <ul class="timeline-list">
                            <li><div class="timeline-desc">Cookies durcis (<code>use_strict_mode</code>, <code>httponly</code>, <code>samesite=Lax</code>)</div></li>
                            <li><div class="timeline-desc">Timeout inactivité 30 min + <code>session_regenerate_id(true)</code></div></li>
                            <li><div class="timeline-desc">Jetons CSRF <code>hash_equals()</code> sur tous les formulaires POST</div></li>
                            <li><div class="timeline-desc">Requêtes PDO préparées + <code>htmlspecialchars(..., ENT_QUOTES, 'UTF-8')</code></div></li>
                            <li><div class="timeline-desc">Contrôles de saisie PHP + JS sur tous les formulaires Front &amp; Back Office</div></li>
                        </ul>
                    </div>
                </div>
            `;
            return;
        }

        if (state.route === 'login' || !state.currentUser) {
            if (state.route !== 'register' && state.route !== 'uml') {
                root.innerHTML = `
                    <section class="auth-section">
                        <div class="auth-split">
                            <div class="auth-hero-panel">
                                <div>
                                    <img src="assets/img/brand-icon.png" alt="Rendezvouya" class="auth-hero-logo">
                                    <h1>Votre santé, en toute simplicité.</h1>
                                    <p>Prenez rendez-vous avec vos médecins en Tunisie, simulez votre remboursement CNAM en 1 clic, consultez notre Assistant Symptômes IA et gérez votre fiche médicale sécurisée.</p>
                                </div>
                                <div class="auth-hero-pills">
                                    <span>🩺 Profils Med.tn 1-2-3</span>
                                    <span>🟨 Simulateur CNAM</span>
                                    <span>🤖 Triage Symptômes IA</span>
                                    <span>🏥 Offres Cliniques</span>
                                    <span>🛒 Parapharmacie</span>
                                </div>
                            </div>
                            <div class="auth-card">
                                ${flashHtml}
                                <div class="auth-header">
                                    <span class="auth-badge"><i class="fa-solid fa-lock"></i> Rendezvouya &bull; Connexion Sécurisée</span>
                                    <h2>Se connecter</h2>
                                    <p>Accédez à votre espace santé ou choisissez un compte démo en 1 clic.</p>
                                </div>
                                <form id="form-login" class="form-stack" novalidate>
                                    <div class="form-group">
                                        <label for="login_email">Adresse Email *</label>
                                        <input type="email" id="login_email" name="email" value="patient@rendezvouya.tn" required>
                                        <small class="field-error"></small>
                                    </div>
                                    <div class="form-group">
                                        <label for="login_password">Mot de passe *</label>
                                        <input type="password" id="login_password" name="password" value="password" required>
                                        <small class="field-error"></small>
                                    </div>
                                    <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-right-to-bracket"></i> Accéder à mon espace</button>
                                </form>
                                <div class="auth-footer">
                                    Pas encore inscrit ? <a href="#register" data-nav="register">Créer un compte</a>
                                </div>
                                <div class="demo-box">
                                    <strong><i class="fa-solid fa-key"></i> Accès rapide démo (mot de passe : <code>password</code>)</strong>
                                    <div class="acts-list mt-16">
                                        <button type="button" class="act-chip" data-quick-login="admin@rendezvouya.tn">🛡️ Admin Back Office</button>
                                        <button type="button" class="act-chip" data-quick-login="patient@rendezvouya.tn">🧑‍⚕️ Patient Front Office</button>
                                        <button type="button" class="act-chip" data-quick-login="amira.khelifi@rendezvouya.tn">🩺 Médecin Cardio</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                `;
                return;
            }
        }

        if (state.route === 'register') {
            root.innerHTML = `
                <section class="auth-section">
                    <div class="auth-card auth-card-wide">
                        ${flashHtml}
                        <div class="auth-header">
                            <span class="auth-badge"><i class="fa-solid fa-user-shield"></i> Inscription Sécurisée (Rôle user forcé)</span>
                            <h2>Créer un compte Rendezvouya</h2>
                        </div>
                        <form id="form-register" class="form-grid-2" novalidate>
                            <div class="form-group"><label>Nom d'utilisateur *</label><input type="text" name="username" required placeholder="ex: sarra_ben_amor"><small class="field-error"></small></div>
                            <div class="form-group"><label>Nom et Prénom *</label><input type="text" name="full_name" required placeholder="Sarra Ben Amor"><small class="field-error"></small></div>
                            <div class="form-group"><label>Adresse Email *</label><input type="email" name="email" required placeholder="sarra@exemple.tn"><small class="field-error"></small></div>
                            <div class="form-group"><label>Téléphone (8 chiffres)</label><input type="text" name="phone" placeholder="22123456"><small class="field-error"></small></div>
                            <div class="form-group"><label>Gouvernorat</label><select name="governorate">${GOVERNORATES.map((g) => `<option>${g}</option>`).join('')}</select></div>
                            <div class="form-group"><label>Rôle attribué</label><input type="text" value="user (Patient)" disabled></div>
                            <div class="form-group"><label>Mot de passe (min 8 car.) *</label><input type="password" name="password" required><small class="field-error"></small></div>
                            <div class="form-group"><label>Confirmation *</label><input type="password" name="password_confirm" required><small class="field-error"></small></div>
                            <div class="form-full"><button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-user-plus"></i> Créer mon compte</button></div>
                        </form>
                        <div class="auth-footer">Déjà inscrit ? <a href="#login" data-nav="login">Se connecter</a></div>
                    </div>
                </section>
            `;
            return;
        }

        const u = state.currentUser;
        if (state.route === 'user_space') {
            const myHist = state.history.filter((h) => h.userId === u.id);
            const myRdv = state.appointments.filter((a) => a.patientId === u.id || a.doctorId === u.id);
            root.innerHTML = `
                ${flashHtml}
                <div class="page-banner">
                    <div>
                        <span class="module-pill">Module 1 &bull; Gestion User &mdash; Fiche &amp; Historique</span>
                        <h1>Espace Santé de ${esc(u.fullName)}</h1>
                        <p>Mettez à jour votre fiche médicale personnelle et consultez vos rendez-vous.</p>
                    </div>
                    <button type="button" class="btn btn-secondary" data-nav="directory"><i class="fa-solid fa-calendar-plus"></i> Prendre RDV</button>
                </div>
                <div class="grid-2-uneven">
                    <div class="card">
                        <div class="card-header"><h2><i class="fa-solid fa-id-card-clip"></i> Ma Fiche Médicale</h2><span class="role-badge role-${esc(u.role)}">${esc(u.role.toUpperCase())}</span></div>
                        <form id="form-fiche" class="form-grid-2">
                            <div class="form-group"><label>Nom complet *</label><input type="text" name="full_name" value="${esc(u.fullName)}" required></div>
                            <div class="form-group"><label>Email</label><input type="text" value="${esc(u.email)}" disabled></div>
                            <div class="form-group"><label>Téléphone (8 chiffres)</label><input type="text" name="phone" value="${esc(u.phone)}"></div>
                            <div class="form-group"><label>Gouvernorat</label><select name="governorate">${GOVERNORATES.map((g) => `<option ${u.governorate === g ? 'selected' : ''}>${g}</option>`).join('')}</select></div>
                            <div class="form-group"><label>Groupe sanguin</label><select name="blood_group">${BLOOD_GROUPS.map((b) => `<option value="${b}" ${u.bloodGroup === b ? 'selected' : ''}>${b || 'Non renseigné'}</option>`).join('')}</select></div>
                            <div class="form-group"><label>Allergies</label><input type="text" name="allergies" value="${esc(u.allergies)}"></div>
                            <div class="form-group form-full"><label>Maladies chroniques (APCI)</label><textarea name="chronic" rows="2">${esc(u.chronic)}</textarea></div>
                            <div class="form-full"><button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk"></i> Enregistrer ma Fiche Santé</button></div>
                        </form>
                    </div>
                    <div class="card">
                        <div class="card-header"><h2><i class="fa-solid fa-clock-rotate-left"></i> Historique d'Activité</h2></div>
                        <ul class="timeline-list">
                            ${myHist.map((h) => `<li><span class="timeline-tag">${esc(h.type)}</span><div class="timeline-desc">${esc(h.desc)}</div><small class="timeline-date">${esc(h.date)}</small></li>`).join('') || '<li class="muted">Aucune activité.</li>'}
                        </ul>
                    </div>
                </div>
                <div class="card mt-24">
                    <div class="card-header"><h2><i class="fa-solid fa-calendar-check"></i> Mes Rendez-vous (${myRdv.length})</h2></div>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead><tr><th>Date &amp; Heure</th><th>Praticien</th><th>Motif</th><th>CNAM &amp; Reste</th><th>Statut</th><th>Action</th></tr></thead>
                            <tbody>
                                ${myRdv.map((r) => {
                                    const doc = state.users.find((d) => d.id === r.doctorId);
                                    return `<tr>
                                        <td><strong>${esc(r.date)}</strong> à ${esc(r.time)}</td>
                                        <td>${esc(doc?.fullName || 'Médecin')} <br><small class="muted">${esc(doc?.specialty || '')}</small></td>
                                        <td>${esc(r.reason)}</td>
                                        <td><span class="badge-cnam">${esc(r.cnam.toUpperCase())}</span> <strong>${Number(r.payRest).toFixed(2)} TND</strong></td>
                                        <td><span class="status-pill status-${esc(r.status)}">${esc(r.status)}</span></td>
                                        <td>${r.status !== 'cancelled' ? `<button type="button" class="btn btn-sm btn-outline-danger" data-cancel-rdv="${r.id}">Annuler</button>` : '—'}</td>
                                    </tr>`;
                                }).join('') || '<tr><td colspan="6" class="muted">Aucun rendez-vous.</td></tr>'}
                            </tbody>
                        </table>
                    </div>
                </div>
            `;
            return;
        }

        if (state.route === 'directory') {
            const docs = state.users.filter((x) => {
                if (x.role !== 'doctor') return false;
                if (state.dirFilter.spec && x.specialty !== state.dirFilter.spec) return false;
                if (state.dirFilter.gov && x.governorate !== state.dirFilter.gov) return false;
                if (state.dirFilter.q) {
                    const q = state.dirFilter.q.toLowerCase();
                    if (!`${x.fullName} ${x.specialty} ${x.governorate}`.toLowerCase().includes(q)) return false;
                }
                return true;
            });

            root.innerHTML = `
                ${flashHtml}
                <div class="page-banner">
                    <div>
                        <span class="module-pill">Module 2 &bull; Profils Med.tn « 1-2-3 Ultra-Simple » &amp; Calendrier RDV</span>
                        <h1>Trouver un Médecin en 3 Étapes Simples</h1>
                        <p><strong>1.</strong> Choisissez avec des mots simples &bull; <strong>2.</strong> Simulez votre carte CNAM &bull; <strong>3.</strong> Confirmez votre rendez-vous.</p>
                    </div>
                    <button type="button" class="btn btn-secondary" data-nav="assistant"><i class="fa-solid fa-robot"></i> Demander à l'IA</button>
                </div>
                <div class="card mb-24">
                    <h2 class="step-heading"><span class="step-num">1</span> Choisissez ce qui vous dérange ou filtrez</h2>
                    <div class="quick-filter-pills">
                        <button type="button" class="quick-pill ${state.dirFilter.spec === '' ? 'active' : ''}" data-spec-filter="">Tous les médecins</button>
                        ${Object.entries(MED_CATALOG).map(([name, m]) => `
                            <button type="button" class="quick-pill ${state.dirFilter.spec === name ? 'active' : ''}" data-spec-filter="${esc(name)}">
                                <i class="fa-solid ${m.icon}"></i> ${esc(name)}
                            </button>
                        `).join('')}
                    </div>
                    <div class="search-bar-grid">
                        <input type="text" id="dir-q" value="${esc(state.dirFilter.q)}" placeholder="Rechercher nom, spécialité, ville...">
                        <select id="dir-gov">
                            <option value="">Tous gouvernorats</option>
                            ${GOVERNORATES.map((g) => `<option ${state.dirFilter.gov === g ? 'selected' : ''}>${g}</option>`).join('')}
                        </select>
                        <button type="button" id="btn-dir-filter" class="btn btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Filtrer</button>
                    </div>
                </div>

                <div class="doctors-grid">
                    ${docs.map((doc) => {
                        const meta = MED_CATALOG[doc.specialty] || MED_CATALOG['Médecine Générale'];
                        return `
                        <article class="doctor-profile-card">
                            <div class="doc-top">
                                <div class="doc-avatar"><i class="fa-solid ${meta.icon}"></i></div>
                                <div class="doc-identity">
                                    <h3>${esc(doc.fullName)}</h3>
                                    <div class="doc-spec-row">
                                        <span class="spec-badge">${esc(doc.specialty)}</span>
                                        <span class="gov-badge"><i class="fa-solid fa-location-dot"></i> ${esc(doc.governorate)}</span>
                                    </div>
                                    <small class="muted">${esc(meta.cnamCode)} &bull; Tél : ${esc(doc.phone)}</small>
                                </div>
                                <div class="doc-fee-box"><small>Tarif de base</small><strong>${doc.fee} TND</strong></div>
                            </div>
                            <div class="simple-explain-box">
                                <strong><i class="fa-solid fa-lightbulb"></i> En mots simples :</strong>
                                <p>${esc(meta.simple)}</p>
                                <div class="easy-steps-row">${meta.steps.map((s) => `<span>${esc(s)}</span>`).join('')}</div>
                            </div>
                            <div class="acts-block">
                                <div class="acts-title">Actes fréquents (cliquez pour choisir le motif) :</div>
                                <div class="acts-list">
                                    ${meta.acts.map((a) => `<button type="button" class="act-chip" data-pick-act="${esc(a.label)}" data-pick-doc="${doc.id}">${esc(a.label)} &mdash; <strong>${a.price} TND</strong></button>`).join('')}
                                </div>
                            </div>
                            <div class="cnam-sim-box" data-base-fee="${doc.fee}">
                                <div class="acts-title">Combien je paie avec ma carte CNAM ?</div>
                                <div class="cnam-buttons">
                                    <button type="button" class="cnam-btn active" data-cnam-btn="jaune" data-rate="0.7">🟨 Carnet Jaune (70%)</button>
                                    <button type="button" class="cnam-btn" data-cnam-btn="rouge" data-rate="0.9">🟥 Carnet Rouge (90%)</button>
                                    <button type="button" class="cnam-btn" data-cnam-btn="apci" data-rate="1.0">🟩 APCI 100%</button>
                                    <button type="button" class="cnam-btn" data-cnam-btn="none" data-rate="0">⬜ Sans CNAM</button>
                                </div>
                                <div class="cnam-result-line">
                                    <span>Remboursé : <strong class="js-reimb">${(doc.fee * 0.7).toFixed(2)}</strong> TND</span>
                                    <span>Vous payez : <strong class="pay-highlight js-pay">${(doc.fee * 0.3).toFixed(2)} TND</strong></span>
                                </div>
                            </div>
                            <button type="button" class="btn btn-primary btn-block" data-book-doc="${doc.id}">
                                <i class="fa-solid fa-calendar-check"></i> Étape 3 : Choisir date &amp; heure avec ${esc(doc.fullName)}
                            </button>
                        </article>`;
                    }).join('') || '<div class="card"><p class="muted">Aucun médecin trouvé.</p></div>'}
                </div>

                <section id="booking-panel" class="card mt-24">
                    <div class="card-header"><h2><span class="step-num">3</span> Confirmer votre Rendez-vous Médical</h2></div>
                    <form id="form-book-rdv" class="form-grid-2">
                        <div class="form-group">
                            <label>Médecin choisi *</label>
                            <select id="rdv_doctor_id" name="doctor_id" required>
                                ${state.users.filter((x) => x.role === 'doctor').map((d) => `<option value="${d.id}">${esc(d.fullName)} — ${esc(d.specialty)} (${d.fee} TND)</option>`).join('')}
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Ma carte CNAM</label>
                            <select id="rdv_cnam" name="cnam">
                                <option value="jaune">🟨 Carnet Jaune (70%)</option>
                                <option value="rouge">🟥 Carnet Rouge (90%)</option>
                                <option value="apci">🟩 Carte APCI (100%)</option>
                                <option value="none">⬜ Sans CNAM (0%)</option>
                            </select>
                        </div>
                        <div class="form-group"><label>Date souhaitée *</label><input type="date" name="date" value="2026-11-22" min="2026-11-19" required></div>
                        <div class="form-group"><label>Créneau *</label><select name="time"><option>09:00</option><option>10:30</option><option>14:30</option><option>16:00</option></select></div>
                        <div class="form-group form-full"><label>Motif de consultation *</label><input type="text" id="rdv_reason" name="reason" placeholder="Ex : Consultation Cardiologie + ECG" required></div>
                        <div class="form-full"><button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-calendar-check"></i> Confirmer mon Rendez-vous</button></div>
                    </form>
                </section>
            `;
            return;
        }

        if (state.route === 'offers') {
            const visibleOffers = state.offers.filter((o) => !state.offerGov || o.gov === state.offerGov);
            const myCands = state.candidatures.filter((c) => c.userId === u.id || u.role === 'admin');
            root.innerHTML = `
                ${flashHtml}
                <div class="page-banner">
                    <div>
                        <span class="module-pill">Module 3 &bull; Gestion Clinique / Offre / Candidature</span>
                        <h1>Offres de Cliniques &amp; Candidatures Médicales</h1>
                    </div>
                </div>
                <div class="grid-2-uneven">
                    <div>
                        ${visibleOffers.map((o) => `
                            <article class="card mb-16">
                                <div class="card-header">
                                    <div><span class="spec-badge">${esc(o.specialty)}</span> <span class="gov-badge">${esc(o.gov)}</span><h3>${esc(o.title)}</h3><small class="muted">${esc(o.clinic)} &bull; ${esc(o.contract)}</small></div>
                                    <span class="salary-tag">${esc(o.salary)}</span>
                                </div>
                                <p>${esc(o.desc)}</p>
                                <button type="button" class="btn btn-primary btn-sm" data-pick-offer="${o.id}"><i class="fa-solid fa-paper-plane"></i> Postuler</button>
                            </article>
                        `).join('')}
                    </div>
                    <div class="card">
                        <div class="card-header"><h2>Déposer ma Candidature</h2></div>
                        <form id="form-apply-offer" class="form-stack">
                            <div class="form-group"><label>Offre *</label><select id="cand_offer_id" name="offer_id">${state.offers.map((o) => `<option value="${o.id}">${esc(o.title)} (${esc(o.clinic)})</option>`).join('')}</select></div>
                            <div class="form-group"><label>Nom &amp; Prénom *</label><input type="text" name="name" value="${esc(u.fullName)}" required></div>
                            <div class="form-group"><label>Téléphone (8 chiffres) *</label><input type="text" name="phone" value="${esc(u.phone)}" required></div>
                            <div class="form-group"><label>Spécialité *</label><input type="text" name="specialty" placeholder="Cardiologie, Soins..." required></div>
                            <div class="form-group"><label>Années d'expérience</label><input type="number" name="exp" value="3" min="0" max="50"></div>
                            <div class="form-group"><label>Motivation (min 15 car.) *</label><textarea name="motivation" rows="3" required placeholder="Votre expérience clinique..."></textarea></div>
                            <button type="submit" class="btn btn-primary btn-block">Envoyer ma candidature</button>
                        </form>
                    </div>
                </div>
                <div class="card mt-24">
                    <div class="card-header"><h2>Candidatures Envoyées (${myCands.length})</h2></div>
                    <table class="data-table"><thead><tr><th>Candidat</th><th>Offre</th><th>Spécialité</th><th>Expérience</th><th>Statut</th></tr></thead>
                    <tbody>${myCands.map((c) => {
                        const off = state.offers.find((o) => o.id === c.offerId);
                        return `<tr><td>${esc(c.name)}</td><td>${esc(off?.title || '')}</td><td>${esc(c.specialty)}</td><td>${c.exp} ans</td><td><span class="status-pill status-${esc(c.status)}">${esc(c.status)}</span></td></tr>`;
                    }).join('') || '<tr><td colspan="5" class="muted">Aucune candidature.</td></tr>'}</tbody></table>
                </div>
            `;
            return;
        }

        if (state.route === 'store') {
            const prods = state.products.filter((p) => state.storeCat === 0 || p.catId === state.storeCat);
            let total = 0;
            const cartItems = Object.entries(state.cart).map(([pid, qty]) => {
                const p = state.products.find((x) => x.id === Number(pid));
                if (!p || qty <= 0) return null;
                total += p.price * qty;
                return { p, qty };
            }).filter(Boolean);

            root.innerHTML = `
                ${flashHtml}
                <div class="page-banner">
                    <div>
                        <span class="module-pill">Modules 4 &amp; 5 &bull; Produits / Catégories // Panier / Carte / Paiement</span>
                        <h1>Parapharmacie &amp; Équipements Médicaux</h1>
                    </div>
                </div>
                <div class="quick-filter-pills mb-24">
                    <button type="button" class="quick-pill ${state.storeCat === 0 ? 'active' : ''}" data-cat-filter="0">Toutes les catégories</button>
                    ${state.categories.map((c) => `<button type="button" class="quick-pill ${state.storeCat === c.id ? 'active' : ''}" data-cat-filter="${c.id}">${esc(c.name)}</button>`).join('')}
                </div>
                <div class="grid-2-uneven">
                    <div class="products-grid">
                        ${prods.map((p) => `
                            <article class="card">
                                <div class="card-header"><span class="spec-badge">${esc(state.categories.find((c) => c.id === p.catId)?.name || '')}</span>${p.cnam ? '<span class="badge-cnam">Éligible CNAM</span>' : ''}</div>
                                <h3>${esc(p.name)}</h3>
                                <small class="muted">Réf : ${esc(p.sku)} &bull; Stock : <strong>${p.stock}</strong></small>
                                <p>${esc(p.desc)}</p>
                                <div class="product-buy-row">
                                    <strong class="price-tnd">${p.price.toFixed(2)} TND</strong>
                                    <button type="button" class="btn btn-primary btn-sm" data-add-cart="${p.id}" ${p.stock < 1 ? 'disabled' : ''}><i class="fa-solid fa-cart-plus"></i> Ajouter</button>
                                </div>
                            </article>
                        `).join('')}
                    </div>
                    <div class="card">
                        <div class="card-header"><h2><i class="fa-solid fa-basket-shopping"></i> Mon Panier (${cartCount()})</h2><strong class="price-tnd">${total.toFixed(2)} TND</strong></div>
                        ${cartItems.length === 0 ? '<p class="muted">Votre panier est vide. Ajoutez un appareil médical.</p>' : `
                            <ul class="cart-list">
                                ${cartItems.map(({ p, qty }) => `<li><div><strong>${esc(p.name)}</strong><br><small class="muted">${qty} &times; ${p.price.toFixed(2)} TND</small></div><div class="cart-line-right"><strong>${(qty * p.price).toFixed(2)} TND</strong><button type="button" class="btn-icon-del" data-rem-cart="${p.id}">&times;</button></div></li>`).join('')}
                            </ul>
                            <hr class="divider">
                            <form id="form-checkout" class="form-stack">
                                <div class="form-group"><label>Destinataire *</label><input type="text" name="customer" value="${esc(u.fullName)}" required></div>
                                <div class="form-group"><label>Téléphone (8 chiffres) *</label><input type="text" name="phone" value="${esc(u.phone)}" required></div>
                                <div class="form-group"><label>Adresse complète *</label><input type="text" name="addr" placeholder="Rue, Ville..." required></div>
                                <div class="form-group"><label>Paiement</label><select name="pm"><option value="card">Carte Bancaire (CIB / Visa)</option><option value="edinar">e-Dinar Poste</option><option value="cash_on_delivery">À la livraison</option></select></div>
                                <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-lock"></i> Payer ${total.toFixed(2)} TND</button>
                            </form>
                        `}
                    </div>
                </div>
            `;
            return;
        }

        if (state.route === 'assistant') {
            root.innerHTML = `
                ${flashHtml}
                <div class="page-banner">
                    <div>
                        <span class="module-pill">Module 6 &bull; Chat IA Orientation Symptômes &amp; Secrétaire IA</span>
                        <h1>Quel Médecin Dois-Je Consulter ?</h1>
                        <p>Décrivez vos symptômes en français ou en darija pour être orienté vers le bon spécialiste.</p>
                    </div>
                </div>
                <div class="grid-2-uneven">
                    <div class="card">
                        <div class="card-header"><h2><i class="fa-solid fa-stethoscope"></i> Décrire mes Symptômes à l'IA</h2></div>
                        <div class="quick-symptom-chips">
                            <button type="button" class="act-chip" data-sym-chip="J'ai des palpitations cardiaques et une tension élevée">💓 Cœur / Tension</button>
                            <button type="button" class="act-chip" data-sym-chip="Mon bébé a de la fièvre et tousse depuis hier">👶 Fièvre enfant</button>
                            <button type="button" class="act-chip" data-sym-chip="J'ai des boutons et démangeaisons sur la peau">🧴 Peau / Allergie</button>
                            <button type="button" class="act-chip" data-sym-chip="Ma vision est floue et j'ai mal aux yeux">👁️ Yeux / Vue</button>
                            <button type="button" class="act-chip" data-sym-chip="J'ai mal à l'oreille droite et des vertiges">👂 Oreille / ORL</button>
                        </div>
                        <form id="form-ai" class="form-stack mt-16">
                            <div class="form-group"><label>Âge du patient</label><select name="age"><option value="adult">Adulte</option><option value="child">Bébé / Enfant</option><option value="senior">Senior (+65 ans)</option></select></div>
                            <div class="form-group"><label>Symptômes *</label><textarea id="ai_symptoms" name="symptoms" rows="3" required placeholder="Ex : Palpitations et essoufflement..."></textarea></div>
                            <button type="submit" class="btn btn-primary btn-block"><i class="fa-solid fa-wand-magic-sparkles"></i> Identifier le Spécialiste Recommandé</button>
                        </form>
                        ${state.aiResult ? `
                            <div class="ai-result-panel ${state.aiResult.emergency ? 'ai-emergency' : ''}">
                                <span class="module-pill">${esc(state.aiResult.badge)}</span>
                                <h3>Spécialiste conseillé : ${esc(state.aiResult.specialty)}</h3>
                                <p>${esc(state.aiResult.guidance)}</p>
                                <button type="button" class="btn btn-primary btn-sm" data-spec-jump="${esc(state.aiResult.specialty)}">Voir les médecins en ${esc(state.aiResult.specialty)} &rarr;</button>
                            </div>
                        ` : ''}
                    </div>
                    <div class="card">
                        <div class="card-header"><h2><i class="fa-solid fa-headset"></i> Historique Secrétaire IA</h2></div>
                        <ul class="timeline-list">
                            ${state.aiHistory.map((h) => `<li><span class="timeline-tag">${esc(h.specialty)}</span><div class="timeline-desc">${esc(h.symptoms)}</div><small class="timeline-date">${esc(h.badge)}</small></li>`).join('') || '<li class="muted">Posez votre première question à gauche.</li>'}
                        </ul>
                    </div>
                </div>
            `;
        }
    };

    const renderBackOffice = () => {
        const u = state.currentUser;
        document.getElementById('bo-admin-pill').innerHTML = `<i class="fa-solid fa-user-shield"></i> ${esc(u.fullName)} (ADMIN)`;
        document.querySelectorAll('[data-admin-tab]').forEach((el) => {
            el.classList.toggle('active', el.dataset.adminTab === state.adminTab);
        });

        const root = document.getElementById('bo-app-root');
        const flashHtml = renderFlash();
        const kpis = `
            <section class="kpi-grid">
                <div class="kpi-card"><span class="kpi-label">Total Utilisateurs</span><strong class="kpi-value">${state.users.length}</strong></div>
                <div class="kpi-card"><span class="kpi-label">Administrateurs</span><strong class="kpi-value kpi-purple">${state.users.filter((x) => x.role === 'admin').length}</strong></div>
                <div class="kpi-card"><span class="kpi-label">Médecins Med.tn</span><strong class="kpi-value kpi-blue">${state.users.filter((x) => x.role === 'doctor').length}</strong></div>
                <div class="kpi-card"><span class="kpi-label">Patients &amp; Cliniques</span><strong class="kpi-value kpi-green">${state.users.filter((x) => x.role === 'user' || x.role === 'clinic').length}</strong></div>
                <div class="kpi-card"><span class="kpi-label">RDV / Commandes</span><strong class="kpi-value kpi-orange">${state.appointments.length} / ${state.orders.length}</strong></div>
            </section>
        `;

        const editing = state.editingUserId ? state.users.find((x) => x.id === state.editingUserId) : null;

        if (state.adminTab === 'users') {
            root.innerHTML = `
                ${flashHtml}${kpis}
                <div class="admin-card mb-20">
                    <div class="admin-card-header"><h2><i class="fa-solid fa-user-plus"></i> Ajouter un Utilisateur / Praticien</h2></div>
                    <form id="bo-create-user" class="admin-form-grid">
                        <div class="form-group"><label>Username *</label><input type="text" name="username" required placeholder="dr_nadia"></div>
                        <div class="form-group"><label>Nom complet *</label><input type="text" name="fullName" required placeholder="Dr. Nadia Ben Salem"></div>
                        <div class="form-group"><label>Email *</label><input type="email" name="email" required placeholder="nadia@rendezvouya.tn"></div>
                        <div class="form-group"><label>Rôle *</label><select name="role"><option value="user">user</option><option value="doctor">doctor</option><option value="clinic">clinic</option><option value="admin">admin</option></select></div>
                        <div class="form-group"><label>Spécialité</label><input type="text" name="specialty" placeholder="Cardiologie..."></div>
                        <div class="form-group"><label>Gouvernorat</label><select name="governorate">${GOVERNORATES.map((g) => `<option>${g}</option>`).join('')}</select></div>
                        <div class="form-group"><label>Tarif (TND)</label><input type="number" name="fee" value="70" min="0"></div>
                        <div class="form-group" style="justify-content:end;"><button type="submit" class="btn-admin-primary"><i class="fa-solid fa-plus"></i> Créer</button></div>
                    </form>
                </div>

                <div class="admin-card">
                    <div class="admin-card-header"><h2><i class="fa-solid fa-users"></i> Gestion Complète des Utilisateurs (${state.users.length})</h2></div>
                    <div class="table-responsive">
                        <table class="admin-table">
                            <thead><tr><th>ID</th><th>Nom &amp; @username</th><th>Email</th><th>Rôle</th><th>Spécialité / Ville</th><th>Actions CRUD</th></tr></thead>
                            <tbody>
                                ${state.users.map((row) => `
                                    <tr>
                                        <td>#${row.id}</td>
                                        <td><strong>${esc(row.fullName)}</strong><br><small class="muted">@${esc(row.username)}</small></td>
                                        <td>${esc(row.email)}</td>
                                        <td><span class="role-pill role-${esc(row.role)}">${esc(row.role.toUpperCase())}</span></td>
                                        <td>${esc(row.specialty || '—')} (${esc(row.governorate)})</td>
                                        <td class="actions-cell">
                                            <button type="button" class="btn-admin-edit" data-bo-edit="${row.id}"><i class="fa-solid fa-pen"></i> Modifier</button>
                                            ${row.id !== u.id ? `<button type="button" class="btn-admin-delete" data-bo-del="${row.id}"><i class="fa-solid fa-trash"></i> Supprimer</button>` : ''}
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                </div>

                ${editing ? `
                    <div class="admin-card mt-20">
                        <div class="admin-card-header"><h2><i class="fa-solid fa-user-pen"></i> Modifier #${editing.id} (@${esc(editing.username)})</h2><button type="button" id="bo-cancel-edit" class="btn-admin-secondary">Fermer</button></div>
                        <form id="bo-update-user" class="admin-form-grid">
                            <input type="hidden" name="id" value="${editing.id}">
                            <div class="form-group"><label>Nom complet *</label><input type="text" name="fullName" value="${esc(editing.fullName)}" required></div>
                            <div class="form-group"><label>Email *</label><input type="email" name="email" value="${esc(editing.email)}" required></div>
                            <div class="form-group"><label>Rôle *</label><select name="role">${['user', 'doctor', 'clinic', 'admin'].map((r) => `<option value="${r}" ${editing.role === r ? 'selected' : ''}>${r}</option>`).join('')}</select></div>
                            <div class="form-group"><label>Spécialité</label><input type="text" name="specialty" value="${esc(editing.specialty)}"></div>
                            <div class="form-full"><button type="submit" class="btn-admin-primary"><i class="fa-solid fa-floppy-disk"></i> Enregistrer</button></div>
                        </form>
                    </div>
                ` : ''}
            `;
        } else if (state.adminTab === 'rdv') {
            root.innerHTML = `${flashHtml}${kpis}<div class="admin-card"><div class="admin-card-header"><h2>Supervision Rendez-vous (${state.appointments.length})</h2></div>
            <table class="admin-table"><thead><tr><th>#</th><th>Patient</th><th>Médecin</th><th>Date</th><th>Reste</th><th>Statut</th></tr></thead>
            <tbody>${state.appointments.map((r) => `<tr><td>#${r.id}</td><td>${esc(state.users.find((x) => x.id === r.patientId)?.fullName || '')}</td><td>${esc(state.users.find((x) => x.id === r.doctorId)?.fullName || '')}</td><td>${esc(r.date)} à ${esc(r.time)}</td><td>${Number(r.payRest).toFixed(2)} TND</td><td><span class="status-pill status-${esc(r.status)}">${esc(r.status)}</span></td></tr>`).join('')}</tbody></table></div>`;
        } else if (state.adminTab === 'clinics') {
            root.innerHTML = `${flashHtml}${kpis}<div class="admin-card"><div class="admin-card-header"><h2>Candidatures &amp; Offres (${state.candidatures.length})</h2></div>
            <table class="admin-table"><thead><tr><th>Candidat</th><th>Offre</th><th>Spécialité</th><th>Expérience</th><th>Statut</th></tr></thead>
            <tbody>${state.candidatures.map((c) => `<tr><td>${esc(c.name)}</td><td>${esc(state.offers.find((o) => o.id === c.offerId)?.title || '')}</td><td>${esc(c.specialty)}</td><td>${c.exp} ans</td><td><span class="status-pill status-${esc(c.status)}">${esc(c.status)}</span></td></tr>`).join('')}</tbody></table></div>`;
        } else {
            root.innerHTML = `${flashHtml}${kpis}<div class="admin-card"><div class="admin-card-header"><h2>Commandes &amp; Produits (${state.orders.length})</h2></div>
            <table class="admin-table"><thead><tr><th>#</th><th>Client</th><th>Articles</th><th>Paiement</th><th>Total</th><th>Statut</th></tr></thead>
            <tbody>${state.orders.map((o) => `<tr><td>#${o.id}</td><td>${esc(o.customer)}</td><td>${esc(o.items)}</td><td>${esc(o.pm.toUpperCase())}</td><td><strong>${Number(o.total).toFixed(2)} TND</strong></td><td><span class="status-pill status-${esc(o.status)}">${esc(o.status)}</span></td></tr>`).join('')}</tbody></table></div>`;
        }
    };

    const render = () => {
        const foShell = document.getElementById('front-office-shell');
        const boShell = document.getElementById('back-office-shell');
        const isBo = state.currentUser && state.currentUser.role === 'admin' && state.route === 'admin_space';

        foShell.classList.toggle('is-hidden', isBo);
        boShell.classList.toggle('is-hidden', !isBo);

        if (isBo) {
            document.body.className = 'admin-body';
            renderBackOffice();
        } else {
            document.body.className = 'front-office-body';
            renderNavbar();
            renderFrontView();
        }
    };

    // Écouteurs globaux délégués
    document.addEventListener('click', (e) => {
        const qLogin = e.target.closest('[data-quick-login]');
        if (qLogin) { loginByEmail(qLogin.dataset.quickLogin, null); return; }

        const nav = e.target.closest('[data-nav]');
        if (nav) { e.preventDefault(); state.route = nav.dataset.nav; render(); return; }

        if (e.target.closest('#btn-fo-logout') || e.target.closest('#btn-bo-logout')) {
            state.currentUser = null;
            state.route = 'login';
            setFlash('info', 'Vous avez été déconnecté(e) en toute sécurité.');
            render();
            return;
        }

        if (e.target.closest('#btn-to-front-office')) {
            e.preventDefault();
            state.route = 'directory';
            render();
            return;
        }

        const adminTab = e.target.closest('[data-admin-tab]');
        if (adminTab) { e.preventDefault(); state.adminTab = adminTab.dataset.adminTab; state.editingUserId = null; render(); return; }

        const specFilter = e.target.closest('[data-spec-filter]');
        if (specFilter) { state.dirFilter.spec = specFilter.dataset.specFilter; render(); return; }

        if (e.target.closest('#btn-dir-filter')) {
            state.dirFilter.q = document.getElementById('dir-q')?.value || '';
            state.dirFilter.gov = document.getElementById('dir-gov')?.value || '';
            render();
            return;
        }

        const cnamBtn = e.target.closest('[data-cnam-btn]');
        if (cnamBtn) {
            const box = cnamBtn.closest('.cnam-sim-box');
            const fee = parseFloat(box.dataset.baseFee || '60');
            const rate = parseFloat(cnamBtn.dataset.rate || '0');
            box.querySelectorAll('.cnam-btn').forEach((b) => b.classList.remove('active'));
            cnamBtn.classList.add('active');
            box.querySelector('.js-reimb').textContent = (fee * rate).toFixed(2);
            box.querySelector('.js-pay').textContent = `${Math.max(0, fee - fee * rate).toFixed(2)} TND`;
            const sel = document.getElementById('rdv_cnam');
            if (sel) sel.value = cnamBtn.dataset.cnamBtn;
            return;
        }

        const pickAct = e.target.closest('[data-pick-act]');
        if (pickAct) {
            const docEl = document.getElementById('rdv_doctor_id');
            const reasonEl = document.getElementById('rdv_reason');
            if (docEl) docEl.value = pickAct.dataset.pickDoc;
            if (reasonEl) reasonEl.value = pickAct.dataset.pickAct;
            document.getElementById('booking-panel')?.scrollIntoView({ behavior: 'smooth' });
            return;
        }

        const bookDoc = e.target.closest('[data-book-doc]');
        if (bookDoc) {
            const docEl = document.getElementById('rdv_doctor_id');
            if (docEl) docEl.value = bookDoc.dataset.bookDoc;
            document.getElementById('booking-panel')?.scrollIntoView({ behavior: 'smooth' });
            return;
        }

        const cancelRdv = e.target.closest('[data-cancel-rdv]');
        if (cancelRdv) {
            const r = state.appointments.find((x) => x.id === Number(cancelRdv.dataset.cancelRdv));
            if (r) { r.status = 'cancelled'; setFlash('success', `Rendez-vous #${r.id} annulé.`); render(); }
            return;
        }

        const pickOffer = e.target.closest('[data-pick-offer]');
        if (pickOffer) {
            const sel = document.getElementById('cand_offer_id');
            if (sel) sel.value = pickOffer.dataset.pickOffer;
            return;
        }

        const catFilter = e.target.closest('[data-cat-filter]');
        if (catFilter) { state.storeCat = Number(catFilter.dataset.catFilter); render(); return; }

        const addCart = e.target.closest('[data-add-cart]');
        if (addCart) {
            const pid = Number(addCart.dataset.addCart);
            state.cart[pid] = (state.cart[pid] || 0) + 1;
            setFlash('success', 'Article ajouté au panier.');
            render();
            return;
        }

        const remCart = e.target.closest('[data-rem-cart]');
        if (remCart) { delete state.cart[Number(remCart.dataset.remCart)]; render(); return; }

        const symChip = e.target.closest('[data-sym-chip]');
        if (symChip) {
            const el = document.getElementById('ai_symptoms');
            if (el) el.value = symChip.dataset.symChip;
            return;
        }

        const specJump = e.target.closest('[data-spec-jump]');
        if (specJump) { state.dirFilter.spec = specJump.dataset.specJump; state.route = 'directory'; render(); return; }

        const boEdit = e.target.closest('[data-bo-edit]');
        if (boEdit) { state.editingUserId = Number(boEdit.dataset.boEdit); render(); return; }

        if (e.target.closest('#bo-cancel-edit')) { state.editingUserId = null; render(); return; }

        const boDel = e.target.closest('[data-bo-del]');
        if (boDel) {
            const tid = Number(boDel.dataset.boDel);
            if (window.confirm('Supprimer définitivement cet utilisateur ?')) {
                state.users = state.users.filter((x) => x.id !== tid);
                setFlash('success', `Utilisateur #${tid} supprimé.`);
                render();
            }
        }
    });

    document.addEventListener('submit', (e) => {
        e.preventDefault();
        const fd = new FormData(e.target);

        if (e.target.id === 'form-login') {
            loginByEmail(String(fd.get('email') || ''), String(fd.get('password') || ''));
        } else if (e.target.id === 'form-register') {
            const pw = String(fd.get('password') || '');
            const conf = String(fd.get('password_confirm') || '');
            if (pw.length < 8 || pw !== conf) {
                setFlash('danger', 'Mot de passe invalide (min 8 caractères et confirmation identique).');
                render();
                return;
            }
            const nextId = Math.max(...state.users.map((u) => u.id)) + 1;
            state.users.unshift({
                id: nextId,
                username: String(fd.get('username')),
                email: String(fd.get('email')),
                pw,
                role: 'user',
                fullName: String(fd.get('full_name')),
                phone: String(fd.get('phone') || ''),
                governorate: String(fd.get('governorate') || 'Tunis'),
                specialty: '',
                fee: 0,
                bloodGroup: '',
                allergies: '',
                chronic: '',
            });
            state.route = 'login';
            setFlash('success', 'Compte créé avec succès ! Connectez-vous avec votre email.');
            render();
        } else if (e.target.id === 'form-fiche') {
            state.currentUser.fullName = String(fd.get('full_name'));
            state.currentUser.phone = String(fd.get('phone'));
            state.currentUser.governorate = String(fd.get('governorate'));
            state.currentUser.bloodGroup = String(fd.get('blood_group'));
            state.currentUser.allergies = String(fd.get('allergies'));
            state.currentUser.chronic = String(fd.get('chronic'));
            state.history.unshift({ userId: state.currentUser.id, type: 'FICHE_UPDATE', desc: `Fiche santé mise à jour (${state.currentUser.bloodGroup || 'NC'})`, date: new Date().toISOString().slice(0, 16).replace('T', ' ') });
            setFlash('success', 'Fiche médicale enregistrée.');
            render();
        } else if (e.target.id === 'form-book-rdv') {
            const docId = Number(fd.get('doctor_id'));
            const doc = state.users.find((d) => d.id === docId);
            const cnam = String(fd.get('cnam'));
            const rate = cnam === 'apci' ? 1 : cnam === 'rouge' ? 0.9 : cnam === 'jaune' ? 0.7 : 0;
            const payRest = Math.max(0, (doc?.fee || 60) * (1 - rate));
            state.appointments.unshift({
                id: state.appointments.length + 1,
                patientId: state.currentUser.id,
                doctorId: docId,
                date: String(fd.get('date')),
                time: String(fd.get('time')),
                reason: String(fd.get('reason')),
                cnam,
                payRest,
                status: 'confirmed',
            });
            state.route = 'user_space';
            setFlash('success', `Rendez-vous confirmé avec ${doc?.fullName || 'le médecin'}.`);
            render();
        } else if (e.target.id === 'form-apply-offer') {
            state.candidatures.unshift({
                id: state.candidatures.length + 1,
                offerId: Number(fd.get('offer_id')),
                userId: state.currentUser.id,
                name: String(fd.get('name')),
                email: state.currentUser.email,
                phone: String(fd.get('phone')),
                specialty: String(fd.get('specialty')),
                exp: Number(fd.get('exp')),
                status: 'pending',
            });
            setFlash('success', 'Candidature transmise à la clinique.');
            render();
        } else if (e.target.id === 'form-checkout') {
            let total = 0;
            const parts = [];
            Object.entries(state.cart).forEach(([pid, qty]) => {
                const p = state.products.find((x) => x.id === Number(pid));
                if (p && qty > 0) { total += p.price * qty; p.stock = Math.max(0, p.stock - qty); parts.push(`${qty}x ${p.name}`); }
            });
            state.orders.unshift({ id: state.orders.length + 1, userId: state.currentUser.id, customer: String(fd.get('customer')), gov: state.currentUser.governorate, addr: String(fd.get('addr')), pm: String(fd.get('pm')), last4: '4242', total, status: 'paid', items: parts.join(' | ') });
            state.cart = {};
            setFlash('success', `Commande confirmée (${total.toFixed(2)} TND).`);
            render();
        } else if (e.target.id === 'form-ai') {
            const sym = String(fd.get('symptoms') || '');
            const lower = sym.toLowerCase();
            const emergency = /(douleur thoracique|oppression|avc|paralysie|détresse respiratoire)/i.test(lower);
            let specialty = 'Médecine Générale';
            if (/(cœur|coeur|tension|palpitation|poitrine|cardio)/i.test(lower)) specialty = 'Cardiologie';
            else if (fd.get('age') === 'child' || /(bébé|bebe|enfant|vaccin)/i.test(lower)) specialty = 'Pédiatrie';
            else if (/(peau|bouton|eczéma|allergie|démangeaison)/i.test(lower)) specialty = 'Dermatologie';
            else if (/(œil|oeil|yeux|vision|vue|flou)/i.test(lower)) specialty = 'Ophtalmologie';
            else if (/(oreille|otite|vertige|sinus|gorge)/i.test(lower)) specialty = 'ORL';
            const badge = emergency ? 'URGENCE — Appelez le SAMU 190' : `Orientation : ${specialty}`;
            const guidance = emergency ? `ALERTE URGENCE SAMU 190. Orientation complémentaire : ${specialty}.` : `Vos symptômes orientent vers un(e) spécialiste en ${specialty} sur Rendezvouya.`;
            state.aiResult = { specialty, badge, guidance, emergency };
            state.aiHistory.unshift({ specialty, symptoms: sym, badge });
            render();
        } else if (e.target.id === 'bo-create-user') {
            const nextId = Math.max(...state.users.map((u) => u.id)) + 1;
            const role = String(fd.get('role'));
            state.users.unshift({
                id: nextId,
                username: String(fd.get('username')),
                email: String(fd.get('email')),
                pw: 'password',
                role,
                fullName: String(fd.get('fullName')),
                phone: '71000000',
                governorate: String(fd.get('governorate')),
                specialty: String(fd.get('specialty') || ''),
                fee: Number(fd.get('fee') || 70),
                bloodGroup: '',
                allergies: '',
                chronic: '',
            });
            setFlash('success', `Utilisateur #${nextId} créé (${role}).`);
            render();
        } else if (e.target.id === 'bo-update-user') {
            const id = Number(fd.get('id'));
            const target = state.users.find((x) => x.id === id);
            if (target) {
                target.fullName = String(fd.get('fullName'));
                target.email = String(fd.get('email'));
                target.role = String(fd.get('role'));
                target.specialty = String(fd.get('specialty') || '');
                state.editingUserId = null;
                setFlash('success', `Utilisateur #${id} mis à jour.`);
                render();
            }
        }
    });

    render();
})();

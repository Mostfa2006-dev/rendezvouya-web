/**
 * Rendezvouya — Contrôle & Validation Client JavaScript + Interactions UI (Sans inline JS)
 */
document.addEventListener('DOMContentLoaded', () => {
    // 1. VALIDATION DES FORMULAIRES (data-validate="true")
    const forms = document.querySelectorAll('form[data-validate="true"]');

    const clearFieldError = (input) => {
        input.classList.remove('input-invalid');
        const group = input.closest('.form-group');
        const errEl = group ? group.querySelector('.field-error') : null;
        if (errEl) {
            errEl.textContent = '';
        }
    };

    const setFieldError = (input, message) => {
        input.classList.add('input-invalid');
        const group = input.closest('.form-group');
        const errEl = group ? group.querySelector('.field-error') : null;
        if (errEl) {
            errEl.textContent = message;
        }
    };

    const validateInput = (input) => {
        clearFieldError(input);
        const val = input.value.trim();

        if (input.hasAttribute('required') && val === '') {
            setFieldError(input, 'Ce champ est obligatoire.');
            return false;
        }

        const vType = input.dataset.validateType || '';
        if (vType === 'email' && val !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
            setFieldError(input, 'Adresse email invalide.');
            return false;
        }
        if (vType === 'username' && val !== '' && !/^[a-zA-Z0-9_-]{3,50}$/.test(val)) {
            setFieldError(input, '3 à 50 caractères sans espaces (lettres, chiffres, _ ou -).');
            return false;
        }
        if (vType === 'phone' && !/^[0-9]{8}$/.test(val.replace(/\s+/g, ''))) {
            setFieldError(input, 'Numéro tunisien invalide (8 chiffres requis).');
            return false;
        }
        if (vType === 'phone_optional' && val !== '' && !/^[0-9]{8}$/.test(val.replace(/\s+/g, ''))) {
            setFieldError(input, 'Téléphone invalide (8 chiffres requis).');
            return false;
        }
        if (vType === 'future_date' && val !== '') {
            const today = new Date().toISOString().slice(0, 10);
            if (val < today) {
                setFieldError(input, 'Veuillez choisir aujourd\'hui ou une date future.');
                return false;
            }
        }

        const minLen = Number(input.dataset.validateMinlen || 0);
        if (minLen > 0 && val !== '' && val.length < minLen) {
            setFieldError(input, `Minimum ${minLen} caractères requis.`);
            return false;
        }

        const matchId = input.dataset.validateMatch || '';
        if (matchId) {
            const target = document.getElementById(matchId);
            if (target && input.value !== target.value) {
                setFieldError(input, 'Les mots de passe ne correspondent pas.');
                return false;
            }
        }

        return true;
    };

    forms.forEach((form) => {
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach((input) => {
            input.addEventListener('input', () => validateInput(input));
            input.addEventListener('blur', () => validateInput(input));
        });

        form.addEventListener('submit', (event) => {
            let valid = true;

            inputs.forEach((input) => {
                if (input.disabled) return;
                if (!validateInput(input)) {
                    valid = false;
                }
            });

            // Validation conditionnelle carte bancaire / e-Dinar sur Checkout Store
            if (form.id === 'checkout-form') {
                const pmSelect = document.getElementById('chk_method');
                if (pmSelect && (pmSelect.value === 'card' || pmSelect.value === 'edinar')) {
                    const holder = document.getElementById('chk_holder');
                    const num = document.getElementById('chk_number');
                    const exp = document.getElementById('chk_exp');
                    const cvv = document.getElementById('chk_cvv');

                    if (holder && holder.value.trim().length < 3) {
                        setFieldError(holder, 'Nom du titulaire requis.');
                        valid = false;
                    }
                    if (num && !/^[0-9]{12,19}$/.test(num.value.replace(/\D+/g, ''))) {
                        setFieldError(num, 'Numéro de carte invalide (12 à 19 chiffres).');
                        valid = false;
                    }
                    if (exp && !/^(0[1-9]|1[0-2])\/[0-9]{2}$/.test(exp.value.trim())) {
                        setFieldError(exp, 'Format MM/AA requis.');
                        valid = false;
                    }
                    if (cvv && !/^[0-9]{3,4}$/.test(cvv.value.trim())) {
                        setFieldError(cvv, '3 ou 4 chiffres requis.');
                        valid = false;
                    }
                }
            }

            if (!valid) {
                event.preventDefault();
                const firstInvalid = form.querySelector('.input-invalid');
                if (firstInvalid) {
                    firstInvalid.focus();
                }
            }
        });
    });

    // 2. SIMULATEUR CNAM INTERACTIF SUR PROFILS MEDECINS (Module 2)
    document.querySelectorAll('.js-cnam-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const box = btn.closest('.cnam-sim-box');
            if (!box) return;
            const fee = parseFloat(box.dataset.baseFee || '60');
            const rate = parseFloat(btn.dataset.rate || '0');
            box.querySelectorAll('.js-cnam-btn').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');

            const reimb = (fee * rate).toFixed(2);
            const rest = Math.max(0, fee - fee * rate).toFixed(2);
            const reimbEl = box.querySelector('.js-cnam-reimb');
            const payEl = box.querySelector('.js-cnam-pay');
            if (reimbEl) reimbEl.textContent = reimb;
            if (payEl) payEl.textContent = rest;

            const cardSelect = document.getElementById('rdv_cnam_card');
            if (cardSelect && btn.dataset.card) {
                cardSelect.value = btn.dataset.card;
            }
        });
    });

    // Clic sur acte médical Med.tn ou bouton Réserver
    document.querySelectorAll('.js-select-act').forEach((btn) => {
        btn.addEventListener('click', () => {
            const docSelect = document.getElementById('rdv_doctor_id');
            const reasonInput = document.getElementById('rdv_reason');
            if (docSelect && btn.dataset.doctorId) docSelect.value = btn.dataset.doctorId;
            if (reasonInput && btn.dataset.actLabel) reasonInput.value = btn.dataset.actLabel;
            document.getElementById('booking-panel')?.scrollIntoView({ behavior: 'smooth' });
        });
    });

    document.querySelectorAll('.js-open-booking').forEach((btn) => {
        btn.addEventListener('click', () => {
            const docSelect = document.getElementById('rdv_doctor_id');
            if (docSelect && btn.dataset.doctorId) docSelect.value = btn.dataset.doctorId;
            document.getElementById('booking-panel')?.scrollIntoView({ behavior: 'smooth' });
        });
    });

    // 3. SELECTION OFFRE CLINIQUE (Module 3)
    document.querySelectorAll('.js-select-offer').forEach((btn) => {
        btn.addEventListener('click', () => {
            const select = document.getElementById('cand_offer_id');
            if (select && btn.dataset.offerId) {
                select.value = btn.dataset.offerId;
            }
            document.getElementById('candidature-form-card')?.scrollIntoView({ behavior: 'smooth' });
        });
    });

    // 4. BASCULE CHAMPS CARTE BANCAIRE / LIVRAISON (Module 5)
    const pmSelect = document.getElementById('chk_method');
    const cardBlock = document.getElementById('card-fields-block');
    if (pmSelect && cardBlock) {
        const toggleCardFields = () => {
            cardBlock.style.display = pmSelect.value === 'cash_on_delivery' ? 'none' : 'flex';
        };
        pmSelect.addEventListener('change', toggleCardFields);
        toggleCardFields();
    }

    // 5. CHIPS SYMPTOMES RAPIDES CHATBOT IA (Module 6)
    document.querySelectorAll('.js-fill-symptom').forEach((btn) => {
        btn.addEventListener('click', () => {
            const textarea = document.getElementById('ai_symptoms');
            if (textarea && btn.dataset.text) {
                textarea.value = btn.dataset.text;
                textarea.focus();
            }
        });
    });

    // 6. BACK OFFICE : REMPLISSAGE DU PANNEAU DE MODIFICATION UTILISATEUR + CONFIRMATION SUPPRESSION
    const editPanel = document.getElementById('edit-user-panel');
    document.querySelectorAll('.js-edit-user').forEach((btn) => {
        btn.addEventListener('click', () => {
            if (!editPanel) return;
            document.getElementById('edit_user_id').value = btn.dataset.id || '';
            document.getElementById('edit-user-badge').textContent = `#${btn.dataset.id} (@${btn.dataset.username})`;
            document.getElementById('edit_username').value = btn.dataset.username || '';
            document.getElementById('edit_full_name').value = btn.dataset.fullname || '';
            document.getElementById('edit_email').value = btn.dataset.email || '';
            document.getElementById('edit_role').value = btn.dataset.role || 'user';
            document.getElementById('edit_phone').value = btn.dataset.phone || '';
            document.getElementById('edit_governorate').value = btn.dataset.governorate || 'Tunis';
            document.getElementById('edit_specialty').value = btn.dataset.specialty || '';
            document.getElementById('edit_fee').value = btn.dataset.fee || '60';
            editPanel.classList.remove('is-hidden');
            editPanel.scrollIntoView({ behavior: 'smooth' });
        });
    });

    document.getElementById('close-edit-panel')?.addEventListener('click', () => {
        editPanel?.classList.add('is-hidden');
    });

    document.querySelectorAll('.js-confirm-delete').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const msg = form.dataset.confirm || 'Confirmer cette suppression ?';
            if (!window.confirm(msg)) {
                event.preventDefault();
            }
        });
    });
});

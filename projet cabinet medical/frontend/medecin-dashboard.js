// ==================== VARIABLES GLOBALES ====================
let currentDateMedecin = new Date();
let consultationsData = [];
let ordonnancesData = [];
let rdvData = [];

// ==================== NAVIGATION ENTRE LES SECTIONS ====================
const navItems = document.querySelectorAll('.nav-item');
const sections = document.querySelectorAll('.section');

// Fonction pour afficher une section
function showSection(sectionName) {
    sections.forEach(section => {
        section.classList.remove('active');
    });
    
    const targetSection = document.getElementById(sectionName);
    if (targetSection) {
        targetSection.classList.add('active');
    }
    
    navItems.forEach(item => {
        item.classList.remove('active');
        if (item.dataset.section === sectionName) {
            item.classList.add('active');
        }
    });
}

// Événement de clic sur les items de navigation
navItems.forEach(item => {
    item.addEventListener('click', function(e) {
        e.preventDefault();
        const section = this.dataset.section;
        showSection(section);
    });
});

// ==================== GESTION DU CALENDRIER MÉDECIN ====================

// Fonction pour obtenir le nombre de jours dans un mois
function getDaysInMonth(date) {
    return new Date(date.getFullYear(), date.getMonth() + 1, 0).getDate();
}

// Fonction pour obtenir le premier jour du mois
function getFirstDayOfMonth(date) {
    const firstDay = new Date(date.getFullYear(), date.getMonth(), 1).getDay();
    return firstDay === 0 ? 6 : firstDay - 1; // Lundi = 0
}

// Fonction pour afficher le calendrier médecin
function displayCalendarMedecin() {
    const calendarDays = document.getElementById('calendarDaysMedecin');
    const calendarMonth = document.getElementById('calendarMonthMedecin');
    
    if (!calendarDays || !calendarMonth) return;
    
    // Mise à jour du titre du mois
    const months = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 
                    'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    calendarMonth.textContent = `${months[currentDateMedecin.getMonth()]} ${currentDateMedecin.getFullYear()}`;
    
    // Nettoyage du calendrier
    calendarDays.innerHTML = '';
    
    const daysInMonth = getDaysInMonth(currentDateMedecin);
    const firstDay = getFirstDayOfMonth(currentDateMedecin);
    const today = new Date();
    
    // Ajout des jours vides au début
    for (let i = 0; i < firstDay; i++) {
        const emptyDay = document.createElement('div');
        emptyDay.classList.add('calendar-day', 'disabled');
        calendarDays.appendChild(emptyDay);
    }
    
    // Ajout des jours du mois
    for (let day = 1; day <= daysInMonth; day++) {
        const dayElement = document.createElement('div');
        dayElement.classList.add('calendar-day');
        dayElement.textContent = day;
        
        const currentDateCheck = new Date(currentDateMedecin.getFullYear(), currentDateMedecin.getMonth(), day);
        
        if (currentDateCheck.toDateString() === today.toDateString()) {
            dayElement.classList.add('today');
        }
        
        const match = rdvData.some(r => {
            const d = new Date(r.date_rendez_vous || r.Date || r.date);
            return d.getFullYear() === currentDateCheck.getFullYear() &&
                   d.getMonth() === currentDateCheck.getMonth() &&
                   d.getDate() === currentDateCheck.getDate();
        });
        if (match) dayElement.classList.add('has-appointment');
        
        dayElement.addEventListener('click', function() {
            console.log('Date sélectionnée:', currentDateCheck.toLocaleDateString('fr-FR'));
        });
        
        calendarDays.appendChild(dayElement);
    }
}

// Navigation dans le calendrier médecin
const prevMonthBtn = document.getElementById('prevMonthMedecin');
const nextMonthBtn = document.getElementById('nextMonthMedecin');

if (prevMonthBtn) {
    prevMonthBtn.addEventListener('click', function() {
        currentDateMedecin.setMonth(currentDateMedecin.getMonth() - 1);
        displayCalendarMedecin();
    });
}

if (nextMonthBtn) {
    nextMonthBtn.addEventListener('click', function() {
        currentDateMedecin.setMonth(currentDateMedecin.getMonth() + 1);
        displayCalendarMedecin();
    });
}

// ==================== AFFICHAGE DE LA DATE ACTUELLE ====================
function updateCurrentDateMedecin() {
    const dateElement = document.getElementById('currentDateMedecin');
    if (dateElement) {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        dateElement.textContent = new Date().toLocaleDateString('fr-FR', options);
    }
}

// ==================== RECHERCHE DE PATIENTS ====================
const searchInput = document.getElementById('searchPatient');

if (searchInput) {
    searchInput.addEventListener('input', function() {
        const searchTerm = this.value.toLowerCase();
        const patientCards = document.querySelectorAll('.patient-card');
        
        patientCards.forEach(card => {
            const patientName = card.querySelector('h3').textContent.toLowerCase();
            if (patientName.includes(searchTerm)) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });
    });
}

// ==================== ENREGISTREMENT DE CONSULTATION ====================
const saveConsultationBtn = document.getElementById('saveConsultation');

if (saveConsultationBtn) {
    saveConsultationBtn.addEventListener('click', function() {
        // Récupération des valeurs
        const patientId = document.getElementById('patientSelect').value;
        const motif = document.getElementById('consultationMotif').value;
        const diagnostic = document.getElementById('diagnostic').value;
        const observations = document.getElementById('observations').value;
        const traitement = document.getElementById('traitement').value;
        
        // Validation
        if (!patientId || !motif || !diagnostic) {
            alert('Veuillez remplir au moins le patient, le motif et le diagnostic');
            return;
        }
        
        // Créer l'objet consultation
        const consultation = {
            date: new Date(),
            patientId: patientId,
            motif: motif,
            diagnostic: diagnostic,
            observations: observations,
            traitement: traitement
        };
        
        // Ajouter la consultation
        consultationsData.push(consultation);
        
        // Afficher la confirmation
        alert('Consultation enregistrée avec succès!');
        
        // Réinitialiser le formulaire
        document.getElementById('patientSelect').value = '';
        document.getElementById('consultationMotif').value = '';
        document.getElementById('diagnostic').value = '';
        document.getElementById('observations').value = '';
        document.getElementById('traitement').value = '';
        
        console.log('Consultation enregistrée:', consultation);
    });
}

// ==================== GESTION DES MÉDICAMENTS ====================
const addMedicationBtn = document.getElementById('addMedication');

if (addMedicationBtn) {
    addMedicationBtn.addEventListener('click', function() {
        const medicationsList = document.getElementById('medicationsList');
        
        // Créer un nouveau champ de médicament
        const newMedication = document.createElement('div');
        newMedication.classList.add('medication-item');
        newMedication.innerHTML = `
            <div class="form-row">
                <input type="text" placeholder="Nom du médicament" class="med-name">
                <input type="text" placeholder="Dosage" class="med-dosage">
                <input type="text" placeholder="Fréquence" class="med-frequency">
                <button class="btn-remove" onclick="this.parentElement.parentElement.remove()">✕</button>
            </div>
        `;
        
        medicationsList.appendChild(newMedication);
    });
}

// ==================== GÉNÉRATION D'ORDONNANCE ====================
const generateOrdonnanceBtn = document.getElementById('generateOrdonnance');

if (generateOrdonnanceBtn) {
    generateOrdonnanceBtn.addEventListener('click', function() {
        // Récupération des informations
        const patientId = document.getElementById('ordonnancePatient').value;
        const instructions = document.getElementById('instructions').value;
        const duree = document.getElementById('duree').value;
        
        // Validation
        if (!patientId) {
            alert('Veuillez sélectionner un patient');
            return;
        }
        
        // Récupérer tous les médicaments
        const medications = [];
        const medicationItems = document.querySelectorAll('.medication-item');
        
        medicationItems.forEach(item => {
            const name = item.querySelector('.med-name').value;
            const dosage = item.querySelector('.med-dosage').value;
            const frequency = item.querySelector('.med-frequency').value;
            
            if (name && dosage && frequency) {
                medications.push({ name, dosage, frequency });
            }
        });
        
        if (medications.length === 0) {
            alert('Veuillez ajouter au moins un médicament');
            return;
        }
        
        // Créer l'ordonnance
        const ordonnance = {
            date: new Date(),
            patientId: patientId,
            medications: medications,
            instructions: instructions,
            duree: duree
        };
        
        // Ajouter l'ordonnance
        ordonnancesData.push(ordonnance);
        
        // Afficher la confirmation
        alert('Ordonnance générée avec succès!');
        
        console.log('Ordonnance générée:', ordonnance);
        
        // Réinitialiser le formulaire
        document.getElementById('ordonnancePatient').value = '';
        document.getElementById('instructions').value = '';
        document.getElementById('duree').value = '';
        
        // Réinitialiser la liste des médicaments
        const medicationsList = document.getElementById('medicationsList');
        medicationsList.innerHTML = `
            <h3>Médicaments</h3>
            <div class="medication-item">
                <div class="form-row">
                    <input type="text" placeholder="Nom du médicament" class="med-name">
                    <input type="text" placeholder="Dosage" class="med-dosage">
                    <input type="text" placeholder="Fréquence" class="med-frequency">
                    <button class="btn-remove">✕</button>
                </div>
            </div>
        `;
    });
}

// ==================== DÉCONNEXION ====================
const logoutBtn = document.getElementById('logoutBtnMedecin');

if (logoutBtn) {
    logoutBtn.addEventListener('click', function() {
        if (confirm('Voulez-vous vraiment vous déconnecter?')) {
            // Effacer les données de session
            localStorage.clear();
            
            // Rediriger vers la page de connexion
            window.location.href = 'index.html';
        }
    });
}

// ==================== INITIALISATION ====================
document.addEventListener('DOMContentLoaded', function() {
    displayCalendarMedecin();
    updateCurrentDateMedecin();
    const medecinName = localStorage.getItem('medecinName');
    if (medecinName) {
        document.getElementById('medecinName').textContent = medecinName;
    }
    const spec = localStorage.getItem('medecinSpecialite');
    const roleEl = document.getElementById('medecinRole');
    if (roleEl) {
        roleEl.textContent = spec ? `Médecin - ${spec}` : 'Médecin';
    }
    const token = localStorage.getItem('userToken');
    let medecinId = null;
    if (token) {
        try {
            const decoded = atob(token);
            medecinId = parseInt(decoded.split('|')[0], 10);
        } catch(e) {}
    }
    const rendezvousUrl = medecinId ? `../Controllers/RendezVousController.php?action=apiListByMedecin&id=${medecinId}` : `../Controllers/RendezVousController.php?action=index`;
    fetch(rendezvousUrl)
        .then(r => r.json())
        .then(data => {
            if (Array.isArray(data)) {
                rdvData = data;
                const todayList = document.getElementById('todayAppointments');
                if (todayList) {
                    todayList.innerHTML = '';
                    const today = new Date();
                    data.filter(r => {
                        const d = new Date(r.date_rendez_vous || r.Date || r.date);
                        return d.toDateString() === today.toDateString();
                    }).forEach(r => {
                        const item = document.createElement('div');
                        item.className = 'appointment-slot';
                        const d = new Date(r.date_rendez_vous || r.Date || r.date);
                        item.innerHTML = `
                            <div class="slot-time">${d.toLocaleTimeString('fr-FR',{hour:'2-digit',minute:'2-digit'})}</div>
                            <div class="slot-info">
                                <div class="patient-name">${r.patient_nom || ''} ${r.patient_prenom || ''}</div>
                                <div class="slot-reason">${r.statut_rdv || ''}</div>
                            </div>
                        `;
                        todayList.appendChild(item);
                    });
                }
                const listEl = document.querySelector('.appointments-list');
                if (listEl) {
                    listEl.innerHTML = '';
                    data.forEach(r => {
                        const d = new Date(r.date_rendez_vous || r.Date || r.date);
                        const div = document.createElement('div');
                        div.className = 'appointment-item';
                        div.innerHTML = `
                            <div class="appointment-date">${d.toLocaleDateString('fr-FR')} - ${d.toLocaleTimeString('fr-FR',{hour:'2-digit',minute:'2-digit'})}</div>
                            <div class="appointment-patient">${r.patient_nom || ''} ${r.patient_prenom || ''}</div>
                            <div class="appointment-details">${r.statut_rdv || ''}</div>
                        `;
                        listEl.appendChild(div);
                    });
                }
                displayCalendarMedecin();
            }
        }).catch(()=>{});
    fetch('../Controllers/PatientController.php?action=apiList')
        .then(r => r.json())
        .then(data => {
            const grid = document.querySelector('.patients-grid');
            if (!grid) return;
            grid.innerHTML = '';
            if (Array.isArray(data) && data.length) {
                // Remplir les selects de patients dynamiquement
                const selConsult = document.getElementById('patientSelect');
                const selOrd = document.getElementById('ordonnancePatient');
                if (selConsult) {
                    selConsult.innerHTML = '<option value=\"\">Sélectionner un patient</option>';
                }
                if (selOrd) {
                    selOrd.innerHTML = '<option value=\"\">Sélectionner un patient</option>';
                }
                data.forEach(p => {
                    if (selConsult) {
                        const opt = document.createElement('option');
                        opt.value = p.id_patient;
                        opt.textContent = `${p.nom || ''} ${p.prenom || ''}`;
                        selConsult.appendChild(opt);
                    }
                    if (selOrd) {
                        const opt2 = document.createElement('option');
                        opt2.value = p.id_patient;
                        opt2.textContent = `${p.nom || ''} ${p.prenom || ''}`;
                        selOrd.appendChild(opt2);
                    }
                    const card = document.createElement('div');
                    card.className = 'patient-card';
                    const initials = `${(p.nom||'').charAt(0)}${(p.prenom||'').charAt(0)}`.toUpperCase();
                    card.innerHTML = `
                        <div class="patient-avatar">${initials}</div>
                        <div class="patient-info">
                            <h3>${p.nom || ''} ${p.prenom || ''}</h3>
                            <p>Né le: ${p.date_de_naissance || ''}</p>
                            <p>Téléphone: ${p.telephone || ''}</p>
                        </div>
                        <button class="btn-primary" data-patient-id="${p.id_patient}">Voir Dossier</button>
                    `;
                    grid.appendChild(card);
                });
                grid.querySelectorAll('button[data-patient-id]').forEach(btn => {
                    btn.addEventListener('click', function() {
                        const patientId = this.getAttribute('data-patient-id');
                        const nameEl = this.parentElement.querySelector('h3');
                        const fullName = nameEl ? nameEl.textContent : '';
                        openDossierModal(patientId, fullName);
                    });
                });
            }
        }).catch(()=>{});
    const paymentsUrl = medecinId ? `../Controllers/PaiementController.php?action=apiListByMedecin&id=${medecinId}` : `../Controllers/PaiementController.php?action=apiList`
    fetch(paymentsUrl)
        .then(r => r.json())
        .then(data => {
            const container = document.getElementById('paymentsList') || document.querySelector('.payments-list');
            if (!container) return;
            container.innerHTML = '';
            if (Array.isArray(data) && data.length) {
                const now = new Date();
                const month = now.getMonth();
                const year = now.getFullYear();
                let totalMonth = 0;
                let countToday = 0;
                let countMonth = 0;
                data.forEach(p => {
                    const amountRaw = (p.montant !== undefined ? p.montant : (p.montant_paye || 0));
                    const amountNum = parseFloat(amountRaw) || 0;
                    const amountText = amountNum.toLocaleString('fr-FR', { style: 'currency', currency: 'EUR' });
                    const method = (p.moyen_paiement !== undefined ? p.moyen_paiement : (p.mode_paiement || ''));
                    const patientName = [p.patient_nom || '', p.patient_prenom || ''].join(' ').trim();
                    const d = p.date_paiement ? new Date(p.date_paiement) : null;
                    if (d && d.getMonth() === month && d.getFullYear() === year) {
                        totalMonth += amountNum;
                        countMonth += 1;
                    }
                    if (d && d.toDateString() === now.toDateString()) {
                        countToday += 1;
                    }
                    const card = document.createElement('div');
                    card.className = 'payment-card';
                    card.innerHTML = `
                        <div class="payment-date">${p.date_paiement || ''}</div>
                        <div class="payment-description">${patientName ? patientName + ' • ' : ''}${method}</div>
                        <div class="payment-amount">${amountText}</div>
                        <div class="payment-status paid">Payé</div>
                    `;
                    container.appendChild(card);
                });
                const totalEl = document.getElementById('paymentsTotal');
                const todayEl = document.getElementById('paymentsToday');
                const monthEl = document.getElementById('paymentsMonth');
                if (totalEl) totalEl.textContent = totalMonth.toLocaleString('fr-FR', { style: 'currency', currency: 'EUR' });
                if (todayEl) todayEl.textContent = String(countToday);
                if (monthEl) monthEl.textContent = String(countMonth);
            }
        }).catch(()=>{});
});

function openDossierModal(patientId, patientName) {
    const modal = document.getElementById('dossierModal');
    if (!modal) return;
    document.getElementById('dossierPatientName').textContent = patientName || '';
    document.getElementById('dossierHistorique').textContent = 'Chargement...';
    document.getElementById('dossierAllergies').textContent = 'Chargement...';
    document.getElementById('dossierMaladies').textContent = 'Chargement...';
    modal.style.display = 'flex';
    fetch(`../Controllers/DossierMedicalController.php?action=apiGetByPatient&id=${patientId}`)
        .then(r => r.json())
        .then(dossier => {
            if (!dossier) {
                document.getElementById('dossierHistorique').textContent = 'Aucun dossier trouvé';
                document.getElementById('dossierAllergies').textContent = '-';
                document.getElementById('dossierMaladies').textContent = '-';
                return;
            }
            document.getElementById('dossierHistorique').textContent = dossier.historique || '';
            document.getElementById('dossierAllergies').textContent = dossier.allergies || '';
            document.getElementById('dossierMaladies').textContent = dossier.maladies_chroniques || '';
        }).catch(() => {
            document.getElementById('dossierHistorique').textContent = 'Erreur de chargement';
            document.getElementById('dossierAllergies').textContent = 'Erreur de chargement';
            document.getElementById('dossierMaladies').textContent = 'Erreur de chargement';
        });
    const closeBtn = document.getElementById('closeDossierModal');
    if (closeBtn) {
        closeBtn.onclick = () => { modal.style.display = 'none'; };
    }
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    }, { once: true });
}

// ==================== VARIABLES GLOBALES ====================
let currentDate = new Date();
let selectedDate = null;
const appointmentsData = []; // Stockage des rendez-vous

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

// ==================== GESTION DU CALENDRIER ====================

// Fonction pour obtenir le nombre de jours dans un mois
function getDaysInMonth(date) {
    return new Date(date.getFullYear(), date.getMonth() + 1, 0).getDate();
}

// Fonction pour obtenir le premier jour du mois
function getFirstDayOfMonth(date) {
    const firstDay = new Date(date.getFullYear(), date.getMonth(), 1).getDay();
    return firstDay === 0 ? 6 : firstDay - 1; // Lundi = 0
}

// Fonction pour afficher le calendrier
function displayCalendar() {
    const calendarDays = document.getElementById('calendarDays');
    const calendarMonth = document.getElementById('calendarMonth');
    
    // Mise à jour du titre du mois
    const months = ['Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 
                    'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre'];
    calendarMonth.textContent = `${months[currentDate.getMonth()]} ${currentDate.getFullYear()}`;
    
    // Nettoyage du calendrier
    calendarDays.innerHTML = '';
    
    const daysInMonth = getDaysInMonth(currentDate);
    const firstDay = getFirstDayOfMonth(currentDate);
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
        
        const currentDateCheck = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
        
        // Marquer aujourd'hui
        if (currentDateCheck.toDateString() === today.toDateString()) {
            dayElement.classList.add('today');
        }
        
        // Désactiver les jours passés
        if (currentDateCheck < today) {
            dayElement.classList.add('disabled');
        } else {
            // Événement de clic sur un jour
            dayElement.addEventListener('click', function() {
                if (!this.classList.contains('disabled')) {
                    // Retirer la sélection précédente
                    document.querySelectorAll('.calendar-day').forEach(d => {
                        d.classList.remove('selected');
                    });
                    
                    // Sélectionner le jour cliqué
                    this.classList.add('selected');
                    selectedDate = new Date(currentDate.getFullYear(), currentDate.getMonth(), day);
                    console.log('Date sélectionnée:', selectedDate.toLocaleDateString('fr-FR'));
                }
            });
        }
        
        calendarDays.appendChild(dayElement);
    }
}

// Navigation dans le calendrier
document.getElementById('prevMonth').addEventListener('click', function() {
    currentDate.setMonth(currentDate.getMonth() - 1);
    displayCalendar();
});

document.getElementById('nextMonth').addEventListener('click', function() {
    currentDate.setMonth(currentDate.getMonth() + 1);
    displayCalendar();
});

// ==================== AFFICHAGE DE LA DATE ACTUELLE ====================
function updateCurrentDate() {
    const dateElement = document.getElementById('currentDate');
    if (dateElement) {
        const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
        dateElement.textContent = new Date().toLocaleDateString('fr-FR', options);
    }
}

// ==================== GESTION DES SPÉCIALITÉS ET MÉDECINS ====================
let medecinsData = [];

// Mise à jour de la liste des médecins selon la spécialité
const specialiteSelect = document.getElementById('specialite');
const medecinSelect = document.getElementById('medecin');

if (specialiteSelect) {
    specialiteSelect.addEventListener('change', function() {
        const mapping = { cardiologie: 'Cardiologie', pediatrie: 'Pédiatrie', neurologie: 'Neurologie', 'orthopédie': 'Orthopédie' };
        const specLabel = mapping[this.value] || '';
        medecinSelect.innerHTML = '<option value="">Choisir un médecin</option>';
        if (specLabel) {
            medecinsData.filter(m => (m.specialite || '').toLowerCase() === specLabel.toLowerCase()).forEach(m => {
                const option = document.createElement('option');
                option.value = m.id_medecin;
                option.textContent = 'Dr. ' + m.nom + ' ' + m.prenom;
                medecinSelect.appendChild(option);
            });
        }
    });
}

// ==================== CONFIRMATION DU RENDEZ-VOUS ====================
const confirmAppointmentBtn = document.getElementById('confirmAppointment');

if (confirmAppointmentBtn) {
    confirmAppointmentBtn.addEventListener('click', function() {
        const specialite = document.getElementById('specialite').value;
        const medecinId = document.getElementById('medecin').value;
        const heure = document.getElementById('heure').value;
        const motif = document.getElementById('motif').value;
        if (!selectedDate) {
            alert('Veuillez sélectionner une date dans le calendrier');
            return;
        }
        if (!specialite || !medecinId || !heure || !motif) {
            alert('Veuillez remplir tous les champs');
            return;
        }
        const token = localStorage.getItem('userToken') || '';
        let patientId = null;
        if (token) {
            try {
                const decoded = atob(token);
                const parts = decoded.split('|');
                patientId = parseInt(parts[0], 10);
            } catch (e) {}
        }
        if (!patientId) {
            alert('Session invalide');
            return;
        }
        const y = selectedDate.getFullYear();
        const m = ('0' + (selectedDate.getMonth() + 1)).slice(-2);
        const d = ('0' + selectedDate.getDate()).slice(-2);
        const payload = new URLSearchParams();
        payload.append('date', `${y}-${m}-${d}`);
        payload.append('heure', heure);
        payload.append('statut_rdv', 'programmé');
        payload.append('id_patient', String(patientId));
        payload.append('id_medecin', String(medecinId));
        fetch('../Controllers/RendezVousController.php?action=store', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: payload.toString()
        }).then(r => {
            alert('Rendez-vous confirmé');
            document.getElementById('specialite').value = '';
            document.getElementById('medecin').value = '';
            document.getElementById('heure').value = '';
            document.getElementById('motif').value = '';
            document.querySelectorAll('.calendar-day').forEach(dEl => dEl.classList.remove('selected'));
            selectedDate = null;
            loadAppointments(patientId);
        }).catch(() => {
            alert('Erreur lors de la confirmation');
        });
    });
}

// ==================== AFFICHAGE DES RENDEZ-VOUS ====================
function displayAppointments() {
    const listEl = document.getElementById('appointmentsList');
    if (!appointmentsData.length) {
        listEl.innerHTML = '<p style="color: #666; text-align: center; padding: 2rem;">Aucun rendez-vous à venir</p>';
        return;
    }
    listEl.innerHTML = '';
    appointmentsData.sort((a, b) => {
        const da = new Date(a.date_rendez_vous + ' ' + (a.heure || '00:00'));
        const db = new Date(b.date_rendez_vous + ' ' + (b.heure || '00:00'));
        return da - db;
    });
    appointmentsData.forEach(apt => {
        const card = document.createElement('div');
        card.className = 'appointment-card';
        const dateText = new Date(apt.date_rendez_vous + ' ' + (apt.heure || '00:00')).toLocaleDateString('fr-FR', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        const timeText = apt.heure || '';
        const medNom = (apt.medecin_nom ? ('Dr. ' + apt.medecin_nom + ' ' + (apt.medecin_prenom || '')) : '');
        card.innerHTML = `
            <div class="appointment-date">${dateText}${timeText ? ' à ' + timeText : ''}</div>
            <div class="appointment-info"><strong>${medNom}</strong><br>Statut: ${apt.statut_rdv || ''}</div>
        `;
        listEl.appendChild(card);
    });
}

function loadAppointments(patientId) {
    fetch(`../Controllers/RendezVousController.php?action=apiListByPatient&id=${patientId}`).then(r => r.json()).then(data => {
        appointmentsData.length = 0;
        data.forEach(d => appointmentsData.push(d));
        displayAppointments();
    });
}

function loadPatient(patientId) {
    fetch(`../Controllers/PatientController.php?action=apiGet&id=${patientId}`).then(r => r.json()).then(p => {
        if (p && p.nom) {
            const fullName = p.nom + ' ' + (p.prenom || '');
            const nameEl = document.getElementById('patientName');
            if (nameEl) nameEl.textContent = fullName;
            const fullNameEl = document.getElementById('patientFullName');
            if (fullNameEl) fullNameEl.textContent = fullName;
            const dobEl = document.getElementById('patientDOB');
            if (dobEl) dobEl.textContent = p.date_de_naissance || '';
        }
    });
}

function loadDossier(patientId) {
    fetch(`../Controllers/DossierMedicalController.php?action=apiGetByPatient&id=${patientId}`).then(r => r.json()).then(d => {
        const allergiesEl = document.getElementById('patientAllergies');
        if (allergiesEl) allergiesEl.textContent = (d && d.allergies) ? d.allergies : '';
        const malList = document.getElementById('maladiesChroniquesList');
        if (malList) {
            malList.innerHTML = '';
            const items = (d && d.maladies_chroniques) ? String(d.maladies_chroniques).split(',') : [];
            items.filter(x => x && x.trim()).forEach(x => {
                const li = document.createElement('li');
                li.textContent = x.trim();
                malList.appendChild(li);
            });
        }
        const histList = document.getElementById('historiqueList');
        if (histList) {
            histList.innerHTML = '';
            const items = (d && d.historique) ? String(d.historique).split(',') : [];
            items.filter(x => x && x.trim()).forEach(x => {
                const li = document.createElement('li');
                li.textContent = x.trim();
                histList.appendChild(li);
            });
        }
    });
}

function loadConsultations(patientId) {
    fetch(`../Controllers/ConsultationController.php?action=apiListByPatient&id=${patientId}`).then(r => r.json()).then(list => {
        const container = document.getElementById('consultationsList');
        if (!container) return;
        if (!list || !list.length) {
            container.innerHTML = '<p style="color: #666; text-align: center; padding: 2rem;">Aucune consultation</p>';
            return;
        }
        container.innerHTML = '';
        list.forEach(c => {
            const card = document.createElement('div');
            card.className = 'consultation-card';
            const dateText = c.date_consultation || '';
            const docText = (c.medecin_nom ? ('Dr. ' + c.medecin_nom + ' ' + (c.medecin_prenom || '')) : '');
            const summary = c.diagnostic || '';
            card.innerHTML = `
                <div class="consultation-date">${dateText}</div>
                <div class="consultation-doctor">${docText}</div>
                <div class="consultation-summary">${summary}</div>
                <button class="btn-secondary">Voir détails</button>
            `;
            container.appendChild(card);
        });
    });
}

function loadOrdonnances(patientId) {
    fetch(`../Controllers/OrdonnanceController.php?action=apiListByPatient&id=${patientId}`).then(r => r.json()).then(list => {
        const container = document.getElementById('ordonnancesList');
        if (!container) return;
        if (!list || !list.length) {
            container.innerHTML = '<p style="color: #666; text-align: center; padding: 2rem;">Aucune ordonnance</p>';
            return;
        }
        container.innerHTML = '';
        list.forEach(o => {
            const card = document.createElement('div');
            card.className = 'ordonnance-card';
            const dateText = o.date_ordonnance || '';
            const docText = (o.medecin_nom ? ('Dr. ' + o.medecin_nom + ' ' + (o.medecin_prenom || '')) : '');
            const meds = o.medicaments || '';
            card.innerHTML = `
                <div class="ordonnance-header">
                    <div class="ordonnance-date">${dateText}</div>
                </div>
                <div class="ordonnance-doctor">${docText}</div>
                <div class="ordonnance-medications">${meds}</div>
                <button class="btn-secondary">Télécharger PDF</button>
            `;
            container.appendChild(card);
        });
    });
}

function loadFactures(patientId) {
    fetch(`../Controllers/FactureController.php?action=apiListByPatient&id=${patientId}`).then(r => r.json()).then(list => {
        const totalPaidEl = document.getElementById('totalPaid');
        const totalPendingEl = document.getElementById('totalPending');
        const container = document.getElementById('paymentsList');
        let paid = 0, pending = 0;
        if (!list || !list.length) {
            if (totalPaidEl) totalPaidEl.textContent = '0 €';
            if (totalPendingEl) totalPendingEl.textContent = '0 €';
            if (container) container.innerHTML = '<p style="color: #666; text-align: center; padding: 2rem;">Aucune facture</p>';
            return;
        }
        container.innerHTML = '';
        list.forEach(f => {
            const isPaid = String(f.statut || '').toLowerCase().includes('pay');
            const amount = parseFloat(f.montant_total || 0) || 0;
            if (isPaid) paid += amount; else pending += amount;
            const card = document.createElement('div');
            card.className = 'payment-card';
            card.innerHTML = `
                <div class="payment-date">${f.date_facture || ''}</div>
                <div class="payment-description">Consultation #${f.id_consultation || ''}</div>
                <div class="payment-amount">${amount.toFixed(2)} €</div>
                <span class="payment-status ${isPaid ? 'paid' : 'pending'}">${isPaid ? 'Payé' : 'En attente'}</span>
                <button class="btn-secondary">Facture</button>
            `;
            container.appendChild(card);
        });
        if (totalPaidEl) totalPaidEl.textContent = `${paid.toFixed(2)} €`;
        if (totalPendingEl) totalPendingEl.textContent = `${pending.toFixed(2)} €`;
    });
}

// ==================== DÉCONNEXION ====================
const logoutBtn = document.getElementById('logoutBtn');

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
    console.log('Dashboard Patient initialisé');
    
    // Afficher le calendrier
    displayCalendar();
    
    // Mettre à jour la date actuelle
    updateCurrentDate();
    
    const token = localStorage.getItem('userToken') || '';
    let patientId = null;
    if (token) {
        try {
            const decoded = atob(token);
            const parts = decoded.split('|');
            patientId = parseInt(parts[0], 10);
        } catch (e) {}
    }
    if (!patientId) {
        window.location.href = 'index.html';
        return;
    }
    fetch('../Controllers/MedecinController.php?action=apiList').then(r => r.json()).then(list => {
        medecinsData = list || [];
    });
    loadPatient(patientId);
    loadDossier(patientId);
    loadAppointments(patientId);
    loadConsultations(patientId);
    loadOrdonnances(patientId);
    loadFactures(patientId);
});

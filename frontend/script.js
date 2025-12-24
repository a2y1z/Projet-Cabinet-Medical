// ==================== GESTION DES PAGES ====================
// Récupération de tous les éléments de navigation
const navLinks = document.querySelectorAll('.nav-link');
const pages = document.querySelectorAll('.page');

// Fonction pour afficher une page spécifique
function showPage(pageName) {
    // Masquer toutes les pages
    pages.forEach(page => {
        page.classList.remove('active');
    });
    
    // Afficher la page demandée
    const targetPage = document.getElementById(pageName + 'Page');
    if (targetPage) {
        targetPage.classList.add('active');
    }
    
    // Mettre à jour les liens actifs
    navLinks.forEach(link => {
        link.classList.remove('active');
        if (link.dataset.page === pageName) {
            link.classList.add('active');
        }
    });
}

// Événements de clic sur les liens de navigation
navLinks.forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const targetPage = this.dataset.page;
        showPage(targetPage);
    });
});

// ==================== BOUTON SE CONNECTER ====================
const connectBtn = document.getElementById('connectBtn');
if (connectBtn) {
    connectBtn.addEventListener('click', function() {
        showPage('login');
    });
}

// ==================== BOUTON RETOUR ====================
const backBtn = document.getElementById('backBtn');
if (backBtn) {
    backBtn.addEventListener('click', function() {
        showPage('home');
    });
}

// ==================== GESTION DES BOUTONS PATIENT/MÉDECIN ====================
const userBtns = document.querySelectorAll('.user-btn');
let userType = 'patient'; // Type d'utilisateur par défaut
const usernameInput = document.getElementById('username');
const passwordInput = document.getElementById('password');

// État initial pour Patient: Nom + Email
if (passwordInput) {
    if (userType === 'patient') {
        passwordInput.type = 'email';
        passwordInput.placeholder = 'Email';
    } else {
        passwordInput.type = 'password';
        passwordInput.placeholder = 'Mot de passe';
    }
}
if (usernameInput) {
    usernameInput.placeholder = userType === 'patient' ? 'Nom' : 'Matricule';
}

userBtns.forEach(btn => {
    btn.addEventListener('click', function() {
        // Retirer la classe active de tous les boutons
        userBtns.forEach(b => b.classList.remove('active'));
        // Ajouter la classe active au bouton cliqué
        this.classList.add('active');
        // Mettre à jour le type d'utilisateur
        userType = this.dataset.type;
        console.log('Type sélectionné:', userType);
        // Adapter le champ secondaire
        if (passwordInput) {
            if (userType === 'patient') {
                passwordInput.type = 'email';
                passwordInput.placeholder = 'Email';
            } else {
                passwordInput.type = 'password';
                passwordInput.placeholder = 'Mot de passe';
            }
            passwordInput.value = '';
        }
        if (usernameInput) {
            if (userType === 'patient') {
                usernameInput.placeholder = "Nom";
            } else {
                usernameInput.placeholder = "Matricule";
            }
            usernameInput.value = '';
        }
    });
});

// ==================== GESTION DU FORMULAIRE DE CONNEXION ====================
const loginForm = document.getElementById('loginForm');

if (loginForm) {
    loginForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        // Récupération des valeurs du formulaire
        const username = usernameInput ? usernameInput.value : '';
        const password = passwordInput ? passwordInput.value : '';
        const remember = document.getElementById('remember').checked;
        
        // Affichage dans la console pour le débogage
        console.log('=== TENTATIVE DE CONNEXION ===');
        console.log('Type:', userType);
        console.log('Utilisateur:', username);
        console.log('Mot de passe:', password);
        console.log('Mémoriser:', remember);
        
        if (userType === 'patient') {
            if (!username || !password) {
                alert('Veuillez renseigner le nom et l’email');
                return;
            }
        } else {
            if (!username || !password) {
                alert('Veuillez renseigner le matricule et le mot de passe');
                return;
            }
        }
        const payload = {
            userType: userType,
            username: username,
            password: userType === 'medecin' ? password : undefined,
            email: userType === 'patient' ? password : undefined,
            remember: remember
        };
        fetch('../Controllers/AuthController.php?action=login', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(payload)
        })
        .then(response => response.json())
        .then(data => {
            console.log('Réponse login:', data);
            if (data.success) {
                localStorage.setItem('userToken', data.token);
                localStorage.setItem('userType', userType);
                if (userType === 'medecin' && data.name) {
                    localStorage.setItem('medecinName', data.name);
                    if (data.specialite) localStorage.setItem('medecinSpecialite', data.specialite);
                }
                if (userType === 'patient' && data.name) {
                    localStorage.setItem('patientName', data.name);
                }
                if (userType === 'patient') {
                    window.location.href = 'patient-dashboard.html';
                } else {
                    window.location.href = 'medecin-dashboard.html';
                }
            } else {
                if (userType === 'medecin') {
                    if (data.error === 'missing_fields') alert('Veuillez renseigner le matricule et le mot de passe');
                    else if (data.error === 'medecin_not_found') alert('Matricule introuvable');
                    else if (data.error === 'hash_invalid') alert('Hash de mot de passe invalide en base. Réinitialisez le mot de passe.');
                    else if (data.error === 'wrong_password') alert('Mot de passe incorrect');
                    else alert('Identifiants incorrects');
                } else {
                    if (data.error === 'missing_fields') alert('Veuillez renseigner le nom et l’email');
                    else if (data.error === 'patient_not_found') alert('Patient introuvable. Vérifiez le nom et l’email.');
                    else alert('Identifiants incorrects');
                }
            }
        })
        .catch(() => {
            alert('Erreur de connexion');
        });
    });
}

// ==================== ANIMATION AU SCROLL ====================
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.style.opacity = '1';
            entry.target.style.transform = 'translateY(0)';
        }
    });
});

// Observer les cartes de statistiques
document.querySelectorAll('.stat-card').forEach(card => {
    observer.observe(card);
});

// ==================== FORMULAIRE DE CONTACT ====================
const contactForm = document.querySelector('.contact-form');
if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Votre message a été envoyé avec succès!\nNous vous répondrons dans les plus brefs délais.');
        this.reset();
    });
}

// ==================== DONNÉES DES MÉDECINS PAR SPÉCIALITÉ ====================
const medecinsBySpecialite = {
    cardiologie: [
        { id: 1, nom: 'Dr. Marie Martin' },
        { id: 2, nom: 'Dr. Jean Dubois' },
        { id: 3, nom: 'Dr. Sophie Lambert' }
    ],
    pediatrie: [
        { id: 4, nom: 'Dr. Claire Bernard' },
        { id: 5, nom: 'Dr. Thomas Petit' },
        { id: 6, nom: 'Dr. Julie Moreau' }
    ],
    neurologie: [
        { id: 7, nom: 'Dr. Pierre Durant' },
        { id: 8, nom: 'Dr. Anne Lefebvre' }
    ],
    orthopédie: [
        { id: 9, nom: 'Dr. Marc Roux' },
        { id: 10, nom: 'Dr. Lucie Simon' }
    ]
};

// ==================== INITIALISATION ====================
console.log('Application Doctori initialisée');
console.log('Date actuelle:', new Date().toLocaleDateString('fr-FR'));

# 🏥 DOCTORI - Système de Gestion de Cabinet Médical

## 📋 Description du Projet

Doctori est une plateforme web complète de gestion de cabinet médical permettant la gestion des rendez-vous, consultations, ordonnances et dossiers médicaux. Le système propose deux interfaces distinctes : une pour les **patients** et une pour les **médecins**.

---

## 📁 Structure du Projet

```
doctori/
│
├── index.html                    # Page principale avec navigation
├── style.css                     # Styles pour les pages publiques
├── script.js                     # JavaScript pour navigation et connexion
│
├── patient-dashboard.html        # Interface patient
├── patient-dashboard.js          # Logique de l'espace patient
│
├── medecin-dashboard.html        # Interface médecin
├── medecin-dashboard.js          # Logique de l'espace médecin
│
└── dashboard.css                 # Styles pour les dashboards
```

---

## 🎯 Fonctionnalités

### 📱 Pages Publiques (index.html)

#### 1. **Page d'Accueil**
   - Présentation de Doctori
   - Graphiques et statistiques animés
   - Bouton "Se Connecter"

#### 2. **Nos Spécialités**
   - Cardiologie (3 médecins)
   - Orthopédie (2 médecins)
   - Pédiatrie (4 médecins)
   - Neurologie (2 médecins)
   - Ophtalmologie (3 médecins)
   - Dentisterie (5 médecins)

#### 3. **Contact**
   - Informations de contact
   - Formulaire de contact
   - Horaires d'ouverture

#### 4. **À Propos de Nous**
   - Mission et vision
   - Valeurs de l'entreprise
   - Statistiques clés

#### 5. **Page de Connexion**
   - Sélection Patient/Médecin
   - Champs : Nom d'utilisateur et Mot de passe
   - Option "Mémoriser mon identifiant"
   - Redirection automatique vers le dashboard approprié

---

### 👤 Espace Patient (patient-dashboard.html)

#### Navigation Latérale :
- 📅 **Rendez-vous**
- 📋 **Dossier Médical**
- 🩺 **Consultations**
- 💊 **Ordonnances**
- 💳 **Paiements**

#### 1. **Rendez-vous**
   - **Calendrier interactif** pour sélectionner une date
   - Navigation mensuelle (◀ ▶)
   - Marquage du jour actuel
   - Désactivation des jours passés
   - Formulaire de prise de rendez-vous :
     * Sélection de la spécialité
     * Choix du médecin (filtré par spécialité)
     * Choix de l'heure
     * Motif de consultation
   - Liste des rendez-vous à venir

#### 2. **Dossier Médical**
   - Informations personnelles
   - Date de naissance
   - Groupe sanguin
   - Allergies
   - Antécédents médicaux
   - Historique des vaccinations

#### 3. **Consultations**
   - Historique complet
   - Date et médecin
   - Résumé de la consultation
   - Bouton "Voir détails"

#### 4. **Ordonnances**
   - Liste des ordonnances
   - Statut (Active/Expirée)
   - Médecin prescripteur
   - Liste des médicaments avec posologie
   - Téléchargement PDF

#### 5. **Paiements et Factures**
   - Total payé (année en cours)
   - Montant en attente
   - Historique des paiements
   - Statut (Payé/En attente)
   - Téléchargement des factures
   - Option de paiement en ligne

---

### 👨‍⚕️ Espace Médecin (medecin-dashboard.html)

#### Navigation Latérale :
- 📅 **Agenda**
- 👥 **Mes Patients**
- 🩺 **Consultations**
- 📝 **Rédiger Ordonnance**
- 📊 **Statistiques**

#### 1. **Agenda**
   - **Calendrier mensuel** avec navigation
   - Indicateurs de rendez-vous (points rouges)
   - **Liste des rendez-vous du jour** :
     * Heure
     * Nom du patient
     * Motif
     * Bouton "Commencer"

#### 2. **Mes Patients**
   - Barre de recherche
   - Grille de patients avec :
     * Avatar avec initiales
     * Nom complet
     * Date de naissance
     * Dernière visite
     * Bouton "Voir Dossier"

#### 3. **Consultations**
   - **Formulaire de nouvelle consultation** :
     * Sélection du patient
     * Motif de consultation
     * Diagnostic
     * Observations
     * Traitement prescrit
   - Historique des consultations

#### 4. **Rédiger Ordonnance**
   - Sélection du patient
   - **Ajout dynamique de médicaments** :
     * Nom du médicament
     * Dosage
     * Fréquence
     * Bouton de suppression
   - Instructions particulières
   - Durée du traitement
   - Génération de l'ordonnance

#### 5. **Statistiques**
   - **Cartes de statistiques** :
     * Total de patients
     * Consultations aujourd'hui
     * Consultations ce mois
     * Ordonnances ce mois
   - **Graphique en barres** :
     * Consultations par mois
     * Visualisation sur 6 mois

---

## 🎨 Design et Expérience Utilisateur

### Couleurs Principales :
- **Turquoise** : `#48c9b0`
- **Bleu** : `#17a2b8`
- **Blanc** : `#ffffff`
- **Gris clair** : `#f5f7fa`

### Caractéristiques du Design :
- ✅ Design moderne et épuré
- ✅ Animations fluides
- ✅ Interface responsive (mobile-friendly)
- ✅ Calendrier interactif style professionnel
- ✅ Navigation intuitive
- ✅ Cartes avec effets hover
- ✅ Dégradés élégants
- ✅ Icônes émojis pour meilleure lisibilité

---

## 🔐 Système de Connexion

### Flux de Connexion :

1. **Page d'accueil** → Clic sur "Se Connecter"
2. **Page de connexion** → Sélection Patient/Médecin
3. Saisie des identifiants
4. **Redirection automatique** :
   - Patient → `patient-dashboard.html`
   - Médecin → `medecin-dashboard.html`

### Identifiants de Test (à implémenter) :

**Patient :**
- Username: `patient123`
- Password: `patient123`

**Médecin :**
- Username: `medecin123`
- Password: `medecin123`

---

## 💻 Technologies Utilisées

- **HTML5** - Structure des pages
- **CSS3** - Styles et animations
- **JavaScript (Vanilla)** - Logique et interactivité
- Aucune dépendance externe
- Code modulaire et commenté

---

## 🚀 Installation et Utilisation

### Étape 1 : Téléchargement
```bash
# Créez un dossier pour le projet
mkdir doctori
cd doctori
```

### Étape 2 : Copie des Fichiers
Copiez tous les fichiers HTML, CSS et JS dans le dossier

### Étape 3 : Lancement
Ouvrez `index.html` dans votre navigateur web

---

## 📝 Structure du Code

### HTML
- Sémantique et bien structuré
- Sections clairement définies
- Classes et IDs descriptifs

### CSS
- Organisation par sections
- Commentaires explicites
- Variables pour les couleurs (à implémenter)
- Responsive design avec media queries

### JavaScript
- Code modulaire et réutilisable
- Fonctions bien nommées
- Commentaires détaillés
- Gestion d'événements claire

---

## 🔄 Prochaines Améliorations

### Backend à implémenter :
- [ ] Authentification réelle (JWT)
- [ ] Base de données (MySQL/PostgreSQL)
- [ ] API REST (Node.js/Express)
- [ ] Envoi d'emails
- [ ] Paiement en ligne (Stripe)
- [ ] Génération PDF des ordonnances

### Fonctionnalités supplémentaires :
- [ ] Chat en temps réel
- [ ] Notifications push
- [ ] Téléconsultation (vidéo)
- [ ] Export des données
- [ ] Rappels de rendez-vous (SMS/Email)
- [ ] Gestion multi-cabinets

---

## 📞 Support

Pour toute question ou suggestion :
- Email : contact@doctori.fr
- Téléphone : +33 1 23 45 67 89

---

## 📄 Licence

Ce projet est sous licence MIT. Libre d'utilisation et de modification.

---

## 👨‍💻 Auteur

Développé avec ❤️ pour moderniser la gestion des cabinets médicaux.

**Version** : 1.0.0  
**Date** : Décembre 2024

---

## 🎓 Notes pour les Développeurs

### Points d'attention :
1. **Sécurité** : Implémenter HTTPS et chiffrement des données
2. **RGPD** : Respecter la protection des données médicales
3. **Performance** : Optimiser le chargement des pages
4. **Accessibilité** : Conformité WCAG 2.1

### Variables importantes :
- `userType` : 'patient' ou 'medecin'
- `selectedDate` : Date sélectionnée dans le calendrier
- `appointmentsData` : Tableau des rendez-vous
- `consultationsData` : Tableau des consultations
- `ordonnancesData` : Tableau des ordonnances

---

**Bonne utilisation de Doctori ! 🏥**
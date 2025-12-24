<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="section active">
    <div class="section-header">
        <h1>Ajouter un Médecin</h1>
    </div>

    <div class="card">
        <form action="<?= BASE_URL ?>/Controllers/MedecinController.php?action=store" method="POST">
            <div class="form-group">
                <label>Matricule</label>
                <input type="text" name="matricule" class="form-control" required placeholder="Ex: MED-2024-001">
            </div>
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" class="form-control" required placeholder="Ex: Martin">
            </div>
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" class="form-control" required placeholder="Ex: Marie">
            </div>
            <div class="form-group">
                <label>Spécialité</label>
                <select name="specialite" class="form-control" required>
                    <option value="">Sélectionner...</option>
                    <option value="Généraliste">Généraliste</option>
                    <option value="Cardiologie">Cardiologie</option>
                    <option value="Dermatologie">Dermatologie</option>
                    <option value="Pédiatrie">Pédiatrie</option>
                    <option value="Ophtalmologie">Ophtalmologie</option>
                    <option value="Autre">Autre</option>
                </select>
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="telephone" class="form-control" placeholder="06 12 34 56 78">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="mail" class="form-control" placeholder="marie.martin@hopital.fr">
            </div>
            <div class="form-group">
                <label>Mot de passe</label>
                <input type="password" name="mot_de_passe" class="form-control" required>
            </div>
            
            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Enregistrer
                </button>
                <a href="<?= BASE_URL ?>/Controllers/MedecinController.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

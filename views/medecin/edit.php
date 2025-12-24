<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="section active">
    <div class="section-header">
        <h1>Modifier un Médecin</h1>
    </div>

    <div class="card">
        <form action="<?= BASE_URL ?>/Controllers/MedecinController.php?action=update&id=<?= $medecin['id_medecin'] ?>" method="POST">
            <div class="alert alert-info">
                <i class="fas fa-info-circle"></i> Le matricule et le mot de passe ne peuvent pas être modifiés ici.
            </div>
            
            <div class="form-group">
                <label>Nom</label>
                <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($medecin['nom']) ?>" required>
            </div>
            <div class="form-group">
                <label>Prénom</label>
                <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($medecin['prenom']) ?>" required>
            </div>
            <div class="form-group">
                <label>Spécialité</label>
                <input type="text" name="specialite" class="form-control" value="<?= htmlspecialchars($medecin['specialite']) ?>" required>
            </div>
            <div class="form-group">
                <label>Téléphone</label>
                <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($medecin['telephone']) ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="mail" class="form-control" value="<?= htmlspecialchars($medecin['mail']) ?>">
            </div>
            
            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-sync"></i> Mettre à jour
                </button>
                <a href="<?= BASE_URL ?>/Controllers/MedecinController.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Annuler
                </a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

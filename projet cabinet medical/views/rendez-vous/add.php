<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un Rendez-vous</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Ajouter un Rendez-vous</h2>
    <form action="/cabinet-medical/controllers/RendezVousController.php?action=store" method="POST">
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Heure</label>
            <input type="time" name="heure" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Statut</label>
            <select name="statut_rdv" class="form-control">
                <option value="Planifié">Planifié</option>
                <option value="Confirmé">Confirmé</option>
                <option value="Annulé">Annulé</option>
                <option value="Terminé">Terminé</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Patient</label>
            <select name="id_patient" class="form-control" required>
                <option value="">Sélectionner un patient</option>
                <?php foreach ($patients as $p): ?>
                    <option value="<?= $p['id_patient'] ?>">
                        <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Médecin</label>
            <select name="id_medecin" class="form-control" required>
                <option value="">Sélectionner un médecin</option>
                <?php foreach ($medecins as $m): ?>
                    <option value="<?= $m['id_medecin'] ?>">
                        <?= htmlspecialchars($m['nom'] . ' ' . $m['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="/cabinet-medical/controllers/RendezVousController.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>

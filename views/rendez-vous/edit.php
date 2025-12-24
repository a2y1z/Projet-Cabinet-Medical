<!DOCTYPE html>
<html>
<head>
    <title>Modifier un Rendez-vous</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Modifier un Rendez-vous</h2>
    <form action="/cabinet-medical/controllers/RendezVousController.php?action=update&id=<?= $rdv['id_rendez_vous'] ?>" method="POST">
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date" class="form-control" value="<?= htmlspecialchars($rdv['date_rendez_vous']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Heure</label>
            <input type="time" name="heure" class="form-control" value="<?= htmlspecialchars($rdv['heure']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Statut</label>
            <select name="statut_rdv" class="form-control">
                <option value="Planifié" <?= $rdv['statut_rdv'] == 'Planifié' ? 'selected' : '' ?>>Planifié</option>
                <option value="Confirmé" <?= $rdv['statut_rdv'] == 'Confirmé' ? 'selected' : '' ?>>Confirmé</option>
                <option value="Annulé" <?= $rdv['statut_rdv'] == 'Annulé' ? 'selected' : '' ?>>Annulé</option>
                <option value="Terminé" <?= $rdv['statut_rdv'] == 'Terminé' ? 'selected' : '' ?>>Terminé</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Patient</label>
            <select name="id_patient" class="form-control" required>
                <?php foreach ($patients as $p): ?>
                    <option value="<?= $p['id_patient'] ?>" <?= $rdv['id_patient'] == $p['id_patient'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Médecin</label>
            <select name="id_medecin" class="form-control" required>
                <?php foreach ($medecins as $m): ?>
                    <option value="<?= $m['id_medecin'] ?>" <?= $rdv['id_medecin'] == $m['id_medecin'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['nom'] . ' ' . $m['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-warning">Mettre à jour</button>
        <a href="/cabinet-medical/controllers/RendezVousController.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>

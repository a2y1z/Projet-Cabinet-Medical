<!DOCTYPE html>
<html>
<head>
    <title>Modifier un Dossier Médical</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Modifier un Dossier Médical</h2>
    <form action="/cabinet-medical/controllers/DossierMedicalController.php?action=update&id=<?= $dossier['id_dossier_medical'] ?>" method="POST">
        <div class="mb-3">
            <label>Patient</label>
            <select name="id_patient" class="form-control" required>
                <?php foreach ($patients as $p): ?>
                    <option value="<?= $p['id_patient'] ?>" <?= $dossier['id_patient'] == $p['id_patient'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Historique</label>
            <textarea name="historique" class="form-control"><?= htmlspecialchars($dossier['historique']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Allergies</label>
            <textarea name="allergies" class="form-control"><?= htmlspecialchars($dossier['allergies']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Maladies Chroniques</label>
            <textarea name="maladies_chroniques" class="form-control"><?= htmlspecialchars($dossier['maladies_chroniques']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-warning">Mettre à jour</button>
        <a href="/cabinet-medical/controllers/DossierMedicalController.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>

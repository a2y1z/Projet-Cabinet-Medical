<!DOCTYPE html>
<html>
<head>
    <title>Ajouter une Consultation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Ajouter une Consultation</h2>
    <form action="/cabinet-medical/controllers/ConsultationController.php?action=store" method="POST">
        <div class="mb-3">
            <label>Date de Consultation</label>
            <input type="date" name="date_consultation" class="form-control" required>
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
        <div class="mb-3">
            <label>Dossier Médical (Optionnel)</label>
            <select name="id_dossier_medical" class="form-control">
                <option value="">Sélectionner un dossier</option>
                <?php foreach ($dossiers as $d): ?>
                    <option value="<?= $d['id_dossier_medical'] ?>">
                        Dossier #<?= $d['id_dossier_medical'] ?> (Patient ID: <?= $d['id_patient'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Diagnostic</label>
            <textarea name="diagnostic" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label>Traitement</label>
            <textarea name="traitement" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label>Remarque</label>
            <textarea name="remarque" class="form-control" rows="2"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="/cabinet-medical/controllers/ConsultationController.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>

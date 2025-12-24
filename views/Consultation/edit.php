<!DOCTYPE html>
<html>
<head>
    <title>Modifier une Consultation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Modifier une Consultation</h2>
    <form action="/cabinet-medical/controllers/ConsultationController.php?action=update&id=<?= $consultation['id_consultation'] ?>" method="POST">
        <div class="mb-3">
            <label>Date de Consultation</label>
            <input type="date" name="date_consultation" class="form-control" value="<?= htmlspecialchars(date('Y-m-d', strtotime($consultation['date_consultation'] ?? ''))) ?>" required>
        </div>
        <div class="mb-3">
            <label>Patient</label>
            <select name="id_patient" class="form-control" required>
                <?php foreach ($patients as $p): ?>
                    <option value="<?= $p['id_patient'] ?>" <?= $consultation['id_patient'] == $p['id_patient'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nom'] . ' ' . $p['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Médecin</label>
            <select name="id_medecin" class="form-control" required>
                <?php foreach ($medecins as $m): ?>
                    <option value="<?= $m['id_medecin'] ?>" <?= $consultation['id_medecin'] == $m['id_medecin'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($m['nom'] . ' ' . $m['prenom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Dossier Médical</label>
            <select name="id_dossier_medical" class="form-control">
                <option value="">Sélectionner un dossier</option>
                <?php foreach ($dossiers as $d): ?>
                    <option value="<?= $d['id_dossier_medical'] ?>" <?= $consultation['id_dossier_medical'] == $d['id_dossier_medical'] ? 'selected' : '' ?>>
                        Dossier #<?= $d['id_dossier_medical'] ?> (Patient ID: <?= $d['id_patient'] ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Diagnostic</label>
            <textarea name="diagnostic" class="form-control" rows="3" required><?= htmlspecialchars($consultation['diagnostic']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Traitement</label>
            <textarea name="traitement" class="form-control" rows="3" required><?= htmlspecialchars($consultation['traitement']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Remarque</label>
            <textarea name="remarque" class="form-control" rows="2"><?= htmlspecialchars($consultation['remarque']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-warning">Mettre à jour</button>
        <a href="/cabinet-medical/controllers/ConsultationController.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter une Ordonnance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Ajouter une Ordonnance</h2>
    <form action="/cabinet-medical/controllers/OrdonnanceController.php?action=store" method="POST">
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date_ordonnance" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Médicaments</label>
            <textarea name="medicaments" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Examens à faire</label>
            <textarea name="examen_a_faire" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Consultation</label>
            <select name="id_consultation" class="form-control" required>
                <option value="">Sélectionner une consultation</option>
                <?php foreach ($consultations as $c): ?>
                    <option value="<?= $c['id_consultation'] ?>">
                        <?= htmlspecialchars($c['date_consultation'] . ' - ' . ($c['patient_nom'] ?? '')) ?>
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
        <a href="/cabinet-medical/controllers/OrdonnanceController.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>

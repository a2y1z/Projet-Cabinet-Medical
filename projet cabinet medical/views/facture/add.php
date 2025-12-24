<!DOCTYPE html>
<html>
<head>
    <title>Ajouter une Facture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Ajouter une Facture</h2>
    <form action="/cabinet-medical/controllers/FactureController.php?action=store" method="POST">
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date_facture" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Montant Total</label>
            <input type="number" step="0.01" name="montant_total" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Statut</label>
            <select name="statut" class="form-control">
                <option value="Non payée">Non payée</option>
                <option value="Payée">Payée</option>
                <option value="Annulée">Annulée</option>
            </select>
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
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="/cabinet-medical/controllers/FactureController.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>

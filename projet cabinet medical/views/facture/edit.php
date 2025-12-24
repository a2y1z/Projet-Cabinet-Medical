<!DOCTYPE html>
<html>
<head>
    <title>Modifier une Facture</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Modifier une Facture</h2>
    <form action="/cabinet-medical/controllers/FactureController.php?action=update&id=<?= $facture['id_facture'] ?>" method="POST">
        <div class="mb-3">
            <label>Date</label>
            <input type="date" name="date_facture" class="form-control" value="<?= htmlspecialchars($facture['date_facture']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Montant Total</label>
            <input type="number" step="0.01" name="montant_total" class="form-control" value="<?= htmlspecialchars($facture['montant_total']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Statut</label>
            <select name="statut" class="form-control">
                <option value="Non payée" <?= $facture['statut'] == 'Non payée' ? 'selected' : '' ?>>Non payée</option>
                <option value="Payée" <?= $facture['statut'] == 'Payée' ? 'selected' : '' ?>>Payée</option>
                <option value="Annulée" <?= $facture['statut'] == 'Annulée' ? 'selected' : '' ?>>Annulée</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Consultation</label>
            <select name="id_consultation" class="form-control" required>
                <?php foreach ($consultations as $c): ?>
                    <option value="<?= $c['id_consultation'] ?>" <?= $facture['id_consultation'] == $c['id_consultation'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['date_consultation'] . ' - ' . ($c['patient_nom'] ?? '')) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-warning">Mettre à jour</button>
        <a href="/cabinet-medical/controllers/FactureController.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>

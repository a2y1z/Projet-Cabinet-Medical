<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un Paiement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Ajouter un Paiement</h2>
    <form action="../../controllers/PaiementController.php?action=store" method="POST">
        <div class="mb-3">
            <label>Date de Paiement</label>
            <input type="date" name="date_paiement" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Montant</label>
            <input type="number" step="0.01" name="montant" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Moyen de Paiement</label>
            <select name="moyen_paiement" class="form-control" required>
                <option value="Carte Bancaire">Carte Bancaire</option>
                <option value="Espèces">Espèces</option>
                <option value="Chèque">Chèque</option>
                <option value="Virement">Virement</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Rendez-vous associé</label>
            <select name="id_rendez_vous" class="form-control" required>
                <option value="">Sélectionner un rendez-vous</option>
                <?php foreach ($rendezvous as $rdv): ?>
                    <option value="<?= $rdv['id_rendez_vous'] ?>">
                        RDV #<?= $rdv['id_rendez_vous'] ?> - <?= htmlspecialchars($rdv['date_rendez_vous']) ?> (<?= htmlspecialchars($rdv['nom_patient'] ?? 'Patient') ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="../../controllers/PaiementController.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Modifier un Paiement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Modifier un Paiement</h2>
    <form action="../../controllers/PaiementController.php?action=update&id=<?= $paiement['id_paiement'] ?>" method="POST">
        <div class="mb-3">
            <label>Date de Paiement</label>
            <input type="date" name="date_paiement" class="form-control" value="<?= htmlspecialchars($paiement['date_paiement']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Montant</label>
            <input type="number" step="0.01" name="montant" class="form-control" value="<?= htmlspecialchars($paiement['montant']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Moyen de Paiement</label>
            <select name="moyen_paiement" class="form-control" required>
                <option value="Carte Bancaire" <?= $paiement['moyen_paiement'] == 'Carte Bancaire' ? 'selected' : '' ?>>Carte Bancaire</option>
                <option value="Espèces" <?= $paiement['moyen_paiement'] == 'Espèces' ? 'selected' : '' ?>>Espèces</option>
                <option value="Chèque" <?= $paiement['moyen_paiement'] == 'Chèque' ? 'selected' : '' ?>>Chèque</option>
                <option value="Virement" <?= $paiement['moyen_paiement'] == 'Virement' ? 'selected' : '' ?>>Virement</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Rendez-vous associé</label>
            <select name="id_rendez_vous" class="form-control" required>
                <?php foreach ($rendezvous as $rdv): ?>
                    <option value="<?= $rdv['id_rendez_vous'] ?>" <?= $paiement['id_rendez_vous'] == $rdv['id_rendez_vous'] ? 'selected' : '' ?>>
                        RDV #<?= $rdv['id_rendez_vous'] ?> - <?= htmlspecialchars($rdv['date_rendez_vous']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-warning">Mettre à jour</button>
        <a href="../../controllers/PaiementController.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Liste des Paiements</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Liste des Paiements</h2>
    <a href="add.php" class="btn btn-primary mb-3">Nouveau Paiement</a>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Opération réussie!</div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Montant</th>
                <th>Moyen de Paiement</th>
                <th>Rendez-vous (ID)</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($paiements as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['id_paiement']) ?></td>
                <td><?= htmlspecialchars($p['date_paiement']) ?></td>
                <td><?= htmlspecialchars($p['montant']) ?></td>
                <td><?= htmlspecialchars($p['moyen_paiement']) ?></td>
                <td><?= htmlspecialchars($p['id_rendez_vous']) ?></td>
                <td>
                    <a href="../../controllers/PaiementController.php?action=edit&id=<?= $p['id_paiement'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="../../controllers/PaiementController.php?action=delete&id=<?= $p['id_paiement'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
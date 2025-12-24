<!DOCTYPE html>
<html>
<head>
    <title>Liste des Factures</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Liste des Factures</h2>
    <a href="/cabinet-medical/controllers/FactureController.php?action=add" class="btn btn-primary mb-3">Nouvelle Facture</a>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Opération réussie!</div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Montant Total</th>
                <th>Statut</th>
                <th>Consultation ID</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($factures as $f): ?>
            <tr>
                <td><?= htmlspecialchars($f['id_facture']) ?></td>
                <td><?= htmlspecialchars($f['date_facture']) ?></td>
                <td><?= htmlspecialchars($f['montant_total']) ?></td>
                <td><?= htmlspecialchars($f['statut']) ?></td>
                <td><?= htmlspecialchars($f['id_consultation']) ?></td>
                <td>
                    <a href="/cabinet-medical/controllers/FactureController.php?action=edit&id=<?= $f['id_facture'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="/cabinet-medical/controllers/FactureController.php?action=delete&id=<?= $f['id_facture'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

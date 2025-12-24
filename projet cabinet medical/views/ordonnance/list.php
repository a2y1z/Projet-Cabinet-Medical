<!DOCTYPE html>
<html>
<head>
    <title>Liste des Ordonnances</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Liste des Ordonnances</h2>
    <a href="/cabinet-medical/controllers/OrdonnanceController.php?action=add" class="btn btn-primary mb-3">Nouvelle Ordonnance</a>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Opération réussie!</div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Médicaments</th>
                <th>Examens</th>
                <th>Consultation</th>
                <th>Médecin</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($ordonnances as $o): ?>
            <tr>
                <td><?= htmlspecialchars($o['id_ordonnance']) ?></td>
                <td><?= htmlspecialchars($o['date_ordonnance']) ?></td>
                <td><?= htmlspecialchars(substr($o['medicaments'], 0, 30)) ?>...</td>
                <td><?= htmlspecialchars(substr($o['examen_a_faire'], 0, 30)) ?>...</td>
                <td><?= htmlspecialchars($o['id_consultation']) ?></td>
                <td><?= htmlspecialchars($o['id_medecin']) ?></td>
                <td>
                    <a href="/cabinet-medical/controllers/OrdonnanceController.php?action=edit&id=<?= $o['id_ordonnance'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="/cabinet-medical/controllers/OrdonnanceController.php?action=delete&id=<?= $o['id_ordonnance'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

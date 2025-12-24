<!DOCTYPE html>
<html>
<head>
    <title>Liste des Consultations</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Liste des Consultations</h2>
    <a href="/cabinet-medical/controllers/ConsultationController.php?action=add" class="btn btn-primary mb-3">Nouvelle Consultation</a>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Opération réussie!</div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Patient</th>
                <th>Médecin</th>
                <th>Diagnostic</th>
                <th>Traitement</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($consultations as $c): ?>
            <tr>
                <td><?= htmlspecialchars($c['id_consultation']) ?></td>
                <td><?= htmlspecialchars($c['date_consultation']) ?></td>
                <td><?= htmlspecialchars($c['patient_nom'] . ' ' . $c['patient_prenom']) ?></td>
                <td><?= htmlspecialchars($c['medecin_nom'] . ' ' . $c['medecin_prenom']) ?></td>
                <td><?= htmlspecialchars(substr($c['diagnostic'], 0, 50)) ?>...</td>
                <td><?= htmlspecialchars(substr($c['traitement'], 0, 50)) ?>...</td>
                <td>
                    <a href="/cabinet-medical/controllers/ConsultationController.php?action=edit&id=<?= $c['id_consultation'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="/cabinet-medical/controllers/ConsultationController.php?action=delete&id=<?= $c['id_consultation'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Liste des Dossiers Médicaux</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Liste des Dossiers Médicaux</h2>
    <a href="/cabinet-medical/controllers/DossierMedicalController.php?action=add" class="btn btn-primary mb-3">Nouveau Dossier</a>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Opération réussie!</div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Patient</th>
                <th>Historique</th>
                <th>Allergies</th>
                <th>Maladies Chroniques</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($dossiers as $d): ?>
            <tr>
                <td><?= htmlspecialchars($d['id_dossier_medical']) ?></td>
                <td><?= htmlspecialchars($d['patient_nom'] . ' ' . $d['patient_prenom']) ?></td>
                <td><?= htmlspecialchars(substr($d['historique'], 0, 30)) ?>...</td>
                <td><?= htmlspecialchars(substr($d['allergies'], 0, 30)) ?>...</td>
                <td><?= htmlspecialchars(substr($d['maladies_chroniques'], 0, 30)) ?>...</td>
                <td>
                    <a href="/cabinet-medical/controllers/DossierMedicalController.php?action=edit&id=<?= $d['id_dossier_medical'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="/cabinet-medical/controllers/DossierMedicalController.php?action=delete&id=<?= $d['id_dossier_medical'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

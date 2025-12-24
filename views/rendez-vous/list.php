<!DOCTYPE html>
<html>
<head>
    <title>Liste des Rendez-vous</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Liste des Rendez-vous</h2>
    <a href="/cabinet-medical/controllers/RendezVousController.php?action=add" class="btn btn-primary mb-3">Nouveau Rendez-vous</a>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Opération réussie!</div>
    <?php endif; ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Date</th>
                <th>Heure</th>
                <th>Statut</th>
                <th>Patient</th>
                <th>Médecin</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rendezvous as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['id_rendez_vous']) ?></td>
                <td><?= htmlspecialchars($r['date_rendez_vous']) ?></td>
                <td><?= htmlspecialchars($r['heure']) ?></td>
                <td><?= htmlspecialchars($r['statut_rdv']) ?></td>
                <td><?= htmlspecialchars($r['patient_nom'] . ' ' . $r['patient_prenom']) ?></td>
                <td><?= htmlspecialchars($r['medecin_nom'] . ' ' . $r['medecin_prenom']) ?></td>
                <td>
                    <a href="/cabinet-medical/controllers/RendezVousController.php?action=edit&id=<?= $r['id_rendez_vous'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="/cabinet-medical/controllers/RendezVousController.php?action=delete&id=<?= $r['id_rendez_vous'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>

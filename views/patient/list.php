<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Patients</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Liste des Patients</h1>
        <a href="PatientController.php?action=add" class="btn">Nouveau Patient</a>
        
        <?php if (isset($_GET['success'])): ?>
            <div class="alert">
                <?php 
                    if ($_GET['success'] == 'added') echo "Patient ajouté.";
                    elseif ($_GET['success'] == 'updated') echo "Patient mis à jour.";
                    elseif ($_GET['success'] == 'deleted') echo "Patient supprimé.";
                ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th>Nom & Prénom</th>
                    <th>Date Naissance</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($patients)): ?>
                    <tr><td colspan="5">Aucun patient trouvé.</td></tr>
                <?php else: ?>
                    <?php foreach ($patients as $p): ?>
                    <tr>
                        <td><?= $p['nom'] ?> <?= $p['prenom'] ?></td>
                        <td><?= $p['date_de_naissance'] ?></td>
                        <td><?= $p['telephone'] ?></td>
                        <td><?= $p['mail'] ?></td>
                        <td>
                            <a href="PatientController.php?action=edit&id=<?= $p['id_patient'] ?>">Modifier</a>
                            <a href="PatientController.php?action=delete&id=<?= $p['id_patient'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>
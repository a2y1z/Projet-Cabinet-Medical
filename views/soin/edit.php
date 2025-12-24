<!DOCTYPE html>
<html>
<head>
    <title>Modifier un Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Modifier un Patient</h2>
    <form action="/cabinet-medical/controllers/PatientController.php?action=update&id=<?= $patient['id_patient'] ?>" method="POST">
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($patient['nom']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($patient['prenom']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Date de Naissance</label>
            <input type="date" name="date_de_naissance" class="form-control" value="<?= htmlspecialchars($patient['date_de_naissance']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Adresse</label>
            <textarea name="adresse" class="form-control"><?= htmlspecialchars($patient['adresse']) ?></textarea>
        </div>
        <div class="mb-3">
            <label>Téléphone</label>
            <input type="text" name="telephone" class="form-control" value="<?= htmlspecialchars($patient['telephone']) ?>">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="mail" class="form-control" value="<?= htmlspecialchars($patient['mail']) ?>">
        </div>
        <button type="submit" class="btn btn-warning">Mettre à jour</button>
        <a href="/cabinet-medical/controllers/PatientController.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>

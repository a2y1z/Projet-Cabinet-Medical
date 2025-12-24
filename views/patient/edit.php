<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier un Patient</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Modifier un Patient</h1>
        <form action="PatientController.php?action=update&id=<?= $patient['id_patient'] ?>" method="POST">
            <label>Nom</label>
            <input type="text" name="nom" value="<?= $patient['nom'] ?>" required>
            
            <label>Prénom</label>
            <input type="text" name="prenom" value="<?= $patient['prenom'] ?>" required>
            
            <label>Date de Naissance</label>
            <input type="date" name="date_de_naissance" value="<?= $patient['date_de_naissance'] ?>" required>
            
            <label>Adresse</label>
            <textarea name="adresse"><?= $patient['adresse'] ?></textarea>
            
            <label>Téléphone</label>
            <input type="text" name="telephone" value="<?= $patient['telephone'] ?>">
            
            <label>Email</label>
            <input type="email" name="mail" value="<?= $patient['mail'] ?>">
            
            <button type="submit">Mettre à jour</button>
            <a href="PatientController.php">Annuler</a>
        </form>
    </div>
</body>
</html>
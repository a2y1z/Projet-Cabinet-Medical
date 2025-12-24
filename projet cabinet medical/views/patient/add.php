<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Patient</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Ajouter un Patient</h1>
        <form action="PatientController.php?action=store" method="POST">
            <label>Nom</label>
            <input type="text" name="nom" required>
            
            <label>Prénom</label>
            <input type="text" name="prenom" required>
            
            <label>Date de Naissance</label>
            <input type="date" name="date_de_naissance" required>
            
            <label>Adresse</label>
            <textarea name="adresse"></textarea>
            
            <label>Téléphone</label>
            <input type="text" name="telephone">
            
            <label>Email</label>
            <input type="email" name="mail">
            
            <button type="submit">Enregistrer</button>
            <a href="PatientController.php">Annuler</a>
        </form>
    </div>
</body>
</html>
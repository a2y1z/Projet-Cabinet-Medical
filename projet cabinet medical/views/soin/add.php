<!DOCTYPE html>
<html>
<head>
    <title>Ajouter un Patient</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Ajouter un Patient</h2>
    <form action="/cabinet-medical/controllers/PatientController.php?action=store" method="POST">
        <!-- Note: Controller needs to be adapted to handle routing or direct access -->
        <!-- Since we deleted index.php, we might need to adjust how controllers are called. 
             For now, I assume we are fixing the VIEW content first. 
             Ideally, the form action should point to a router or the controller file directly.
        -->
        <div class="mb-3">
            <label>Nom</label>
            <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Prénom</label>
            <input type="text" name="prenom" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Date de Naissance</label>
            <input type="date" name="date_de_naissance" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Adresse</label>
            <textarea name="adresse" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Téléphone</label>
            <input type="text" name="telephone" class="form-control">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="mail" class="form-control">
        </div>
        <button type="submit" class="btn btn-success">Enregistrer</button>
        <a href="/cabinet-medical/controllers/PatientController.php" class="btn btn-secondary">Annuler</a>
    </form>
</body>
</html>

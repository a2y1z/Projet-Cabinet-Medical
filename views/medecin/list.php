<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="section active">
    <div class="section-header">
        <h1>Liste des Médecins</h1>
        <a href="<?= BASE_URL ?>/Controllers/MedecinController.php?action=add" class="btn btn-primary">
            <span class="nav-icon">➕</span> Nouveau Médecin
        </a>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">
            <?php 
                if ($_GET['success'] == 'added') echo "Médecin ajouté avec succès.";
                elseif ($_GET['success'] == 'updated') echo "Médecin mis à jour avec succès.";
                elseif ($_GET['success'] == 'deleted') echo "Médecin supprimé avec succès.";
            ?>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>Matricule</th>
                    <th>Nom & Prénom</th>
                    <th>Spécialité</th>
                    <th>Téléphone</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($medecins)): ?>
                    <tr><td colspan="6" style="text-align:center">Aucun médecin trouvé.</td></tr>
                <?php else: ?>
                    <?php foreach ($medecins as $m): ?>
                    <tr>
                        <td><code><?= htmlspecialchars($m['matricule'] ?? '') ?></code></td>
                        <td>
                            <strong><?= htmlspecialchars($m['nom']) ?></strong> <?= htmlspecialchars($m['prenom']) ?>
                        </td>
                        <td>
                            <span style="background: #e3f2fd; color: #1976d2; padding: 2px 8px; border-radius: 12px; font-size: 0.85em;">
                                <?= htmlspecialchars($m['specialite']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($m['telephone']) ?></td>
                        <td><?= htmlspecialchars($m['mail']) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/Controllers/MedecinController.php?action=edit&id=<?= $m['id_medecin'] ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Modifier
                            </a>
                            <a href="<?= BASE_URL ?>/Controllers/MedecinController.php?action=delete&id=<?= $m['id_medecin'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce médecin ?')">
                                <i class="fas fa-trash"></i> Supprimer
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>

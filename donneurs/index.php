<?php
session_start();
require_once __DIR__ . '/../classes/databses.php';

$pdo = Database::getInstance()->getConnection();

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['SECRETAIRE', 'ADMIN'])) {
    echo "<!DOCTYPE html><html><head><link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css'></head><body><div class='container mt-5'><div class='alert alert-danger text-center'>Permission denied</div></div><script>setTimeout(() => window.location.href='../dashboard.php', 2000);</script></body></html>";
    exit();
}

$message = "";
$messageType = "";


$stmt = $pdo->query("SELECT * FROM donneurs");
$donneurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Donneurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body style="background-image: url('../assets/img/hero-bg.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: fixed;">
    <div class="container mt-4">
        <h2 class="mb-4">Liste des Donneurs</h2>

         

        <div class="mb-3">
            <a href="add_donneur.php" class="btn btn-success">
                <i class="bi bi-plus-circle"></i> Ajouter un Donneur
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>ID Donneur</th>
                        <th>CIN</th>
                        <th>Groupe Sanguin</th>
                        <th>Ville</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($donneurs)): ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                Aucun donneur trouvé. <a href="add_donneur.php" class="btn btn-primary btn-sm">Ajouter un Donneur</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($donneurs as $donneur): ?>
                            <tr>
                                <td><?= ($donneur['nom']) ?></td>
                                <td><?= ($donneur['prenom']) ?></td>
                                <td><?= ($donneur['id_donneur']) ?></td>
                                <td><?= ($donneur['cin']) ?></td>
                                <td><?= ($donneur['groupe_sanguin']) ?></td>
                                <td><?= 
                                        ($donneur['Ville']) ?></td>
                                <td>
                                    <a href="details_donneur.php?id=<?= urlencode($donneur['id_donneur']) ?>" class="btn btn-info btn-sm" title="Détails">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="edit_donneur.php?id=<?= urlencode($donneur['id_donneur']) ?>" class="btn btn-warning btn-sm" title="Modifier">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="delete_donneur.php?id=<?= urlencode($donneur['id_donneur']) ?>" class="btn btn-danger btn-sm" title="Supprimer" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce donneur ?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <a href="../dashboard.php" class="btn btn-secondary mt-3">Retour au Dashboard</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

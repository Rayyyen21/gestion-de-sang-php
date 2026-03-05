<?php
session_start();
require_once __DIR__ . '/../classes/databses.php';

$pdo = Database::getInstance()->getConnection();
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['SECRETAIRE','ADMIN'])) {
    header("Location: dashboard.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM donneurs WHERE id_donneur = ?");
$stmt->execute([$id]);
$donneur = $stmt->fetch();

if (!$donneur) {
    echo "<div class='alert alert-danger'>Donneur non trouvé.</div>";
    exit;
}

$sql = "SELECT d.date, d.status, c.nom_centre
        FROM dons d 
        JOIN centres_collecte c ON d.id_centre = c.id_centre
        WHERE d.id_donneur = ?
        ORDER BY d.date DESC";

$h = $pdo->prepare($sql);
$h->execute([$id]);
$historique = $h->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du Donneur</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="container mt-4">
    <h3>Informations du Donneur</h3>
<div class="card mb-4">
    <div class="card-body">
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><b>ID Donneur :</b> <?= htmlspecialchars($donneur['id_donneur']) ?></li>
            <li class="list-group-item"><b>CIN :</b> <?= htmlspecialchars($donneur['cin']) ?></li>
            <li class="list-group-item"><b>Groupe Sanguin :</b> <?= htmlspecialchars($donneur['groupe_sanguin']) ?></li>
            <li class="list-group-item"><b>Ville :</b> <?= htmlspecialchars($donneur['Ville']) ?></li>
        </ul>
    </div>
</div>

<h4>Historique des Dons</h4>
<?php if (empty($historique)): ?>
    <p>Aucun don trouvé pour ce donneur.</p>
<?php else: ?>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Date du Don</th>
            <th>Centre de Collecte</th>
            <th>Statut</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($historique as $don): ?>
            <tr>
                <td><?= ($don['date']) ?></td>
                <td><?= ($don['nom_centre']) ?></td>
                <td><?= ($don['status']) ?></td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>
<?php endif; ?>

<a href="index.php" class="btn btn-secondary mt-3">Retour à la Liste</a>
</body>
</html>


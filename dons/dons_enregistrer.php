
<?php
session_start();
require_once __DIR__ . '/../classes/databses.php';
$pdo = Database::getInstance()->getConnection();
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['SECRETAIRE','ADMIN'])) {
    header("Location: index.html");
    exit;
}
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_donneur = $_POST['id_donneur'] ?? '';
    $id_centre = $_POST['id_centre'] ?? '';
    if ($id_donneur && $id_centre) {
        try {
            $stmt = $pdo->prepare("INSERT INTO dons (id_donneur, id_centre, status, date) VALUES (?, ?, 'enstock', NOW())");
            $stmt->execute([$id_donneur, $id_centre]);
            $message = "Don enregistré avec succès.";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = "Erreur: ID deja utilise.";
            } else {
                $message = "Erreur lors de l'insertion : " . $e->getMessage();
            }
        }
    } else {
        $message = "Veuillez remplir tous les champs.";
    }
}
$donneurs = $pdo->query("SELECT id_donneur FROM donneurs ORDER BY id_donneur")->fetchAll(PDO::FETCH_ASSOC);
$centres = $pdo->query("SELECT id_centre FROM centres_collecte ORDER BY id_centre")->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query("SELECT d.id_don, d.id_donneur, do.nom, do.prenom, d.id_centre, c.nom_centre, d.status, d.date FROM dons d LEFT JOIN donneurs do ON d.id_donneur = do.id_donneur LEFT JOIN centres_collecte c ON d.id_centre = c.id_centre ORDER BY d.date DESC");
$all_dons = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Enregistrement de Don</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h2>Enregistrement de Don</h2>
<?php if ($message): ?>
    <div class="alert alert-info"> <?= ($message) ?> </div>
<?php endif; ?>
<form method="POST" class="mt-4">
    <div class="mb-3">
        <label for="id_donneur" class="form-label">ID Donneur</label>
        <select name="id_donneur" id="id_donneur" class="form-select" required>
            <option value="">-- Sélectionner un donneur --</option>
            <?php foreach ($donneurs as $donneur) {
                echo '<option value="' . ($donneur['id_donneur']) . '">' .($donneur['id_donneur']) . '</option>';
            }
            ?>
        </select>
    </div>
    <div class="mb-3">
        <label for="id_centre" class="form-label">ID Centre</label>
        <select name="id_centre" id="id_centre" class="form-select" required>
            <option value="">-- Sélectionner un centre --</option>
            <?php foreach ($centres as $centre) {
                echo '<option value="' . ($centre['id_centre']) . '">' . ($centre['id_centre']) . '</option>';
            }
            ?>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
</form>

<hr class="my-5">

<h3 class="mb-4">Tous les Dons</h3>
<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID Don</th>
                <th>ID Donneur</th>
                <th>Donneur</th>
                <th>Centre</th>
                <th>Statut</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($all_dons)): ?>
                <?php foreach ($all_dons as $don): ?>
                    <tr>
                        <td><?= htmlspecialchars($don['id_don']) ?></td>
                        <td><?= htmlspecialchars($don['id_donneur']) ?></td>
                        <td><?= htmlspecialchars(($don['prenom'] ?? '') . ' ' . ($don['nom'] ?? '')) ?></td>
                        <td><?= htmlspecialchars($don['nom_centre'] ?? 'N/A') ?></td>
                        <td>
                            <span class="badge <?= $don['status'] === 'valide' ? 'bg-success' : ($don['status'] === 'rejete' ? 'bg-danger' : 'bg-warning') ?>">
                                <?= htmlspecialchars($don['status']) ?>
                            </span>
                        </td>
                        <td><?= htmlspecialchars($don['date']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">Aucun don enregistré.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<hr class="my-5">
<a href="index.html" class="btn btn-secondary">Retour</a>
</body>
</html>
<?php
session_start();
require_once __DIR__ . '/../classes/databses.php';

$pdo = Database::getInstance()->getConnection();

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['MEDECIN','ADMIN'])) {
    header("Location: index.html");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_test =  $_POST['id_test'] ;
    $id_don =  $_POST['id_don'] ;
    $est_conforme =  $_POST['est_conforme'] ;

   
        try {
            
                $insert = $pdo->prepare('INSERT INTO test_don (id_test, id_don, est_conforme) VALUES (?, ?, ?)');
                $insert->execute([$id_test, $id_don, $est_conforme]);
            
            $newStatus = ($est_conforme === '1') ? 'valide' : 'rejete';
            $update = $pdo->prepare('UPDATE dons SET status = ? WHERE id_don = ?');
            $update->execute([$newStatus, $id_don]);

            header('Location: validation.php?inserted=1');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = 'Erreur: ID deja utilise.';
            } else {
                $message = 'Erreur lors de l\'insertion : ' . $e->getMessage();
            }
        }
    


}



try {
    $stmt2 = $pdo->query('SELECT d.id_don, d.status, d.date FROM dons d LEFT JOIN test_don t ON d.id_don = t.id_don WHERE d.status="enstock"  ORDER BY d.date DESC');
    $availableDons = $stmt2->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Erreur lors de la récupération des dons disponibles : ' . $e->getMessage());
}

try {
    $testStmt = $pdo->query('SELECT t.id_test, t.id_don, t.est_conforme, d.id_donneur, do.nom, do.prenom FROM test_don t LEFT JOIN dons d ON t.id_don = d.id_don LEFT JOIN donneurs do ON d.id_donneur = do.id_donneur ORDER BY t.id_test DESC');
    $allTests = $testStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Erreur lors de la récupération des tests : ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Validation des Dons</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h1">Système de Gestion des Dons</span>
    </div>
</nav>
<div class="container mt-5" style="max-width:600px;">
    <h2 class="mb-4 text-center">Enregistrer un Test de Don</h2>

    <?php if ($message): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo ($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['inserted'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Test inséré avec succès.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    <?php endif; ?>

    <form method="POST" class="mb-4">
        <div class="mb-3">
            <label for="id_test" class="form-label">ID Test</label>
            <input id="id_test" name="id_test" type="number" class="form-control" required />
        </div>

        <div class="mb-3">
            <label for="id_don" class="form-label">Sélectionner le Don</label>
            <select id="id_don" name="id_don" class="form-select" required>
                <option value="">-- Choisir un don --</option>
                <?php if (!empty($availableDons)): foreach ($availableDons as $d): ?>
                    <option value="<?= htmlspecialchars($d['id_don']) ?>">
                        ID <?= ($d['id_don']) ?> — Statut: <?= ($d['status']) ?> — Date: <?= ($d['date']) ?>
                    </option>
                <?php endforeach; endif; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="est_conforme" class="form-label">Conformité</label>
            <select id="est_conforme" name="est_conforme" class="form-select" required>
                <option value="">-- Choisir --</option>
                <option value="1">Conforme</option>
                <option value="0">Non conforme</option>
            </select>
        </div>

        <?php if (empty($availableDons)): ?>
            <div class="alert alert-warning">
                Aucun don disponible pour test. Tous les dons sont déjà testés.
            </div>
        <?php endif; ?>

        <button type="submit" class="btn btn-primary w-100">Valider</button>
    </form>

    <div class="mt-4">
        <a href="index.html" class="btn btn-secondary">Retour</a>
    </div>

    <hr class="my-5" />
    
    <h3 class="mb-4">Tous les Tests de Don</h3>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID Test</th>
                    <th>ID Don</th>
                    <th>Donneur</th>
                    <th>Conforme</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($allTests)): ?>
                    <?php foreach ($allTests as $test): ?>
                        <tr>
                            <td><?php echo ($test['id_test']); ?></td>
                            <td><?php echo ($test['id_don']); ?></td>
                            <td><?php echo (($test['prenom'] ?? '') . ' ' . ($test['nom'] ?? '')); ?></td>
                            <td>
                                <span class="badge <?php echo $test['est_conforme'] == 1 ? 'bg-success' : 'bg-danger'; ?>">
                                    <?php echo $test['est_conforme'] == 1 ? 'Oui' : 'Non'; ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" class="text-center text-muted">Aucun test enregistré.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

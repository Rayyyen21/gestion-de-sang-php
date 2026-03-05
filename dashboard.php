<?php
session_start();
require_once __DIR__ . '/classes/databses.php';

$pdo = Database::getInstance()->getConnection();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$role = $_SESSION['role'];
$donneurs = $pdo->query("
    SELECT COUNT(*) 
    FROM donneurs
")->fetchColumn();


$totalDonsValides = $pdo->query("
    SELECT COUNT(*) 
    FROM dons 
    WHERE status = 'VALIDE'
")->fetchColumn();


$totalCentres = $pdo->query("
    SELECT COUNT(*) 
    FROM centres_collecte
")->fetchColumn();


$stockParGroupe = $pdo->query("
    SELECT dn.groupe_sanguin, COUNT(*) AS quantite
    FROM dons d
    JOIN donneurs dn ON dn.id_donneur = d.id_donneur
    
    GROUP BY dn.groupe_sanguin
")->fetchAll();


$alerts = $pdo->query("
    SELECT * FROM besoins
    WHERE niveau_alerte IN ('URGENT', 'CRITIQUE')
")->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Don de Sang</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        a.card-link {
            text-decoration: none;
        }
        a.card-link:hover {
            opacity: 0.9;
        }
        .card {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .navbar {
            background-color: rgba(0, 0, 0, 0.8) !important;
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .table {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .alert {
            background-color: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .container {
            background-color: rgba(0, 0, 0, 0.3);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
        }
        .bg-light {
            background-color: transparent !important;
        }
        .stats-container, .management-container, .stock-container, .alerts-container {
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            background-color: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }
        .stats-container .card {
            background-color: white !important;
        }
        .stats-container .card .card-title, .stats-container .card p {
            color: black !important;
        }
    </style>
</head>
<body style="background-image: url('assets/img/carousel-2.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat; background-attachment: fixed;">

<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Don de Sang</a>
        <div class="d-flex">
            <a href="logout.php" class="btn btn-outline-light">déconnexion</a>
        </div>
    </div>
</nav>

<div class="container my-4">

    <h2 class="mb-4">Tableau de Bord</h2>

    <!-- Stats Container -->
    <div class="stats-container mb-5">
        <h4 class="mb-3">Statistiques</h4>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card text-white bg-success shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Dons Valides</h5>
                        <p class="fs-3"><?= $totalDonsValides ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-primary shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Centres</h5>
                        <p class="fs-3"><?= $totalCentres ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Donneurs</h5>
                        <p class="fs-3"><?= $donneurs?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Management Container -->
    <div class="management-container mb-5">
        <h4 class="mb-3">Gestion</h4>
        <div class="bg-light p-3 rounded">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Gestion des Donneurs</h5>
                            <p class="card-text">Ajouter, modifier et consulter les donneurs.</p>
                            <a href="../donneurs/index.php" class="btn btn-primary">Accéder</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">Gestion des Dons & Stock</h5>
                            <p class="card-text">Gérer les dons, tests et Transfusion.</p>
                            <a href="../dons/index.html" class="btn btn-danger">Accéder</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stock Container -->
    <div class="stock-container mb-5">
        <h4 class="mb-3">État du Stock par Groupe Sanguin</h4>
        <table class="table table-bordered bg-white shadow-sm">
            <thead class="table-light">
                <tr>
                    <th>Groupe Sanguin</th>
                    <th>Quantité Disponible</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stockParGroupe as $row): ?>
                <tr>
                    <td><?= htmlspecialchars($row['groupe_sanguin']) ?></td>
                    <td><?= htmlspecialchars($row['quantite']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Alerts Container -->
    <div class="alerts-container">
        <h4 class="mb-3">Alertes de Besoins</h4>
        <?php if (empty($alerts)): ?>
            <div class="alert alert-success">Aucune alerte urgente.</div>
        <?php else: ?>
            <div class="alert alert-danger shadow-sm">
                <h5>⚠ Groupes sanguins en alerte :</h5>
                <ul>
                    <?php foreach ($alerts as $a): ?>
                    <li>
                        <strong><?= htmlspecialchars($a['groupe_sanguin']) ?></strong> —
                        Niveau : <?= htmlspecialchars($a['niveau_alerte']) ?>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

</div>

</body>
</html>
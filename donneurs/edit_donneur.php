<?php
session_start();
require_once __DIR__ . '/../classes/databses.php';

$pdo = Database::getInstance()->getConnection();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'ADMIN') {
    header("Location: ../dashboard.php");
    exit();
}

$message = "";
$messageType = "";

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM donneurs WHERE id_donneur = ?");
$stmt->execute([$id]);
$d = $stmt->fetch();

if (!$d) {
    $message = "Donneur non trouvé.";
    $messageType = "danger";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $d) {
    
    $nom = $_POST ['nom'];
    $prenom = $_POST['prenom'];
    $gs = $_POST['gs'];
    $ville = $_POST['ville'];
    
    $sql = "UPDATE donneurs SET nom=:nom,prenom=:prenom, groupe_sanguin=:gs, ville=:ville WHERE id_donneur=:id";

    try {
        $stmt=$pdo->prepare($sql);
        $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindParam(':prenom', $prenom, PDO::PARAM_STR);
        $stmt->bindParam(':gs', $gs, PDO::PARAM_STR);
        $stmt->bindParam(':ville', $ville, PDO::PARAM_STR);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        
        $message = "Donneur mis à jour avec succès!";
        $messageType = "success";
        
    } catch (PDOException $e) {
        $message = "Erreur lors de la mise à jour : " . $e->getMessage();
        $messageType = "danger";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Donneur</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="container mt-4">

<h3>Modifier un Donneur</h3>
<?php if ($message): ?>
    <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
        <?= $message ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if ($d): ?>
<form method="POST">
    <label class="mt-2">nom :</label>
    <input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($d['nom'] ?? '') ?>" >
    <label class="mt-2">prenom :</label>
    <input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($d['prenom'] ?? '') ?>" >

    <label class="mt-2">Ville :</label>
    <input type="text" name="ville" class="form-control" value="<?= htmlspecialchars($d['ville'] ?? '') ?>" >
    <label class="mt-2">Groupe Sanguin :</label>
    <select name="gs" class="form-control" required>
        <option value="A+" <?= ($d['groupe_sanguin'] ?? '') == 'A+' ? 'selected' : '' ?>>A+</option>
        <option value="A-" <?= ($d['groupe_sanguin'] ?? '') == 'A-' ? 'selected' : '' ?>>A-</option>
        <option value="B+" <?= ($d['groupe_sanguin'] ?? '') == 'B+' ? 'selected' : '' ?>>B+</option>
        <option value="B-" <?= ($d['groupe_sanguin'] ?? '') == 'B-' ? 'selected' : '' ?>>B-</option>
        <option value="AB+" <?= ($d['groupe_sanguin'] ?? '') == 'AB+' ? 'selected' : '' ?>>AB+</option>
        <option value="AB-" <?= ($d['groupe_sanguin'] ?? '') == 'AB-' ? 'selected' : '' ?>>AB-</option>
        <option value="O+" <?= ($d['groupe_sanguin'] ?? '') == 'O+' ? 'selected' : '' ?>>O+</option>
        <option value="O-" <?= ($d['groupe_sanguin'] ?? '') == 'O-' ? 'selected' : '' ?>>O-</option>
    </select>

    

    <button class="btn btn-primary mt-3">Mettre à Jour</button>
</form>
<?php endif; ?>

<a href="index.php" class="btn btn-secondary mt-3">Retour à la Liste</a>

</body>
</html>

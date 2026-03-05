<?php
session_start();
require_once __DIR__ . '/../classes/databses.php';

$pdo = Database::getInstance()->getConnection();

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['SECRETAIRE','ADMIN'])) {
      
    header("Location: /../dashboard.php");
    
    exit();

}

$message="";
$messageType = "";



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = $_POST ['nom'];
    $prenom = $_POST['prenom'];
    $id = $_POST['id'];
    $cin = $_POST['cin'];
    $gs = $_POST['gs'];
    $ville = $_POST['ville'];

    $sql = "INSERT INTO donneurs (nom,prenom,id_donneur, cin, groupe_sanguin, ville) VALUES ( ?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    

    try {
        $stmt->execute([$nom,$prenom,$id, $cin, $gs, $ville]);

        $message = "Donneur ajouté avec succès!";
        $messageType = "success";
    } catch (PDOException $e) {
        $message = "Erreur lors de l'ajout du donneur : " . $e->getMessage();
        $messageType = "danger";
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Donneur</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="container mt-4">

<h3>Ajouter un Donneur</h3>
<?php if ($message): ?>
    <div class="alert alert-<?= $messageType ?> alert-dismissible fade show" role="alert">
        <?= $message ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<form method="POST">
    <label class="mt-2">Nom :</label>
    <input type="text" name="nom" class="form-control" required>
    <label class="mt-2">prenom :</label>
    <input type="text" name="prenom" class="form-control" required>

    <div class="row">
        <div class="col-md-6">
            <label>id donneur :</label>
            <input type="text" name="id" class="form-control" required>
        </div>


    </div>

    <label class="mt-2">CIN :</label>
    <input type="text" name="cin" class="form-control" required>

   
    <label class="mt-2">Groupe Sanguin :</label>
    <select name="gs" class="form-control">
        <option>A+</option><option>A-</option>
        <option>B+</option><option>B-</option>
        <option>AB+</option><option>AB-</option>
        <option>O+</option><option>O-</option>
    </select>
    <label class="mt-2">Ville :</label>
    <input type="text" name="ville" class="form-control" required>



    <button class="btn btn-primary mt-3">Ajouter</button>
</form>

<a href="index.php" class="btn btn-secondary mt-3">Retour </a>

</body>
</html>

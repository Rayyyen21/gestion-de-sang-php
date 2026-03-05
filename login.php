<?php

session_start();
require_once __DIR__ . '/classes/databses.php';

$pdo = Database::getInstance()->getConnection();

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id= $_POST['id'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM utilisateurs WHERE id_utilisateur = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['mdp_hache'])) {

        $_SESSION['logged_in'] = true;
        $_SESSION['id'] = $user['id_utilisateur'];
        $_SESSION['role'] = $user['role'];
        header("Location: dashboard.php");
        exit;

    } else {
        $error_message = "Incorrect id or password";
    }}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Sécurisée</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-image: url('assets/img/SANG.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow-sm bg-white bg-opacity-75" style="width: 100%; max-width: 400px;">
            <div class="card-body">
                <h1 class="card-title text-center mb-4">Connexion</h1>
                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger text-center" role="alert">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                <?php endif; ?>
                <form action="login.php" method="POST">
                    <div class="mb-3">
                        <label for="id" class="form-label">id d'utilisateur :</label>
                        <input type="text" id="id" name="id" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Mot de passe :</label>
                        <input type="password" id="password" name="password" class="form-control" required>
                    </div>
                    <div class="d-grid">
                        <input type="submit" value="Se connecter" class="btn btn-primary">
                    </div><br>
                </form>
                <div class="d-grid">
                    <a href="index.html" class="btn btn-secondary">Retour à l'accueil</a>
                </div>
            </div>
        </div>
    </div>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

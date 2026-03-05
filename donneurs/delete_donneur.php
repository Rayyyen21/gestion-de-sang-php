<?php
session_start();
require_once __DIR__ . '/../classes/databses.php';

$pdo = Database::getInstance()->getConnection();
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['SECRETAIRE','ADMIN'])) {
    header("Location: dashboard.php");
    exit;
}
$id = $_GET['id'];

$message = "";
$messageType = "success";

try {
    $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM dons WHERE id_donneur = ?");
    $stmtCheck->execute([$id]);
    $count = $stmtCheck->fetchColumn();

    if ($count > 0) {
        throw new Exception("Impossible de supprimer ce donneur car il a des dons enregistrés.");
    }


    $stmtDonneur = $pdo->prepare("DELETE FROM donneurs WHERE id_donneur = ?");
    $stmtDonneur->execute([$id]);

    $message = "Donneur supprimé avec succès!";
} catch (Exception $e) {
   
    $message = "Erreur lors de la suppression : " . $e->getMessage();
    $messageType = "danger";
}

header("Location: index.php");

exit;
?>

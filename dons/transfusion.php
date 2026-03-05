<?php
session_start();
require_once __DIR__ . '/../classes/databses.php';

$pdo = Database::getInstance()->getConnection();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'ADMIN') {
    header("Location: index.html");
    exit;
}

$message = '';
$prefill_don =  $_GET['don_id'] ;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_transfusion =  $_POST['id_transfusion']  ;
    $don_id =  $_POST['don_id'];
    $hospital =  $_POST['hospital_recepteur']  ;

  
        try {
            $chk = $pdo->prepare('SELECT status FROM dons WHERE id_don = :id and STATUS = \'valide\'');
            $chk->execute([':id' => $don_id]);
            $row = $chk->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                $message = 'Don introuvable.';
            }
             else {
                $date_transfusion = date('Y-m-d');
                $ins = $pdo->prepare('INSERT INTO transfusions (id_transfusion, id_don, hospital_recepteur, date_transfusion) VALUES (:id_transfusion, :id_don, :hosp, :dt)');
                $ins->execute([
                    ':id_transfusion' => $id_transfusion,
                    ':id_don' => $don_id,
                    ':hosp' => $hospital,
                    ':dt' => $date_transfusion
                ]);

                $upd = $pdo->prepare("UPDATE dons SET status = 'utilise' WHERE id_don = :id AND status = 'valide'");
                $upd->execute([':id' => $don_id]);
                
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $message = 'Erreur: ID deja utilise.';
            } else {
                $message = 'Erreur: ' . $e->getMessage();
            }
        }
    }


$stmt = $pdo->prepare("SELECT d.id_don, d.id_donneur, d.date, do.nom, do.prenom
                      FROM dons d
                      LEFT JOIN donneurs do ON d.id_donneur = do.id_donneur
                      WHERE d.status = 'valide'
                      ORDER BY d.date DESC");
$stmt->execute();
$availableDons = $stmt->fetchAll(PDO::FETCH_ASSOC);

$transfusionStmt = $pdo->prepare("SELECT t.id_transfusion, t.id_don, t.hospital_recepteur, t.date_transfusion, d.id_donneur, do.nom, do.prenom
                                 FROM transfusions t
                                 LEFT JOIN dons d ON t.id_don = d.id_don
                                 LEFT JOIN donneurs do ON d.id_donneur = do.id_donneur
                                 ORDER BY t.date_transfusion DESC");
$transfusionStmt->execute();
$allTransfusions = $transfusionStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title>Créer Transfusion</title>
    <link href="../assets/css/main.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="container mt-5">

    <h1>Enregistrer une Transfusion</h1>

    <?php if ($message): ?>
        <div class="alert alert-danger"><?php echo ($message); ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Transfusion enregistrée avec succès.</div>
    <?php endif; ?>

    <?php if (count($availableDons) === 0): ?>
        <p>Aucun don valide disponible pour la transfusion.</p>
    <?php else: ?>
        <form id="transfusionForm" method="POST" class="row g-3">
            <div class="col-md-4">
                <label for="id_transfusion" class="form-label">ID Transfusion</label>
                <input id="id_transfusion" name="id_transfusion" class="form-control" type="text" required />
            </div>

            <div class="col-md-6">
                <label for="don_id" class="form-label">Don </label>
                <select id="don_id" name="don_id" class="form-select" required>
                    <option value="">-- Choisir un don --</option>
                    <?php foreach ($availableDons as $don): ?>
                        <option value="<?php echo ($don['id_don']); ?>">
                            <?php echo ($don['id_don']); ?> - <?php echo ($don['prenom'] . ' ' . $don['nom']); ?> (<?php echo ($don['date']); ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-md-6">
                <label for="hospital_recepteur" class="form-label">Hôpital récepteur</label>
                <input id="hospital_recepteur" name="hospital_recepteur" class="form-control" type="text" required />
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">Valider</button>
            </div>
        </form>
    <?php endif; ?>

    <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="confirmModalLabel">Confirmer la transfusion</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
          </div>
          <div class="modal-body">
            Voulez-vous vraiment enregistrer cette transfusion et marquer le don comme UTILISÉ ?
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
            <button type="button" id="confirmSubmit" class="btn btn-primary">Confirmer</button>
          </div>
        </div>
      </div>
    </div>

    <hr />
    <a href="index.html" class="btn btn-link">Retour</a>

    <hr class="my-5" />
    
    <h3 class="mb-4">Toutes les Transfusions</h3>
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead class="table-dark">
                <tr>
                    <th>ID Transfusion</th>
                    <th>ID Don</th>
                    <th>Donneur</th>
                    <th>Hôpital Récepteur</th>
                    <th>Date Transfusion</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($allTransfusions)): ?>
                    <?php foreach ($allTransfusions as $t): ?>
                        <tr>
                            <td><?php echo ($t['id_transfusion']); ?></td>
                            <td><?php echo ($t['id_don']); ?></td>
                            <td><?php echo (($t['prenom'] ?? '') . ' ' . ($t['nom'] ?? '')); ?></td>
                            <td><?php echo ($t['hospital_recepteur']); ?></td>
                            <td><?php echo ($t['date_transfusion']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center text-muted">Aucune transfusion enregistrée.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function(){
            var form = document.getElementById('transfusionForm');
            if (!form) return;
            var confirmModalEl = document.getElementById('confirmModal');
            var confirmBtn = document.getElementById('confirmSubmit');
            var bsModal = new bootstrap.Modal(confirmModalEl);

            form.addEventListener('submit', function(e){
                e.preventDefault();
                bsModal.show();
            });

            confirmBtn.addEventListener('click', function(){
                bsModal.hide();
                form.submit();
            });
        })();
    </script>
</body>
</html>

<?php
require_once 'db.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}


if (!isset($_GET['id'])) {
    header('Location: taches.php');
    exit();
}

$id_tache = $_GET['id'];
$id_utilisateur = $_SESSION['user_id'];
$role_utilisateur = $_SESSION['user_role'];

// Récupérer la tâche
if ($role_utilisateur == 'admin') {
    $requete = $pdo->prepare("SELECT * FROM taches WHERE id = ?");
    $requete->execute([$id_tache]);
} else {
    $requete = $pdo->prepare("SELECT * FROM taches WHERE id = ? AND id_utilisateur = ?");
    $requete->execute([$id_tache, $id_utilisateur]);
}

$tache = $requete->fetch();

if (!$tache) {
    header('Location: taches.php?message=Tâche non trouvée&type=danger');
    exit();
}

$message = '';

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $statut = $_POST['statut'];
    $date_echeance = $_POST['date_echeance'];
    
    // Mettre à jour la tâche
    if ($role_utilisateur == 'admin') {
        $requete = $pdo->prepare("UPDATE taches SET titre = ?, description = ?, statut = ?, date_echeance = ? 
                                 WHERE id = ?");
        $resultat = $requete->execute([$titre, $description, $statut, $date_echeance, $id_tache]);
    } else {
        $requete = $pdo->prepare("UPDATE taches SET titre = ?, description = ?, statut = ?, date_echeance = ? 
                                 WHERE id = ? AND id_utilisateur = ?");
        $resultat = $requete->execute([$titre, $description, $statut, $date_echeance, $id_tache, $id_utilisateur]);
    }
    
    if ($resultat) {
        header('Location: taches.php?message=Tâche modifiée avec succès&type=success');
        exit();
    } else {
        $message = '<div class="alert alert-danger">Erreur lors de la modification</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une Tâche</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h4 class="mb-0"><i class="bi bi-pencil"></i> Modifier la tâche</h4>
                    </div>
                    <div class="card-body">
                        <?php echo $message; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="titre" class="form-label">Titre *</label>
                                <input type="text" class="form-control" id="titre" name="titre" 
                                       value="<?php echo htmlspecialchars($tache['titre']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($tache['description']); ?></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="statut" class="form-label">Statut</label>
                                <select class="form-select" id="statut" name="statut">
                                    <option value="à faire" <?php echo ($tache['statut'] == 'à faire') ? 'selected' : ''; ?>>À faire</option>
                                    <option value="en cours" <?php echo ($tache['statut'] == 'en cours') ? 'selected' : ''; ?>>En cours</option>
                                    <option value="terminée" <?php echo ($tache['statut'] == 'terminée') ? 'selected' : ''; ?>>Terminée</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="date_echeance" class="form-label">Date d'échéance</label>
                                <?php 
                                $date_value = '';
                                if ($tache['date_echeance']) {
                                    $date_value = date('Y-m-d', strtotime($tache['date_echeance']));
                                }
                                ?>
                                <input type="date" class="form-control" id="date_echeance" name="date_echeance" 
                                       value="<?php echo $date_value; ?>">
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="taches.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Annuler
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Enregistrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
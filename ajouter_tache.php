<?php
require_once 'db.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $statut = $_POST['statut'];
    $date_echeance = $_POST['date_echeance'];
    $id_utilisateur = $_SESSION['user_id'];
    
   
    $requete = $pdo->prepare("INSERT INTO taches (titre, description, statut, date_echeance, id_utilisateur) 
                             VALUES (?, ?, ?, ?, ?)");
    $resultat = $requete->execute([$titre, $description, $statut, $date_echeance, $id_utilisateur]);
    
    if ($resultat) {
        header('Location: taches.php?message=Tâche ajoutée avec succès&type=success');
        exit();
    } else {
        $message = '<div class="alert alert-danger">Erreur lors de l\'ajout</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Tâche</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Ajouter une nouvelle tâche</h4>
                    </div>
                    <div class="card-body">
                        <?php echo $message; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="titre" class="form-label">Titre *</label>
                                <input type="text" class="form-control" id="titre" name="titre" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="statut" class="form-label">Statut</label>
                                <select class="form-select" id="statut" name="statut">
                                    <option value="à faire">À faire</option>
                                    <option value="en cours">En cours</option>
                                    <option value="terminée">Terminée</option>
                                </select>
                            </div>
                            
                            <div class="mb-3">
                                <label for="date_echeance" class="form-label">Date d'échéance</label>
                                <input type="date" class="form-control" id="date_echeance" name="date_echeance">
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="taches.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Retour
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Ajouter la tâche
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
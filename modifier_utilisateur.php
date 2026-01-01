<?php
require_once 'db.php';


if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header('Location: connexion.php');
    exit();
}


if (!isset($_GET['id'])) {
    header('Location: utilisateurs.php');
    exit();
}

$id_utilisateur = $_GET['id'];


$requete = $pdo->prepare("SELECT id, nom, email, role FROM utilisateurs WHERE id = ?");
$requete->execute([$id_utilisateur]);
$utilisateur = $requete->fetch();

if (!$utilisateur) {
    header('Location: utilisateurs.php?message=Utilisateur non trouvé&type=danger');
    exit();
}

$message = '';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $role = $_POST['role'];
    
    /
    if (!empty($_POST['mot_de_passe'])) {
        $mot_de_passe = sha1($_POST['mot_de_passe']);
        $requete = $pdo->prepare("UPDATE utilisateurs SET nom = ?, email = ?, mot_de_passe = ?, role = ? WHERE id = ?");
        $resultat = $requete->execute([$nom, $email, $mot_de_passe, $role, $id_utilisateur]);
    } else {
        $requete = $pdo->prepare("UPDATE utilisateurs SET nom = ?, email = ?, role = ? WHERE id = ?");
        $resultat = $requete->execute([$nom, $email, $role, $id_utilisateur]);
    }
    
    if ($resultat) {
        header('Location: utilisateurs.php?message=Utilisateur modifié avec succès&type=success');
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
    <title>Modifier un Utilisateur</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-warning">
                        <h4 class="mb-0"><i class="bi bi-pencil"></i> Modifier l'utilisateur</h4>
                    </div>
                    <div class="card-body">
                        <?php echo $message; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="nom" class="form-label">Nom complet *</label>
                                <input type="text" class="form-control" id="nom" name="nom" 
                                       value="<?php echo htmlspecialchars($utilisateur['nom']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email *</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo htmlspecialchars($utilisateur['email']); ?>" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="mot_de_passe" class="form-label">Nouveau mot de passe (laisser vide pour ne pas changer)</label>
                                <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe">
                            </div>
                            
                            <div class="mb-3">
                                <label for="role" class="form-label">Rôle</label>
                                <select class="form-select" id="role" name="role">
                                    <option value="utilisateur" <?php echo ($utilisateur['role'] == 'utilisateur') ? 'selected' : ''; ?>>Utilisateur</option>
                                    <option value="admin" <?php echo ($utilisateur['role'] == 'admin') ? 'selected' : ''; ?>>Administrateur</option>
                                </select>
                            </div>
                            
                            <div class="d-flex justify-content-between">
                                <a href="utilisateurs.php" class="btn btn-secondary">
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
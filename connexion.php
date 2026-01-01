<?php
require_once 'db.php';


if (isset($_SESSION['user_id'])) {
    header('Location: tableau_de_bord.php');
    exit();
}

$message_erreur = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $mot_de_passe = sha1($_POST['mot_de_passe']);
    
    $requete = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ? AND mot_de_passe = ?");
    $requete->execute([$email, $mot_de_passe]);
    $utilisateur = $requete->fetch();
    
    if ($utilisateur) {
        $_SESSION['user_id'] = $utilisateur['id'];
        $_SESSION['user_nom'] = $utilisateur['nom'];
        $_SESSION['user_email'] = $utilisateur['email'];
        $_SESSION['user_role'] = $utilisateur['role'];
        
        header('Location: tableau_de_bord.php');
        exit();
    } else {
        $message_erreur = "Email ou mot de passe incorrect!";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gestion des Tâches</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        body {
          min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .carte-connexion {
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        .entete-carte {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card carte-connexion">
                    <div class="card-header entete-carte text-center py-4">
                        <h3><i class="bi bi-check-circle-fill"></i> Gestion des Tâches</h3>
                        <p class="mb-0">Connectez-vous à votre compte</p>
                    </div>
                    <div class="card-body p-5">
                        <?php if ($message_erreur): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?php echo $message_erreur; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-4">
                                <label for="mot_de_passe" class="form-label">Mot de passe</label>
                                <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-box-arrow-in-right"></i> Se connecter
                            </button>
                        </form>
                        
                    
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
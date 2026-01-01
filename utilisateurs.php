<?php
require_once 'db.php';

// 
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin') {
    header('Location: connexion.php');
    exit();
}

$message = '';
if (isset($_GET['message'])) {
    $type = isset($_GET['type']) ? $_GET['type'] : 'success';
    $texte = $_GET['message'];
    $message = '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
                ' . $texte . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
}


$requete = $pdo->query("SELECT id, nom, email, role, date_creation FROM utilisateurs ORDER BY date_creation DESC");
$utilisateurs = $requete->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Utilisateurs</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css">
    <style>
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            margin: 5px 0;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
          
            <nav class="col-md-3 col-lg-2 d-md-block sidebar">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h4><i class="bi bi-check2-all"></i> Samay Taches</h4>
                        <div class="mt-3">
                            <div><?php echo htmlspecialchars($_SESSION['user_nom']); ?></div>
                            <span class="badge bg-warning">Administrateur</span>
                        </div>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="tableau_de_bord.php">
                                <i class="bi bi-speedometer2"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="taches.php">
                                <i class="bi bi-list-task"></i> Mes tâches
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="utilisateurs.php">
                                <i class="bi bi-people"></i> Utilisateurs
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <a class="nav-link text-white" href="deconnexion.php">
                                <i class="bi bi-box-arrow-right"></i> Déconnexion
                            </a>
                        </li>
                    </ul>
                </div>
            </nav>

            
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
                <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom">
                    <h1 class="h2">
                        <i class="bi bi-people"></i> Gestion des Utilisateurs
                    </h1>
                    <a href="ajouter_utilisateur.php" class="btn btn-primary">
                        <i class="bi bi-person-plus"></i> Nouvel utilisateur
                    </a>
                </div>

                <?php echo $message; ?>

                
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-table"></i> Liste des utilisateurs
                            <span class="badge bg-primary ms-2"><?php echo count($utilisateurs); ?></span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nom</th>
                                        <th>Email</th>
                                        <th>Rôle</th>
                                        <th>Date création</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($utilisateurs)): ?>
                                        <tr>
                                            <td colspan="6" class="text-center">
                                                Aucun utilisateur trouvé
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($utilisateurs as $utilisateur): ?>
                                        <tr>
                                            <td><?php echo $utilisateur['id']; ?></td>
                                            <td><?php echo htmlspecialchars($utilisateur['nom']); ?></td>
                                            <td><?php echo htmlspecialchars($utilisateur['email']); ?></td>
                                            <td>
                                                <span class="badge bg-<?php echo ($utilisateur['role'] == 'admin') ? 'warning' : 'info'; ?>">
                                                    <?php echo ($utilisateur['role'] == 'admin') ? 'Administrateur' : 'Utilisateur'; ?>
                                                </span>
                                            </td>
                                            <td><?php echo date('d/m/Y', strtotime($utilisateur['date_creation'])); ?></td>
                                            <td>
                                                <a href="modifier_utilisateur.php?id=<?php echo $utilisateur['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <?php if ($utilisateur['id'] != $_SESSION['user_id']): ?>
                                                <a href="supprimer_utilisateur.php?id=<?php echo $utilisateur['id']; ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Supprimer cet utilisateur?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
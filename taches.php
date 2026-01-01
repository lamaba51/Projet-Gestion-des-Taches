<?php
require_once 'db.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

$id_utilisateur = $_SESSION['user_id'];
$role_utilisateur = $_SESSION['user_role'];


$message = '';
if (isset($_GET['message'])) {
    $type = isset($_GET['type']) ? $_GET['type'] : 'success';
    $texte = $_GET['message'];
    $message = '<div class="alert alert-' . $type . ' alert-dismissible fade show" role="alert">
                ' . $texte . '
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>';
}


$recherche = isset($_GET['recherche']) ? "%" . $_GET['recherche'] . "%" : "%";
$statut_filtre = isset($_GET['statut']) && $_GET['statut'] != '' ? $_GET['statut'] : '%';

if ($role_utilisateur == 'admin') {
    
    $requete = $pdo->prepare("SELECT t.*, u.nom as utilisateur_nom FROM taches t 
                             JOIN utilisateurs u ON t.id_utilisateur = u.id 
                             WHERE t.titre LIKE ? AND t.statut LIKE ?
                             ORDER BY t.date_creation DESC");
    $requete->execute([$recherche, $statut_filtre]);
    $taches = $requete->fetchAll();
} else {
    
    $requete = $pdo->prepare("SELECT * FROM taches 
                             WHERE id_utilisateur = ? AND titre LIKE ? AND statut LIKE ?
                             ORDER BY date_creation DESC");
    $requete->execute([$id_utilisateur, $recherche, $statut_filtre]);
    $taches = $requete->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Tâches</title>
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
                            <span class="badge bg-<?php echo ($role_utilisateur == 'admin') ? 'warning' : 'info'; ?>">
                                <?php echo ($role_utilisateur == 'admin') ? 'Administrateur' : 'Utilisateur'; ?>
                            </span>
                        </div>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link" href="tableau_de_bord.php">
                                <i class="bi bi-speedometer2"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="taches.php">
                                <i class="bi bi-list-task"></i> Mes tâches
                            </a>
                        </li>
                        <?php if ($role_utilisateur == 'admin'): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="utilisateurs.php">
                                <i class="bi bi-people"></i> Utilisateurs
                            </a>
                        </li>
                        <?php endif; ?>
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
                        <i class="bi bi-list-task"></i> Gestion des Tâches
                    </h1>
                    <a href="ajouter_tache.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Nouvelle tâche
                    </a>
                </div>

                <?php echo $message; ?>

              
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" name="recherche" 
                                       placeholder="Rechercher une tâche..." 
                                       value="<?php echo isset($_GET['recherche']) ? htmlspecialchars($_GET['recherche']) : ''; ?>">
                            </div>
                            <div class="col-md-4">
                                <select class="form-select" name="statut">
                                    <option value="">Tous les statuts</option>
                                    <option value="à faire" <?php echo (isset($_GET['statut']) && $_GET['statut'] == 'à faire') ? 'selected' : ''; ?>>À faire</option>
                                    <option value="en cours" <?php echo (isset($_GET['statut']) && $_GET['statut'] == 'en cours') ? 'selected' : ''; ?>>En cours</option>
                                    <option value="terminée" <?php echo (isset($_GET['statut']) && $_GET['statut'] == 'terminée') ? 'selected' : ''; ?>>Terminée</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-filter"></i> Filtrer
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

               
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-table"></i> Liste des tâches
                            <span class="badge bg-primary ms-2"><?php echo count($taches); ?></span>
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Titre</th>
                                        <th>Description</th>
                                        <th>Statut</th>
                                        <th>Date échéance</th>
                                        <?php if ($role_utilisateur == 'admin'): ?>
                                        <th>Utilisateur</th>
                                        <?php endif; ?>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($taches)): ?>
                                        <tr>
                                            <td colspan="<?php echo ($role_utilisateur == 'admin') ? '7' : '6'; ?>" class="text-center">
                                                Aucune tâche trouvée
                                            </td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($taches as $tache): ?>
                                        <tr>
                                            <td><?php echo $tache['id']; ?></td>
                                            <td><?php echo htmlspecialchars($tache['titre']); ?></td>
                                            <td><?php echo htmlspecialchars(substr($tache['description'], 0, 50)); ?>...</td>
                                            <td>
                                                <?php 
                                                $couleur_badge = '';
                                                if ($tache['statut'] == 'terminée') $couleur_badge = 'success';
                                                elseif ($tache['statut'] == 'en cours') $couleur_badge = 'warning';
                                                else $couleur_badge = 'secondary';
                                                ?>
                                                <span class="badge bg-<?php echo $couleur_badge; ?>">
                                                    <?php echo htmlspecialchars($tache['statut']); ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($tache['date_echeance']): ?>
                                                    <?php echo date('d/m/Y', strtotime($tache['date_echeance'])); ?>
                                                <?php else: ?>
                                                    Non définie
                                                <?php endif; ?>
                                            </td>
                                            <?php if ($role_utilisateur == 'admin'): ?>
                                            <td><?php echo htmlspecialchars($tache['utilisateur_nom']); ?></td>
                                            <?php endif; ?>
                                            <td>
                                                <a href="modifier_tache.php?id=<?php echo $tache['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="supprimer_tache.php?id=<?php echo $tache['id']; ?>" 
                                                   class="btn btn-sm btn-danger"
                                                   onclick="return confirm('Supprimer cette tâche?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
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
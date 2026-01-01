<?php
require_once 'db.php';


if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

$id_utilisateur = $_SESSION['user_id'];
$role_utilisateur = $_SESSION['user_role'];

if ($role_utilisateur == 'admin') {
    
    $requete = $pdo->query("SELECT COUNT(*) as total FROM taches");
    $resultat = $requete->fetch();
    $total_taches = $resultat['total'];
    
    $requete = $pdo->query("SELECT COUNT(*) as terminees FROM taches WHERE statut = 'terminée'");
    $resultat = $requete->fetch();
    $taches_terminees = $resultat['terminees'];
    
    $requete = $pdo->query("SELECT COUNT(*) as encours FROM taches WHERE statut = 'en cours'");
    $resultat = $requete->fetch();
    $taches_encours = $resultat['encours'];
    
    $requete = $pdo->query("SELECT COUNT(*) as total_utilisateurs FROM utilisateurs");
    $resultat = $requete->fetch();
    $total_utilisateurs = $resultat['total_utilisateurs'];
} else {
    /
    $requete = $pdo->prepare("SELECT COUNT(*) as total FROM taches WHERE id_utilisateur = ?");
    $requete->execute([$id_utilisateur]);
    $resultat = $requete->fetch();
    $total_taches = $resultat['total'];
    
    $requete = $pdo->prepare("SELECT COUNT(*) as terminees FROM taches WHERE id_utilisateur = ? AND statut = 'terminée'");
    $requete->execute([$id_utilisateur]);
    $resultat = $requete->fetch();
    $taches_terminees = $resultat['terminees'];
    
    $requete = $pdo->prepare("SELECT COUNT(*) as encours FROM taches WHERE id_utilisateur = ? AND statut = 'en cours'");
    $requete->execute([$id_utilisateur]);
    $resultat = $requete->fetch();
    $taches_encours = $resultat['encours'];
    
    $total_utilisateurs = 0;
}


if ($role_utilisateur == 'admin') {
    $requete = $pdo->query("SELECT t.*, u.nom as utilisateur_nom FROM taches t 
                           JOIN utilisateurs u ON t.id_utilisateur = u.id 
                           ORDER BY t.date_creation DESC LIMIT 5");
    $dernieres_taches = $requete->fetchAll();
} else {
    $requete = $pdo->prepare("SELECT * FROM taches WHERE id_utilisateur = ? ORDER BY date_creation DESC LIMIT 5");
    $requete->execute([$id_utilisateur]);
    $dernieres_taches = $requete->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord</title>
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
        .stat-card {
            border-radius: 10px;
            border: none;
            color: white;
        }
        .bg-primary-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .bg-success-gradient {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        }
        .bg-warning-gradient {
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        }
        .bg-info-gradient {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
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
                            <a class="nav-link active" href="tableau_de_bord.php">
                                <i class="bi bi-speedometer2"></i> Tableau de bord
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="taches.php">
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
                        <i class="bi bi-speedometer2"></i> Tableau de bord
                    </h1>
                    <a href="ajouter_tache.php" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> Nouvelle tâche
                    </a>
                </div>

                <!-- Statistiques -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-primary-gradient">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>Total Tâches</h6>
                                        <h2><?php echo $total_taches; ?></h2>
                                    </div>
                                    <i class="bi bi-list-task" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-success-gradient">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>Terminées</h6>
                                        <h2><?php echo $taches_terminees; ?></h2>
                                    </div>
                                    <i class="bi bi-check-circle" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-warning-gradient">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>En cours</h6>
                                        <h2><?php echo $taches_encours; ?></h2>
                                    </div>
                                    <i class="bi bi-clock" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($role_utilisateur == 'admin'): ?>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-info-gradient">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>Utilisateurs</h6>
                                        <h2><?php echo $total_utilisateurs; ?></h2>
                                    </div>
                                    <i class="bi bi-people" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php else: ?>
                    <div class="col-md-3 mb-3">
                        <div class="card stat-card bg-info-gradient">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6>À faire</h6>
                                        <h2><?php echo $total_taches - $taches_terminees - $taches_encours; ?></h2>
                                    </div>
                                    <i class="bi bi-hourglass" style="font-size: 2rem;"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

               
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-clock-history"></i> Dernières tâches</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Titre</th>
                                        <th>Statut</th>
                                        <th>Date création</th>
                                        <?php if ($role_utilisateur == 'admin'): ?>
                                        <th>Utilisateur</th>
                                        <?php endif; ?>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($dernieres_taches)): ?>
                                    <tr>
                                        <td colspan="<?php echo ($role_utilisateur == 'admin') ? '5' : '4'; ?>" class="text-center">
                                            Aucune tâche trouvée
                                        </td>
                                    </tr>
                                    <?php else: ?>
                                        <?php foreach ($dernieres_taches as $tache): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($tache['titre']); ?></td>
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
                                            <td><?php echo date('d/m/Y', strtotime($tache['date_creation'])); ?></td>
                                            <?php if ($role_utilisateur == 'admin'): ?>
                                            <td><?php echo htmlspecialchars($tache['utilisateur_nom']); ?></td>
                                            <?php endif; ?>
                                            <td>
                                                <a href="modifier_tache.php?id=<?php echo $tache['id']; ?>" class="btn btn-sm btn-info">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="text-center mt-3">
                            <a href="taches.php" class="btn btn-outline-primary">
                                <i class="bi bi-list-ul"></i> Voir toutes les tâches
                            </a>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
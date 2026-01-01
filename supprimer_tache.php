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


if ($role_utilisateur == 'admin') {
    $requete = $pdo->prepare("DELETE FROM taches WHERE id = ?");
    $resultat = $requete->execute([$id_tache]);
} else {
    $requete = $pdo->prepare("DELETE FROM taches WHERE id = ? AND id_utilisateur = ?");
    $resultat = $requete->execute([$id_tache, $id_utilisateur]);
}

if ($resultat) {
    header('Location: taches.php?message=Tâche supprimée avec succès&type=success');
} else {
    header('Location: taches.php?message=Erreur lors de la suppression&type=danger');
}
exit();
?>
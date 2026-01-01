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


if ($id_utilisateur == $_SESSION['user_id']) {
    header('Location: utilisateurs.php?message=Vous ne pouvez pas supprimer votre propre compte&type=danger');
    exit();
}


$requete = $pdo->prepare("DELETE FROM utilisateurs WHERE id = ?");
$resultat = $requete->execute([$id_utilisateur]);

if ($resultat) {
    header('Location: utilisateurs.php?message=Utilisateur supprimé avec succès&type=success');
} else {
    header('Location: utilisateurs.php?message=Erreur lors de la suppression&type=danger');
}
exit();
?>
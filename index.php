<?php
require_once 'db.php';
if (isset($_SESSION['user_id'])) {
    header('Location: tableau_de_bord.php');
} else {
    header('Location: connexion.php');
}
exit();
?>
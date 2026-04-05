<?php
require_once '../orga/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: ../pages/connexion.php');
    exit;
}

$id_film = $_POST['film_id'] ?? 0;
$id_utilisateur = $_SESSION['utilisateur_id'];

if ($id_film > 0) {
    try {
        $requete_verification = $pdo->prepare('SELECT COUNT(*) FROM panier WHERE utilisateur_id = ? AND film_id = ?');
        $requete_verification->execute([$id_utilisateur, $id_film]);
        $deja_dans_panier = $requete_verification->fetchColumn() > 0;

        if ($deja_dans_panier) {
            $_SESSION['message'] = 'Ce film est déjà dans votre panier.';
        } else {
            $requete_ajout = $pdo->prepare('INSERT INTO panier (utilisateur_id, film_id) VALUES (?, ?)');
            $requete_ajout->execute([$id_utilisateur, $id_film]);
            $_SESSION['message'] = 'Film ajouté au panier avec succès.';
        }
    } catch (PDOException $e) {
        $_SESSION['erreur'] = 'Une erreur est survenue lors de l\'ajout au panier.';
    }
}

header('Location: ../pages/panier.php');
exit;
?>
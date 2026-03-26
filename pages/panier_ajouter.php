<?php
require_once '../orga/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: ../pages/connexion.php');
    exit;
}

$film_id = $_POST['film_id'] ?? 0;
$utilisateur_id = $_SESSION['utilisateur_id'];

if ($film_id > 0) {
    try {
        $stmt = $pdo->prepare('INSERT IGNORE INTO panier (utilisateur_id, film_id) VALUES (?, ?)');
        $stmt->execute([$utilisateur_id, $film_id]);

        if ($stmt->rowCount() > 0) {
            $_SESSION['message'] = 'Film ajouté au panier avec succès.';
        } else {
            $_SESSION['message'] = 'Ce film est déjà dans votre panier.';
        }
    } catch (PDOException $e) {
        $_SESSION['erreur'] = 'Une erreur est survenue lors de l\'ajout au panier.';
    }
}

header('Location: ../pages/panier.php');
exit;
?>
<?php
require_once '../orga/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: connexion.php');
    exit;
}

$titre_page = 'Commande confirmée';
require_once '../orga/header.php';

$commande_id = $_GET['id'] ?? 0;

$stmt = $pdo->prepare('
    SELECT c.*, cf.prix, f.titre, f.image
    FROM commandes c
    JOIN commande_films cf ON c.id = cf.commande_id
    JOIN films f ON cf.film_id = f.id
    WHERE c.id = ? AND c.utilisateur_id = ?
');
$stmt->execute([$commande_id, $_SESSION['utilisateur_id']]);
$commande_details = $stmt->fetchAll();

if (empty($commande_details)) {
    $erreur = 'Commande non trouvée.';
}
?>

<section class="confirmation">
    <div class="page-header">
        <h1>Commande confirmée !</h1>
        <nav class="breadcrumb">
            <a href="../index.php">Accueil</a> > Commande
        </nav>
    </div>

    <?php if (isset($erreur)): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php else: ?>
        <div class="confirmation-container">
            <div class="confirmation-message">
                <div class="success-icon">✓</div>
                <h2>Merci pour votre commande !</h2>
                <p>Votre commande n°<?= htmlspecialchars($commande_id) ?> a été confirmée avec succès.</p>
                <p>Un email de confirmation vous sera envoyé dans quelques instants.</p>
            </div>

            <div class="commande-recap">
                <h3>Détails de votre commande</h3>

                <div class="films-liste">
                    <?php foreach ($commande_details as $film): ?>
                        <div class="film-item">
                            <img src="../img/<?= htmlspecialchars($film['image']) ?>"
                                alt="<?= htmlspecialchars($film['titre']) ?>">
                            <div class="film-info">
                                <h4><?= htmlspecialchars($film['titre']) ?></h4>
                                <p class="prix"><?= number_format($film['prix'], 2) ?> €</p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="commande-total">
                    <div class="total-ligne">
                        <span>Total payé:</span>
                        <span class="total-montant"><?= number_format($commande_details[0]['total'], 2) ?> €</span>
                    </div>
                </div>
            </div>

            <div class="actions-suivantes">
                <h3>Que faire maintenant ?</h3>
                <div class="actions-grid">
                    <a href="profil.php" class="action-btn">
                        <span class="icon">👤</span>
                        <span>Voir mes films</span>
                    </a>
                    <a href="../index.php" class="action-btn">
                        <span class="icon">🏠</span>
                        <span>Retour à l'accueil</span>
                    </a>
                    <a href="../index.php" class="action-btn">
                        <span class="icon">🎬</span>
                        <span>Continuer mes achats</span>
                    </a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php require_once '../orga/footer.php'; ?>
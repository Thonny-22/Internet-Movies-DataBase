<?php
require_once '../orga/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: ../pages/connexion.php');
    exit;
}

$titre_page = 'Achat confirmé';
require_once '../orga/header.php';

$id_utilisateur = $_SESSION['utilisateur_id'];

$requete = $pdo->prepare('
    SELECT f.titre, f.image, f.prix, f.achete_le
    FROM achats a
    JOIN films f ON a.film_id = f.id
    WHERE a.utilisateur_id = ?
    ORDER BY a.achete_le DESC
    LIMIT 10
');
$requete->execute([$id_utilisateur]);
$films_achetes = $requete->fetchAll();
?>

<section class="confirmation">
    <header class="page-header">
        <h1>Achat confirmé !</h1>
        <nav class="breadcrumb">
            <a href="../index.php">Accueil</a> > Achat
        </nav>
    </header>

    <div class="confirmation-container">
        <div class="confirmation-message">
            <div class="success-icon">✓</div>
            <h2>Achat effectué avec succès !</h2>
            <p>Les films ont été ajoutés à votre collection.</p>
        </div>

        <?php if (!empty($films_achetes)): ?>
            <div class="commande-recap">
                <h3>Vos films récents</h3>

                <div class="films-liste">
                    <?php foreach ($films_achetes as $film): ?>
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
            </div>
        <?php endif; ?>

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
</section>

<?php require_once '../orga/footer.php'; ?>
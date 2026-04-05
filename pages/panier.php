<?php
require_once '../orga/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: ../pages/connexion.php');
    exit;
}

$id_utilisateur = $_SESSION['utilisateur_id'];
$titre_page = 'Mon panier';
require_once '../orga/header.php';

$message = $_SESSION['message'] ?? '';
$erreur = $_SESSION['erreur'] ?? '';

unset($_SESSION['message']);
unset($_SESSION['erreur']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'vider') {
            $requete = $pdo->prepare('DELETE FROM panier WHERE utilisateur_id = ?');
            $requete->execute([$id_utilisateur]);
            $message = 'Panier vidé avec succès.';
        } elseif ($_POST['action'] === 'supprimer' && isset($_POST['film_id'])) {
            $id_film = $_POST['film_id'];
            $requete = $pdo->prepare('DELETE FROM panier WHERE utilisateur_id = ? AND film_id = ?');
            $requete->execute([$id_utilisateur, $id_film]);
            $message = 'Film supprimé du panier.';
        }
    }
}

$requete = $pdo->prepare('
    SELECT f.id, f.titre, f.prix, f.image, f.annee
    FROM films f
    JOIN panier p ON f.id = p.film_id
    WHERE p.utilisateur_id = ?
    ORDER BY f.titre
');
$requete->execute([$id_utilisateur]);
$films_panier = $requete->fetchAll();

$total = array_sum(array_column($films_panier, 'prix'));
?>

<section class="panier">
    <header class="page-header">
        <h2>Mon panier</h2>
        <nav class="breadcrumb">
            <a href="../index.php">Accueil</a> > Panier
        </nav>
    </header>

    <?php if ($message): ?>
        <div class="success"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php endif; ?>

    <?php if (empty($films_panier)): ?>
        <div class="panier-vide">
            <p>Votre panier est vide.</p>
            <a href="../index.php" class="btn-continuer">Continuer mes achats</a>
        </div>
    <?php else: ?>
        <div class="panier-contenu">
            <div class="panier-films">
                <?php foreach ($films_panier as $film): ?>
                    <div class="panier-film">
                        <img src="../img/<?= htmlspecialchars($film['image']) ?>" alt="<?= htmlspecialchars($film['titre']) ?>">

                        <div class="panier-film-info">
                            <h3>
                                <a href="./film.php?id=<?= $film['id'] ?>">
                                    <?= htmlspecialchars($film['titre']) ?>
                                </a>
                            </h3>
                            <p class="annee"><?= htmlspecialchars($film['annee']) ?></p>
                            <p class="prix"><?= number_format($film['prix'], 2) ?> €</p>
                        </div>

                        <div class="panier-film-actions">
                            <form method="POST" onsubmit="return confirm('Supprimer ce film du panier ?')">
                                <input type="hidden" name="action" value="supprimer">
                                <input type="hidden" name="film_id" value="<?= $film['id'] ?>">
                                <button type="submit" class="btn-supprimer">Supprimer</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="panier-total">
                <h3>Total</h3>
                <p><?= number_format($total, 2) ?> €</p>
                <?php if (!empty($films_panier)): ?>
                    <a href="checkout.php" class="btn-commander">Passer la commande</a>
                <?php endif; ?>
            </div>

            <div class="panier-actions">
                <form method="POST" class="form-vider" onsubmit="return confirm('Vider le panier ?')">
                    <input type="hidden" name="action" value="vider">
                    <button type="submit" class="btn-vider">Vider le panier</button>
                </form>
            </div>
        </div>

        <div class="panier-retour">
            <a href="../index.php">← Continuer mes achats</a>
        </div>
    <?php endif; ?>
</section>

<?php require_once '../orga/footer.php'; ?>
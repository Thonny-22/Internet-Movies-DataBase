<?php
require_once '../orga/database.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: /pages/connexion.php');
    exit;
}

$titre_page = 'Panier';
require_once '../orga/header.php';

$utilisateur_id = $_SESSION['utilisateur_id'];
$message = $_SESSION['message'] ?? '';
$erreur = $_SESSION['erreur'] ?? '';

unset($_SESSION['message']);
unset($_SESSION['erreur']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'vider') {
            $stmt = $pdo->prepare('DELETE FROM panier WHERE utilisateur_id = ?');
            $stmt->execute([$utilisateur_id]);
            $message = 'Panier vidé avec succès.';
        } elseif ($_POST['action'] === 'supprimer' && isset($_POST['film_id'])) {
            $film_id = $_POST['film_id'];
            $stmt = $pdo->prepare('DELETE FROM panier WHERE utilisateur_id = ? AND film_id = ?');
            $stmt->execute([$utilisateur_id, $film_id]);
            $message = 'Film supprimé du panier.';
        } elseif ($_POST['action'] === 'acheter') {
            $stmt = $pdo->prepare('
                INSERT INTO achats (utilisateur_id, film_id)
                SELECT utilisateur_id, film_id FROM panier WHERE utilisateur_id = ?
            ');
            $stmt->execute([$utilisateur_id]);

            $stmt = $pdo->prepare('DELETE FROM panier WHERE utilisateur_id = ?');
            $stmt->execute([$utilisateur_id]);

            $message = 'Achat effectué avec succès ! Les films ont été ajoutés à votre collection.';
        }
    }
}

$stmt = $pdo->prepare('
    SELECT f.id, f.titre, f.prix, f.image, f.annee,
           r.prenom AS realisateur_prenom, r.nom AS realisateur_nom
    FROM films f
    JOIN panier p ON f.id = p.film_id
    JOIN realisateurs r ON f.realisateur_id = r.id
    WHERE p.utilisateur_id = ?
    ORDER BY f.titre
');
$stmt->execute([$utilisateur_id]);
$films_panier = $stmt->fetchAll();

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
            <a href="./index.php" class="btn-continuer">Continuer mes achats</a>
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
                            <p class="realisateur">
                                <?= htmlspecialchars($film['realisateur_prenom'] . ' ' . $film['realisateur_nom']) ?>
                            </p>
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
                <div class="total-info">
                    <h3>Total</h3>
                    <p class="total-montant"><?= number_format($total, 2) ?> €</p>
                </div>

                <div class="panier-actions">
                    <form method="POST" class="form-achat">
                        <input type="hidden" name="action" value="acheter">
                        <button type="submit" class="btn-acheter">Acheter</button>
                    </form>

                    <form method="POST" class="form-vider" onsubmit="return confirm('Vider le panier ?')">
                        <input type="hidden" name="action" value="vider">
                        <button type="submit" class="btn-vider">Vider le panier</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="panier-retour">
            <a href="/index.php">← Continuer mes achats</a>
        </div>
    <?php endif; ?>
</section>

<?php require_once '../orga/footer.php'; ?>
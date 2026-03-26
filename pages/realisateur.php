<?php
require_once '../orga/database.php';
$titre_page = 'Films du réalisateur';
require_once '../orga/header.php';

$realisateur_id = $_GET['id'] ?? 0;
$realisateur = null;
$films = [];

if ($realisateur_id > 0) {
    $stmt = $pdo->prepare('SELECT id, prenom, nom FROM realisateurs WHERE id = ?');
    $stmt->execute([$realisateur_id]);
    $realisateur = $stmt->fetch();

    if ($realisateur) {
        $titre_page = 'Films de ' . htmlspecialchars($realisateur['prenom'] . ' ' . $realisateur['nom']);

        $stmt = $pdo->prepare('
            SELECT f.id, f.titre, f.prix, f.image, f.annee, c.nom AS categorie_nom
            FROM films f
            JOIN categories c ON f.categorie_id = c.id
            WHERE f.realisateur_id = ?
            ORDER BY f.annee DESC, f.titre
        ');
        $stmt->execute([$realisateur_id]);
        $films = $stmt->fetchAll();
    } else {
        $erreur = 'Réalisateur non trouvé.';
    }
} else {
    $erreur = 'Réalisateur non spécifié.';
}
?>

<section class="realisateur">
    <?php if (isset($erreur)): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php elseif ($realisateur): ?>
        <div class="realisateur-header">
            <header class="page-header">
                <h2><?= htmlspecialchars($realisateur['prenom'] . ' ' . $realisateur['nom']) ?></h2>
                <nav class="breadcrumb">
                    <a href="../index.php">Accueil</a> > Réalisateur
                </nav>
            </header>
            <div class="realisateur-info">
                <p><?= count($films) ?> film(s) réalisé(s)</p>
            </div>
        </div>

        <div class="films-realisateur">
            <?php if (!empty($films)): ?>
                <div class="grille-films">
                    <?php foreach ($films as $film): ?>
                        <div class="carte-film">
                            <a href="./film.php?id=<?= $film['id'] ?>">
                                <img src="../img/<?= htmlspecialchars($film['image']) ?>"
                                    alt="<?= htmlspecialchars($film['titre']) ?>">
                            </a>
                            <div class="carte-film-infos">
                                <h3>
                                    <a href="./film.php?id=<?= $film['id'] ?>">
                                        <?= htmlspecialchars($film['titre']) ?>
                                    </a>
                                </h3>
                                <p class="categorie"><?= htmlspecialchars($film['categorie_nom']) ?></p>
                                <p class="annee"><?= htmlspecialchars($film['annee']) ?></p>
                                <p class="prix"><?= number_format($film['prix'], 2) ?> €</p>

                                <?php if (isset($_SESSION['utilisateur_id'])): ?>
                                    <form action="./panier_ajouter.php" method="POST">
                                        <input type="hidden" name="film_id" value="<?= $film['id'] ?>">
                                        <button type="submit">Ajouter au panier</button>
                                    </form>
                                <?php else: ?>
                                    <a href="./connexion.php">Ajouter au panier</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="aucun-resultat">Aucun film trouvé pour ce réalisateur.</p>
            <?php endif; ?>
        </div>

        <div class="film-retour">
            <a href="/index.php">← Retour à l'accueil</a>
        </div>
    <?php endif; ?>
</section>

<?php require_once '../orga/footer.php'; ?>
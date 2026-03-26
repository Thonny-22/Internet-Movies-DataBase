<?php
require_once '../orga/database.php';
$titre_page = 'Catégorie';
require_once '../orga/header.php';

$categorie_id = $_GET['id'] ?? 0;
$films = [];
$nom_categorie = '';

if ($categorie_id > 0) {
    $stmt = $pdo->prepare('SELECT nom FROM categories WHERE id = ?');
    $stmt->execute([$categorie_id]);
    $categorie = $stmt->fetch();

    if ($categorie) {
        $nom_categorie = $categorie['nom'];
        $titre_page = htmlspecialchars($nom_categorie);

        $stmt = $pdo->prepare('
            SELECT f.id, f.titre, f.prix, f.image, f.annee,
                   r.prenom AS realisateur_prenom, r.nom AS realisateur_nom
            FROM films f
            JOIN realisateurs r ON f.realisateur_id = r.id
            WHERE f.categorie_id = ?
            ORDER BY f.titre
        ');
        $stmt->execute([$categorie_id]);
        $films = $stmt->fetchAll();
    } else {
        $erreur = 'Catégorie non trouvée.';
    }
} else {
    $erreur = 'Catégorie non spécifiée.';
}
?>

<section class="categorie">
    <?php if (isset($erreur)): ?>
        <div class="erreur"><?= htmlspecialchars($erreur) ?></div>
    <?php else: ?>
        <header class="page-header">
            <h2><?= htmlspecialchars($nom_categorie) ?></h2>
            <nav class="breadcrumb">
                <a href="../index.php">Accueil</a> > Catégorie
            </nav>
        </header>

        <div class="resultats-info">
            <p><?= count($films) ?> film(s) dans cette catégorie</p>
        </div>

        <?php if (!empty($films)): ?>
            <div class="grille-films">
                <?php foreach ($films as $film): ?>
                    <div class="carte-film">
                        <a href="/Internet-Movies-DataBase/pages/film.php?id=<?= $film['id'] ?>">
                            <img src="../img/<?= htmlspecialchars($film['image']) ?>" alt="<?= htmlspecialchars($film['titre']) ?>">
                        </a>
                        <div class="carte-film-infos">
                            <h3>
                                <a href="/Internet-Movies-DataBase/pages/film.php?id=<?= $film['id'] ?>">
                                    <?= htmlspecialchars($film['titre']) ?>
                                </a>
                            </h3>
                            <p class="realisateur">
                                <?= htmlspecialchars($film['realisateur_prenom'] . ' ' . $film['realisateur_nom']) ?>
                            </p>
                            <p class="prix"><?= number_format($film['prix'], 2) ?> €</p>

                            <?php if (isset($_SESSION['utilisateur_id'])): ?>
                                <form action="/Internet-Movies-DataBase/pages/panier_ajouter.php" method="POST">
                                    <input type="hidden" name="film_id" value="<?= $film['id'] ?>">
                                    <button type="submit">Ajouter au panier</button>
                                </form>
                            <?php else: ?>
                                <a href="/Internet-Movies-DataBase/pages/connexion.php">Ajouter au panier</a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="aucun-resultat">Aucun film trouvé dans cette catégorie.</p>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php require_once '../orga/footer.php'; ?>
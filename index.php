<?php
require_once 'orga\database.php';
$titre_page = 'Accueil';
require_once 'orga\header.php';

$stmt = $pdo->query('
    SELECT f.id, f.titre, f.prix, f.image, f.annee,
           r.prenom AS realisateur_prenom, r.nom AS realisateur_nom
    FROM films f
    JOIN realisateurs r ON f.realisateur_id = r.id
    ORDER BY f.cree_le DESC
    LIMIT 6
');
$derniers_films = $stmt->fetchAll();
?>

<section class="hero">
    <h1>Bienvenue sur IMDB & co</h1>
    <p>Achetez et découvrez les meilleurs films du cinéma français et international.</p>
</section>

<section class="derniers-films">
    <h2>Derniers films ajoutés</h2>

    <div class="grille-films">
        <?php foreach ($derniers_films as $film): ?>
            <div class="carte-film">
                <a href="/Internet-Movies-DataBase/pages/film.php?id=<?= $film['id'] ?>">
                    <img src="img/<?= htmlspecialchars($film['image']) ?>" alt="<?= htmlspecialchars($film['titre']) ?>">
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
</section>

<?php require_once 'orga\footer.php'; ?>
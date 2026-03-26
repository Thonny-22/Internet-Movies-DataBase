<?php
require_once '../orga/database.php';
$titre_page = 'Recherche';
require_once '../orga/header.php';

$requete = $_GET['q'] ?? '';
$films = [];

if (!empty($requete)) {
    $stmt = $pdo->prepare('
        SELECT f.id, f.titre, f.prix, f.image, f.annee,
               r.prenom AS realisateur_prenom, r.nom AS realisateur_nom
        FROM films f
        JOIN realisateurs r ON f.realisateur_id = r.id
        WHERE f.titre LIKE ? OR CONCAT(r.prenom, " ", r.nom) LIKE ?
        ORDER BY f.titre
    ');
    $stmt->execute(["%$requete%", "%$requete%"]);
    $films = $stmt->fetchAll();
}
?>

<section class="recherche">
    <header class="page-header">
        <h2>Résultats de recherche</h2>
        <nav class="breadcrumb">
            <a href="../index.php">Accueil</a> > Recherche
        </nav>
    </header>

    <div class="resultats-info">
        <?php if (!empty($requete)): ?>
            <p>Résultats pour "<strong><?= htmlspecialchars($requete) ?></strong>" :
                <?= count($films) ?> film(s) trouvé(s)
            </p>
        <?php endif; ?>
    </div>

    <?php if (!empty($films)): ?>
        <div class="grille-films">
            <?php foreach ($films as $film): ?>
                <div class="carte-film">
                    <a href="./film.php?id=<?= $film['id'] ?>">
                        <img src="../img/<?= htmlspecialchars($film['image']) ?>" alt="<?= htmlspecialchars($film['titre']) ?>">
                    </a>
                    <div class="carte-film-infos">
                        <h3>
                            <a href="./film.php?id=<?= $film['id'] ?>">
                                <?= htmlspecialchars($film['titre']) ?>
                            </a>
                        </h3>
                        <p class="realisateur">
                            <?= htmlspecialchars($film['realisateur_prenom'] . ' ' . $film['realisateur_nom']) ?>
                        </p>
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
    <?php elseif (!empty($requete)): ?>
        <p class="aucun-resultat">Aucun film trouvé pour cette recherche.</p>
    <?php else: ?>
        <p class="recherche-vide">Veuillez entrer un terme de recherche.</p>
    <?php endif; ?>
</section>

<?php require_once '../orga/footer.php'; ?>